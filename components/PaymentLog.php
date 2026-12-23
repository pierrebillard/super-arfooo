<?php
/**
 * Super Arfooo - Journal des erreurs de paiement
 *
 * Un paiement qui échoue avant d'arriver chez Stripe ou PayPal ne laisse aucune trace chez eux. Le journal garde ces
 * erreurs dans la base, avec leur cause : Réglages > Moyens de paiement les affiche avec ce qu'il faut faire, et un
 * outil de suivi peut les lire à l'adresse /payment/journal avec une clé.
 * Un client qui renonce n'est pas une erreur : il n'est jamais noté ici.
 */
class PaymentLog
{
    const KEEP_DAYS = 90;

    /** Étapes : départ vers la page de paiement, bouton PayPal, retour du client, notification de Stripe, remboursement */
    const STEPS = array('start', 'button', 'return', 'webhook', 'refund');
    const CAUSES = array('unreachable', 'service', 'credentials', 'permission', 'request',
                         'paypal', 'unconfirmed', 'mismatch', 'signature', 'refund');

    /**
     * Note une erreur, dans la base et dans le journal du serveur. Ne lève jamais d'exception : le journal ne doit pas
     * empêcher un client de payer.
     */
    public static function add($step, $processorId, $cause, $message = '', $paymentId = 0)
    {
        $message = self::clean($message);
        error_log('Arfooo paiement ' . $processorId . ' (' . $step . ', ' . $cause . ')'
            . ($paymentId ? ' n°' . (int) $paymentId : '') . ' : ' . $message);
        // Mise à jour de la base pas encore passée : le journal du serveur suffit
        if (Config::get('paymentLogKey') === null) {
            return;
        }
        try {
            $logs = Model::factoryInstance('paymentLog');
            $now = date('Y-m-d H:i:s');
            $same = (new Criteria())->add('step', $step)->add('processorId', $processorId)->add('cause', $cause)
                ->add('message', $message)->add('firstDate', date('Y-m-d H:i:s', time() - 86400), '>');
            $known = $logs->find($same);
            if ($known) {
                $logs->updateByPk(array('_occurrences' => 'occurrences + 1', 'lastDate' => $now, 'paymentId' => (int) $paymentId), $known->logId);
                return;
            }
            $logs->del((new Criteria())->add('lastDate', date('Y-m-d H:i:s', time() - self::KEEP_DAYS * 86400), '<'));
            $logs->insert(array('processorId' => $processorId, 'step' => $step, 'cause' => $cause, 'message' => $message,
                'paymentId' => (int) $paymentId, 'firstDate' => $now, 'lastDate' => $now));
        } catch (Throwable $e) {
            error_log('Arfooo journal des paiements : ' . self::clean($e->getMessage()));
        }
    }

    /** Erreur renvoyée par StripeCheckout ou PayPalCheckout : la cause vient du code HTTP */
    public static function failure($step, $processorId, Throwable $e, $paymentId = 0)
    {
        self::add($step, $processorId, self::causeOf((int) $e->getCode(), $e->getMessage()), $e->getMessage(), $paymentId);
    }

    public static function causeOf($httpCode, $message = '')
    {
        if ($httpCode === 0) {
            return strpos((string) $message, 'injoignable') !== false ? 'unreachable' : 'service';
        }
        if ($httpCode === 401) {
            return 'credentials';
        }
        if ($httpCode === 403) {
            return 'permission';
        }
        return $httpCode === 429 || $httpCode >= 500 ? 'service' : 'request';
    }

    /** Sans clé ni adresse e-mail, sur une ligne, 300 caractères au plus */
    public static function clean($message)
    {
        $message = preg_replace('/\b(sk|rk|pk|whsec)_[A-Za-z0-9_*.]+/', '$1_[masqué]', (string) $message);
        $message = preg_replace('/[^\s@<>"\']+@[^\s@<>"\']+/', '[e-mail masqué]', (string) $message);
        return mb_substr(trim(preg_replace('/\s+/', ' ', (string) $message)), 0, 300);
    }

    /** Les erreurs des $days derniers jours, la plus récente d'abord ; vide tant que la mise à jour de la base n'est pas passée */
    public static function recent($days = self::KEEP_DAYS, $limit = 50)
    {
        if (Config::get('paymentLogKey') === null) {
            return array();
        }
        $c = (new Criteria())->add('lastDate', date('Y-m-d H:i:s', time() - $days * 86400), '>');
        $c->addOrder('lastDate DESC');
        $c->setLimit($limit);
        return Model::factoryInstance('paymentLog')->findAll($c);
    }

    /** Nouvelle clé de lecture : seule son empreinte est gardée, la clé ne se revoit plus ensuite */
    public static function createKey()
    {
        $key = 'saj_' . bin2hex(random_bytes(24));
        self::storeKey(hash('sha256', $key));
        return $key;
    }

    public static function removeKey()
    {
        self::storeKey('');
    }

    public static function hasKey()
    {
        return (string) Config::get('paymentLogKey') !== '';
    }

    public static function keyMatches($key)
    {
        return self::hasKey() && is_string($key) && $key !== ''
            && hash_equals((string) Config::get('paymentLogKey'), hash('sha256', $key));
    }

    private static function storeKey($hash)
    {
        Model::factoryInstance('setting')->set('paymentLogKey', $hash);
        Cacher::getInstance()->clean('all');
    }
}
