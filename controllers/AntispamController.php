<?php
/**
 * Super Arfooo - Champs anti-spam des formulaires publics (remplace CaptchaController)
 *
 * /antispam/fields : horodatage signé du formulaire et clé publique Turnstile (vide si Turnstile n'est pas actif),
 * lus par javascript/jquery/jquery.antiSpam.js à l'ouverture de chaque formulaire. Voir components/AntiSpam.php.
 */
class AntispamController extends AppController
{
    function fieldsAction()
    {
        header('Cache-Control: no-store');
        $fields = AntiSpam::formFields();
        $this->set("time", $fields['time']);
        $this->set("token", $fields['token']);
        $this->set("honeypot", AntiSpam::HONEYPOT);
        $this->set("siteKey", AntiSpam::turnstileEnabled() ? AntiSpam::siteKey() : "");
        $this->set("language", Config::get("language") === "fr" ? "fr" : "en");
        $this->viewClass = "JsonView";
    }
}
