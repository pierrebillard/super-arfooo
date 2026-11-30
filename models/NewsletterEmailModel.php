<?php
/**
 * Super Arfooo - adresses inscrites à la lettre d'information
 *
 * Réécrit en novembre 2026.
 * Adresse contrôlée par filter_var (l'ancienne expression refusait les extensions de plus de 4 lettres : .online, .agency...).
 */
class NewsletterEmailModel extends Model
{
    protected $primaryKey = "emailId";

    /**
     * Contrôle d'une demande d'inscription (addEmail) ou de désinscription (deleteEmail) :
     * clé de message d'erreur, ou '' si tout va bien
     */
    function validate($request)
    {
        $email = trim((string) $request->email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "javascript_config_email_format";
        }
        $c = new Criteria();
        $c->add("email", $email);
        $exists = $this->getCount($c) > 0;
        if (!$exists) {
            $c = new Criteria();
            $c->add("webmasterEmail", $email);
            $exists = $this->site->getCount($c) > 0;
        }
        if (!empty($request->addEmail) && $exists) {
            return "This email was added earlier";
        }
        if (!empty($request->deleteEmail) && !$exists) {
            return "This email do not exists in our db";
        }
        return '';
    }

    /** Adresse ajoutée en attente de confirmation */
    function addEmail($email)
    {
        $record = new NewsletterEmailRecord();
        $record->email = $email;
        $record->active = 0;
        $record->save();
        return $record;
    }
}

class NewsletterEmailRecord extends ModelRecord
{
}
