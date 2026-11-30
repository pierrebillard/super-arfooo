-- ============================================================
-- Migration 035 : mot de passe oublié par lien de réinitialisation
-- La table verifications garde l'empreinte du jeton envoyé par e-mail (type passwordReset), une heure au plus.
-- Voir components/PasswordReset.php.
-- ============================================================
ALTER TABLE `{PREFIX}verifications`
    MODIFY `type` ENUM('newsletterEmailAdd','newsletterEmailDel','userEmail','siteEmail','passwordReset') NOT NULL;
