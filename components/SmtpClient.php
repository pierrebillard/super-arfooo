<?php
/**
 * Super Arfooo - envoi d'un e-mail par un serveur SMTP (novembre 2026)
 *
 * Sert quand l'administrateur a choisi « serveur SMTP » dans Réglages > E-mails : la fonction mail() de PHP
 * dépend d'un programme d'envoi installé sur l'hébergement, absent de beaucoup de serveurs, et ses messages
 * finissent souvent en indésirables. Ici l'annuaire se connecte à la boîte d'envoi de l'administrateur
 * (son hébergeur, son fournisseur d'e-mails), s'identifie et lui remet le message.
 *
 * Chiffrement : « tls » (STARTTLS, port 587 le plus souvent), « ssl » (connexion chiffrée dès le début,
 * port 465) ou « none ». Le certificat du serveur est toujours vérifié. Identification PLAIN ou LOGIN,
 * selon ce que le serveur annonce. Une seule remise par connexion.
 *
 *   $smtp = new SmtpClient('smtp.exemple.fr', 587, 'tls', 'compte', 'mot de passe');
 *   if (!$smtp->send($from, $to, $message)) { $smtp->error ... }
 */
class SmtpClient
{
    /** Raison du dernier échec, en clair : l'étape et la réponse du serveur */
    public $error = '';

    private $host;
    private $port;
    private $encryption;
    private $user;
    private $password;
    private $timeout;
    private $socket = null;

    public function __construct($host, $port, $encryption = 'tls', $user = '', $password = '', $timeout = 15)
    {
        $this->host = trim((string) $host);
        $this->port = (int) $port;
        $this->encryption = in_array($encryption, array('tls', 'ssl', 'none'), true) ? $encryption : 'tls';
        $this->user = (string) $user;
        $this->password = (string) $password;
        $this->timeout = max(3, (int) $timeout);
    }

    /**
     * Remet un message. $message : en-têtes, ligne vide, corps, lignes terminées par CRLF.
     * @return bool false si une étape échoue ; la raison est dans $this->error
     */
    public function send($from, $to, $message)
    {
        $this->error = '';
        $sent = $this->dialogue($from, $to, $message);
        if (is_resource($this->socket)) {
            if ($sent) {
                @fwrite($this->socket, "QUIT\r\n");
            }
            @fclose($this->socket);
        }
        $this->socket = null;
        return $sent;
    }

    private function dialogue($from, $to, $message)
    {
        if ($this->host === '' || $this->port < 1 || $this->port > 65535) {
            return $this->fail('connexion', 'serveur ou port absent');
        }
        $context = stream_context_create(array('ssl' => array(
            'verify_peer' => true, 'verify_peer_name' => true, 'peer_name' => $this->host, 'SNI_enabled' => true,
        )));
        $errno = 0;
        $errstr = '';
        $this->socket = @stream_socket_client(
            ($this->encryption === 'ssl' ? 'ssl://' : 'tcp://') . $this->host . ':' . $this->port,
            $errno, $errstr, $this->timeout, STREAM_CLIENT_CONNECT, $context
        );
        if (!$this->socket) {
            return $this->fail('connexion', $errstr !== '' ? $errstr : 'serveur injoignable');
        }
        stream_set_timeout($this->socket, $this->timeout);

        if (!$this->expect(220, 'accueil')) {
            return false;
        }
        $me = self::localName();
        $features = $this->command("EHLO $me", 250, 'EHLO');
        if ($features === false) {
            return false;
        }
        if ($this->encryption === 'tls') {
            if (stripos($features, 'STARTTLS') === false) {
                return $this->fail('chiffrement', 'le serveur ne propose pas STARTTLS');
            }
            if ($this->command('STARTTLS', 220, 'STARTTLS') === false) {
                return false;
            }
            $method = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
            if (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')) {
                $method |= STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
            }
            if (!@stream_socket_enable_crypto($this->socket, true, $method)) {
                return $this->fail('chiffrement', 'certificat refusé ou chiffrement impossible');
            }
            $features = $this->command("EHLO $me", 250, 'EHLO');
            if ($features === false) {
                return false;
            }
        }
        if ($this->user !== '' && !$this->authenticate($features)) {
            return false;
        }
        if ($this->command("MAIL FROM:<$from>", 250, 'expéditeur') === false
            || $this->command("RCPT TO:<$to>", array(250, 251), 'destinataire') === false
            || $this->command('DATA', 354, 'DATA') === false) {
            return false;
        }
        // Une ligne qui commence par un point est doublée, sinon le serveur y verrait la fin du message
        $data = preg_replace('/^\./m', '..', rtrim(preg_replace("/\r\n|\r|\n/", "\r\n", (string) $message), "\r\n"));
        return $this->command($data . "\r\n.", 250, 'remise du message') !== false;
    }

    private function authenticate($features)
    {
        $methods = preg_match('/^250[ -]AUTH[ =](.*)$/mi', $features, $m) ? strtoupper($m[1]) : '';
        if (strpos($methods, 'PLAIN') !== false) {
            $token = base64_encode("\0" . $this->user . "\0" . $this->password);
            return $this->command("AUTH PLAIN $token", 235, 'identification') !== false;
        }
        if (strpos($methods, 'LOGIN') !== false) {
            return $this->command('AUTH LOGIN', 334, 'identification') !== false
                && $this->command(base64_encode($this->user), 334, 'identification') !== false
                && $this->command(base64_encode($this->password), 235, 'identification') !== false;
        }
        return $this->fail('identification', 'le serveur ne propose ni PLAIN ni LOGIN'
            . ($this->encryption === 'none' ? ' sans chiffrement' : ''));
    }

    /** Envoie une commande et lit la réponse. Une erreur ne recopie jamais la commande (elle peut contenir le mot de passe). */
    private function command($line, $codes, $step)
    {
        if (@fwrite($this->socket, $line . "\r\n") === false) {
            return $this->fail($step, 'connexion coupée');
        }
        return $this->expect($codes, $step);
    }

    /** Réponse du serveur (plusieurs lignes possibles) ; false si son code n'est pas celui attendu */
    private function expect($codes, $step)
    {
        $reply = '';
        while (($line = @fgets($this->socket, 1024)) !== false) {
            $reply .= $line;
            if (strlen($line) < 4 || $line[3] !== '-') {
                break;
            }
        }
        if ($reply === '') {
            $meta = stream_get_meta_data($this->socket);
            return $this->fail($step, !empty($meta['timed_out']) ? 'pas de réponse du serveur' : 'connexion coupée');
        }
        if (!in_array((int) substr($reply, 0, 3), (array) $codes, true)) {
            return $this->fail($step, trim(preg_replace('/\s+/', ' ', $reply)));
        }
        return $reply;
    }

    private function fail($step, $reason)
    {
        $reason = (string) $reason;
        // Sous Windows, le message du système n'est pas toujours en UTF-8
        if (!mb_check_encoding($reason, 'UTF-8')) {
            $reason = mb_convert_encoding($reason, 'UTF-8', 'Windows-1252');
        }
        $this->error = $step . ' : ' . mb_substr($reason, 0, 300);
        return false;
    }

    /** Nom donné au serveur dans EHLO : le domaine de l'annuaire */
    private static function localName()
    {
        $host = parse_url((string) Config::get('siteRootUrl'), PHP_URL_HOST);
        return $host && preg_match('/^[A-Za-z0-9.-]+$/', $host) ? $host : 'localhost';
    }
}
