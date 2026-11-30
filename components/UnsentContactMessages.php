<?php
/**
 * Super Arfooo - Messages de la page Contact qui n'ont pas pu partir par e-mail (version 1.2.0)
 *
 * Quand le serveur d'envoi refuse un message de la page Contact, controllers/ContactController.php (keepUnsentMessage)
 * en garde une copie dans save/messages-contact-non-envoyes.php : première ligne « <?php exit; ?> » (le fichier n'est
 * jamais lisible depuis le Web), puis une ligne JSON par message (date, email, title, message, ip).
 * L'administration les montre : carte du tableau de bord, page Annuaire > Messages de contact non envoyés.
 */
class UnsentContactMessages
{
    const FILE = 'save/messages-contact-non-envoyes.php';

    private static function path()
    {
        return CODE_ROOT_DIR . self::FILE;
    }

    /** Lignes de messages du fichier (sans la première ligne de garde) ; tableau vide sans fichier */
    private static function lines()
    {
        $file = self::path();
        if (!is_file($file)) {
            return array();
        }
        $lines = @file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!is_array($lines)) {
            return array();
        }
        return array_values(array_filter($lines, function ($line) {
            return strpos(ltrim($line), '{') === 0;
        }));
    }

    /** Nombre de messages gardés (pour le tableau de bord et le menu) */
    public static function count()
    {
        return count(self::lines());
    }

    /**
     * Messages gardés, du plus récent au plus ancien : array(date, email, title, message, ip) ; une ligne illisible
     * est sautée. Les textes sont rendus tels quels : le gabarit les échappe.
     */
    public static function all()
    {
        $messages = array();
        foreach (self::lines() as $line) {
            $m = json_decode($line, true);
            if (!is_array($m)) {
                continue;
            }
            $email = trim((string) ($m['email'] ?? ''));
            $messages[] = array(
                'date' => (string) ($m['date'] ?? ''),
                'email' => $email,
                // Lien mailto seulement pour une adresse valable (sinon l'adresse s'affiche sans lien)
                'emailValid' => filter_var($email, FILTER_VALIDATE_EMAIL) !== false,
                'title' => (string) ($m['title'] ?? ''),
                'message' => (string) ($m['message'] ?? ''),
                'ip' => (string) ($m['ip'] ?? ''),
            );
        }
        // Le fichier va du plus ancien au plus récent : retourné d'abord, deux messages de la même seconde restent dans l'ordre
        $messages = array_reverse($messages);
        usort($messages, function ($a, $b) {
            return strcmp($b['date'], $a['date']);
        });
        return $messages;
    }

    /** Efface tous les messages gardés (bouton « Tout effacer ») ; vrai si le fichier n'existe plus */
    public static function clear()
    {
        $file = self::path();
        return !is_file($file) || @unlink($file);
    }
}
