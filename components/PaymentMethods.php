<?php
/**
 * Super Arfooo - boutons de paiement (carte bancaire, PayPal) des trois écrans où l'on paie :
 * offre d'une fiche, accélération d'un site en attente, emplacement publicitaire
 *
 * Un bouton envoie le formulaire avec payBy :
 *   Stripe         carte, sur la page de Stripe (avec Apple Pay, Link... selon le compte Stripe) ;
 *   StripePayPal   PayPal encaissé par Stripe : la page de Stripe ne propose que PayPal ;
 *   PayPal         PayPal en direct, quand l'annuaire a ses propres clés PayPal.
 */
class PaymentMethods
{
    /**
     * Boutons à afficher, dans l'ordre. $processors : moyens de paiement utilisables (processorId => ligne).
     */
    public static function buttons(array $processors)
    {
        $buttons = array();
        if (isset($processors['Stripe'])) {
            $buttons[] = self::button('Stripe', 'card', $processors['Stripe']);
        }
        if (isset($processors['PayPal'])) {
            $buttons[] = self::button('PayPal', 'paypal', $processors['PayPal']);
        } elseif (self::stripeOffersPayPal($processors)) {
            $buttons[] = self::button('StripePayPal', 'paypal', $processors['Stripe']);
        }

        return $buttons;
    }

    /**
     * Bouton choisi : array(moyen de paiement, 'paypal' si Stripe doit ouvrir PayPal, sinon '').
     * Un thème enfant qui garde les anciens boutons ronds envoie processorId : il marche toujours.
     */
    public static function chosen($request, array $processors)
    {
        $payBy = (string) $request->payBy;
        if ($payBy === '') {
            return array((string) $request->processorId, '');
        }
        if ($payBy === 'StripePayPal') {
            return self::stripeOffersPayPal($processors) ? array('Stripe', 'paypal') : array('', '');
        }

        return array($payBy, '');
    }

    /** PayPal par Stripe : réglage activé, et pas de Managed Payments (Stripe y choisit seul les moyens de paiement) */
    private static function stripeOffersPayPal(array $processors)
    {
        $stripe = isset($processors['Stripe']) ? $processors['Stripe'] : null;

        return $stripe !== null
            && (string) ($stripe['paypalButton'] ?? '0') === '1'
            && (string) ($stripe['managedPayments'] ?? '0') !== '1';
    }

    private static function button($value, $kind, $processor)
    {
        return array('value' => $value, 'kind' => $kind, 'testMode' => (string) $processor['testMode'] === '1');
    }
}
