<?php
/**
 * Super Arfooo - adresses e-mail cachées aux robots sur les pages publiques
 *
 * Chaque adresse écrite dans la page (texte ou lien mailto:) devient un bouton « Cliquer pour voir l'e-mail ».
 * L'adresse n'est pas dans le code de la page : le bouton porte l'adresse retournée puis codée en base64, et
 * javascript/main/theme.js la remet en clair au clic, sous forme de lien mailto:. Les robots qui ramassent
 * les adresses pour le spam lisent le code de la page, sans cliquer.
 *
 * Appliqué par FrontController à la page finie, hors administration et modération : les textes saisis dans
 * l'administration (mentions légales, conditions, descriptions des fiches) sont donc couverts. L'en-tête de la
 * page, les scripts, les styles, les zones de saisie et les attributs des balises ne sont pas touchés.
 */
class EmailShield
{
    const EMAIL = '[A-Za-z0-9._%+-]+@[A-Za-z0-9](?:[A-Za-z0-9-]*[A-Za-z0-9])?(?:\.[A-Za-z0-9](?:[A-Za-z0-9-]*[A-Za-z0-9])?)*\.(?!(?:png|jpe?g|gif|webp|svg|avif)\b)[A-Za-z]{2,24}';

    /** Balises dont le contenu reste tel quel */
    const SKIP = array('script', 'style', 'textarea', 'noscript', 'title', 'code', 'pre', 'button', 'option', 'template');

    /** Page HTML avec ses adresses remplacées par des boutons ; tout autre contenu est rendu tel quel */
    public static function protect($html)
    {
        if (!is_string($html) || strpos($html, '@') === false) {
            return $html;
        }
        $start = stripos($html, '<body');
        if ($start === false) {
            return $html;
        }
        $head = substr($html, 0, $start);
        $body = substr($html, $start);
        if (strpos($body, '@') === false) {
            return $html;
        }
        $label = htmlspecialchars(Translate::getInstance(Config::get('language'))->getPhrase('emailShield_reveal'), ENT_QUOTES, 'UTF-8');

        // Liens mailto: entiers (le texte du lien répète souvent l'adresse)
        $body = preg_replace_callback(
            '#<a\b[^>]*\bhref\s*=\s*(["\'])\s*mailto:([^"\'?]+)[^"\']*\1[^>]*>.*?</a\s*>#is',
            function ($m) use ($label) {
                $email = trim(html_entity_decode(rawurldecode($m[2]), ENT_QUOTES, 'UTF-8'));
                if (!preg_match('/^' . self::EMAIL . '$/', $email)) {
                    return $m[0];
                }
                return self::button($email, $label);
            },
            $body
        );
        if (strpos($body, '@') === false) {
            return $head . $body;
        }

        // Adresses dans le texte, hors des balises à garder telles quelles
        $parts = preg_split('#(<[^>]*>)#', $body, -1, PREG_SPLIT_DELIM_CAPTURE);
        $skipDepth = 0;
        $skipTag = '';
        foreach ($parts as $i => $part) {
            if ($part === '') {
                continue;
            }
            if ($part[0] === '<') {
                if (preg_match('#^<(/?)([a-z][a-z0-9-]*)#i', $part, $t)) {
                    $tag = strtolower($t[2]);
                    if ($skipDepth > 0) {
                        if ($tag === $skipTag) {
                            $skipDepth += $t[1] === '/' ? -1 : 1;
                        }
                    } elseif ($t[1] === '' && in_array($tag, self::SKIP, true) && substr($part, -2) !== '/>') {
                        $skipDepth = 1;
                        $skipTag = $tag;
                    }
                }
                continue;
            }
            if ($skipDepth > 0 || strpos($part, '@') === false) {
                continue;
            }
            $parts[$i] = preg_replace_callback('/' . self::EMAIL . '/', function ($m) use ($label) {
                return self::button(html_entity_decode($m[0], ENT_QUOTES, 'UTF-8'), $label);
            }, $part);
        }
        return $head . implode('', $parts);
    }

    /** Bouton qui remplace une adresse */
    private static function button($email, $label)
    {
        return '<button type="button" class="email-reveal" data-e="' . base64_encode(strrev($email)) . '">'
             . '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>'
             . '<span>' . $label . '</span></button>';
    }
}
