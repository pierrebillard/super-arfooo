<?php
/**
 * Super Arfooo - modération : connexion, mot de passe et accueil des modérateurs
 *
 * Réécrit en novembre 2026.
 */

class Moderation_MainController extends AppController
{
    function init()
    {
        $this->requireRole("moderator", "/moderation/main/login", array("login", "lostPassword"));
    }

    /** L'accueil de la modération est la file des fiches en attente */
    function indexAction()
    {
        $this->redirect(AppRouter::getRewrittedUrl("/moderation/site/waiting"));
    }

    function loginAction()
    {
        if (isset($this->request->email) && isset($this->request->password)) {
            if ($this->session->loginUser($this->request->email, $this->request->password, "email", "moderator")) {
                $this->redirect($this->moduleLink());
            }
            $this->set("loginError", 1);
            $this->set("loginLockedMinutes", (int) ceil($this->session->loginLockedSeconds / 60));
        }
    }

    function logOffAction()
    {
        $this->session->destroy();
        $this->redirect($this->moduleLink("login"));
    }

    /** Formulaire de changement du mot de passe, avec le résultat du dernier envoi */
    function changePasswordAction()
    {
        $result = isset($_GET['result']) && is_string($_GET['result']) ? $_GET['result'] : '';
        $known = in_array($result, array('saved', 'wrong', 'mismatch', 'empty'), true);
        $this->set("passwordResult", $known ? $result : '');
        $this->set("passwordMessage", $known ? _t('mainChangePassword_' . $result) : '');
    }

    /**
     * Nouveau mot de passe : le mot de passe actuel est demandé et la session reste ouverte.
     * (L'ancien code ne demandait rien, n'affichait rien et coupait la session à la page suivante.)
     */
    function saveNewPasswordAction()
    {
        $new = (string) $this->request->newPassword;
        $user = $this->user->findByPk($this->userId);

        if ($new === "") {
            $result = "empty";
        } elseif ($new !== (string) $this->request->repeatedNewPassword) {
            $result = "mismatch";
        } elseif (empty($user) || !PasswordHash::verify((string) $this->request->currentPassword, $user->password)) {
            $result = "wrong";
        } else {
            $hash = PasswordHash::hash($new);
            $this->user->updateByPk(array("password" => $hash), $this->userId);
            $this->session->set("password", $hash);
            $result = "saved";
        }
        $this->redirect($this->moduleLink("changePassword") . "?result=" . $result);
    }

    /**
     * Mot de passe oublié : un lien de réinitialisation part à l'adresse du compte. La réponse est la même que
     * l'adresse soit connue ou non ; seul un e-mail que le serveur refuse est signalé.
     */
    function lostPasswordAction()
    {
        if (empty($this->request->email)) {
            return;
        }
        $user = $this->user->find((new Criteria())->add("email", $this->request->email)->add("role", "moderator"));
        $this->set("resetState", $user && PasswordReset::request($user) === 'failed' ? 'failed' : 'sent');
    }
}
