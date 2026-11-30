<?php
/**
 * Super Arfooo - administration : comptes (administrateurs, modérateurs, webmasters), mot de passe,
 * adresses IP et e-mails bannis, adresses de la lettre d'information
 *
 * Réécrit en novembre 2026.
 */

class Admin_UserController extends AppController
{
    const WEBMASTERS_PER_PAGE = 50;

    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Formulaire de changement du mot de passe, avec le résultat du dernier envoi */
    function indexAction()
    {
        $result = isset($_GET['result']) && is_string($_GET['result']) ? $_GET['result'] : '';
        $known = in_array($result, array('saved', 'wrong', 'mismatch', 'empty'), true);
        $this->set("passwordMessage", $known ? _t('userIndex_' . $result) : '');
    }

    /**
     * Nouveau mot de passe de l'administrateur connecté, après contrôle du mot de passe actuel ;
     * la session reste ouverte. (L'ancien code mettait le nouveau mot de passe sur tous les comptes
     * administrateurs à la fois, sans rien demander, et coupait la session.)
     */
    function saveNewAdminPasswordAction()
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
        $this->redirect($this->moduleLink() . "?result=" . $result);
    }

    function administratorAction()
    {
        $this->set("admins", $this->user->getUsersWithRole("administrator"));
    }

    /** Modérateurs, avec le nombre de fiches validées, refusées et bannies par chacun */
    function moderatorAction()
    {
        $moderators = $this->user->getUsersWithRole("moderator");
        $stats = $this->statistic->getModeratorsStats();
        foreach ($moderators as $moderator) {
            $id = $moderator->userId;
            $moderator->validatedCount = $stats['validated'][$id]['validatedSitesCount'] ?? 0;
            $moderator->refusedCount = $stats['refused'][$id]['refusedSitesCount'] ?? 0;
            $moderator->bannedCount = $stats['banned'][$id]['bannedSitesCount'] ?? 0;
        }
        $this->set("moderators", $moderators);
    }

    /** Webmasters, ceux qui ont le plus de fiches d'abord, recherche par adresse */
    function webmasterAction($page = 1)
    {
        $page = max(1, (int) $page);
        $c = new Criteria();
        $c->add("role", "webmaster");
        $total = $this->user->getCount($c);
        $this->set("pageNavigation", array(
            "baseLink" => "/admin/user/webmaster/",
            "totalPages" => ceil($total / self::WEBMASTERS_PER_PAGE),
            "currentPage" => $page,
        ));
        $c->setPagination($page, self::WEBMASTERS_PER_PAGE);
        $this->set("webmastersCount", $total);
        $c->addLeftJoin("sites", "sites.webmasterId", "users.userId");
        $c->addGroup("userId");
        $c->addOrder("sitesCount DESC");
        if (!empty($this->request->searchedEmail)) {
            $c->add('users.email', '%' . $this->request->searchedEmail . '%', 'LIKE');
            $this->set('searchedEmail', $this->request->searchedEmail);
        }
        $this->set("webmasters", $this->user->findAll($c, "userId, email, COUNT(siteId) as sitesCount"));
    }

    /** Compte du rôle donné, ou null */
    private function accountWithRole($userId, $role)
    {
        $user = $this->user->findByPk((int) $userId);
        return (!empty($user) && $user->role == $role) ? $user : null;
    }

    function editAdministratorAction($userId)
    {
        $administrator = $this->accountWithRole($userId, "administrator");
        if (!$administrator) {
            return $this->return404();
        }
        $this->set("administrator", $administrator);
    }

    function editModeratorAction($moderatorId)
    {
        $moderator = $this->accountWithRole($moderatorId, "moderator");
        if (!$moderator) {
            return $this->return404();
        }
        $this->set("moderator", $moderator);
    }

    function editWebmasterAction($webmasterId)
    {
        $webmaster = $this->accountWithRole($webmasterId, "webmaster");
        if (!$webmaster) {
            return $this->return404();
        }
        $c = new Criteria();
        $c->add("webmasterId", $webmaster->userId);
        $this->set("userSites", $this->site->findAll($c));
        $this->set("webmaster", $webmaster);
    }

    /**
     * Compte administrateur modifié (identifiant, qui sert aussi d'adresse, et mot de passe) ou supprimé.
     * Seuls les comptes administrateurs sont touchés ; le compte 1 et le compte connecté ne se suppriment pas.
     */
    function saveAction()
    {
        $admin = $this->accountWithRole($this->request->userId, "administrator");
        if (!$admin) {
            return $this->return404();
        }
        if (isset($this->request->delete)) {
            if ($admin->userId != 1) {
                $this->deleteAction($admin->userId);
            }
            $this->redirect($this->moduleLink("administrator"));
        }
        $login = trim((string) $this->request->login);
        $data = array();
        if ($login !== "" && !$this->loginTaken($login, $admin->userId)) {
            $data["login"] = $login;
            $data["email"] = $login;
        }
        if ((string) $this->request->password !== "") {
            $data['password'] = PasswordHash::hash($this->request->password);
        }
        if ($data) {
            $this->user->updateByPk($data, $admin->userId);
            if ($admin->userId == $this->userId && isset($data['password'])) {
                $this->session->set("password", $data['password']);
            }
        }
        $this->redirect($this->moduleLink("administrator"));
    }

    /** Adresse d'un modérateur modifiée, ou modérateur supprimé */
    function updateModeratorAction($moderatorId)
    {
        $moderator = $this->accountWithRole($moderatorId, "moderator");
        if (!$moderator) {
            return $this->return404();
        }
        if (isset($this->request->delete)) {
            $this->deleteAction($moderator->userId);
        }
        // Adresse vide, ou déjà celle d'un autre compte : rien n'est changé (la base refusait le doublon par une erreur)
        $email = trim((string) $this->request->email);
        if ($email !== "" && !$this->loginTaken($email, $moderator->userId)) {
            $this->user->updateByPk(array("email" => $email), $moderator->userId);
        }
        $this->redirect($this->moduleLink("moderator"));
    }

    /** Adresse d'un webmaster modifiée (et reportée sur ses fiches), ou webmaster supprimé */
    function updateWebmasterAction($webmasterId)
    {
        if (isset($this->request->delete)) {
            $this->deleteWebmasterAction($webmasterId);
        }
        // Seule une adresse e-mail valide, que n'a aucun autre compte, remplace l'ancienne : une adresse vide
        // privait le webmaster de sa connexion, et un doublon faisait répondre la base par une erreur
        $email = trim((string) $this->request->email);
        if ($this->accountWithRole($webmasterId, "webmaster") && filter_var($email, FILTER_VALIDATE_EMAIL)
            && !$this->loginTaken($email, (int) $webmasterId)) {
            $this->user->changeUserEmail((int) $webmasterId, $email);
        }
        $this->redirect($this->moduleLink("webmaster"));
    }

    function deleteWebmasterAction($webmasterId)
    {
        if ($this->accountWithRole($webmasterId, "webmaster")) {
            $this->user->delByPk((int) $webmasterId);
        }
        $this->redirect($this->moduleLink("webmaster"));
    }

    /** Suppression d'un compte (jamais le compte connecté), retour à la liste de son rôle */
    function deleteAction($userId)
    {
        $user = $this->user->findByPk((int) $userId);
        if (empty($user)) {
            return $this->return404();
        }
        $back = $this->moduleLink($user->role);
        if ($user->userId != $this->userId) {
            $user->del();
        }
        $this->redirect($back);
    }

    /** Nouveau modérateur ou administrateur (un identifiant déjà pris est refusé) */
    function saveNewUserAction()
    {
        $role = (string) $this->request->role;
        $login = trim((string) $this->request->login);
        $valid = in_array($role, array("moderator", "administrator"), true);

        if ($valid && $login !== "" && (string) $this->request->password !== "" && !$this->loginTaken($login)) {
            $user = new UserRecord();
            $user->login = $login;
            $user->email = $login;
            $user->password = PasswordHash::hash($this->request->password);
            $user->role = $role;
            $user->save();

            $refusal = new RefusalRecord();
            $refusal->moderatorId = $user->userId;
            $refusal->refusedSitesCount = 0;
            $refusal->save();
        }
        $this->redirect($this->moduleLink($valid ? $role : "administrator"));
    }

    /** Identifiant (ou adresse) déjà utilisé par un autre compte ? */
    private function loginTaken($login, $exceptUserId = 0)
    {
        foreach (array("login", "email") as $column) {
            $c = new Criteria();
            $c->add($column, $login);
            $c->add("userId", (int) $exceptUserId, "<>");
            if ($this->user->getCount($c) > 0) {
                return true;
            }
        }
        return false;
    }

    function banIpAction()
    {
        $this->set("bannedIps", $this->bannedIp->getArray(null, "remoteIP"));
    }

    /** Une adresse IP par ligne ; « * » remplace une partie (192.168.*) */
    function saveNewIpBanAction()
    {
        foreach (self::typedLines($this->request->bannedIps) as $ip) {
            if (preg_match('#^[0-9a-f:.*]+$#i', $ip)) {
                $ban = new BannedIpRecord();
                $ban->remoteIp = $ip;
                $ban->save();
            }
        }
        $this->redirect($this->moduleLink("banIp"));
    }

    function deleteIpBanAction()
    {
        $this->unban($this->bannedIp, $this->request->unbanIps, "banIp");
    }

    function banEmailAction()
    {
        $this->set("bannedEmails", $this->bannedEmail->getArray(null, "email"));
    }

    /** Une adresse ou un motif par ligne */
    function saveNewEmailBanAction()
    {
        foreach (self::typedLines($this->request->bannedEmails) as $email) {
            $ban = new BannedEmailRecord();
            $ban->email = $email;
            $ban->save();
        }
        $this->redirect($this->moduleLink("banEmail"));
    }

    function deleteEmailBanAction()
    {
        $this->unban($this->bannedEmail, $this->request->unbanEmails, "banEmail");
    }

    /** Envoi de la lettre d'information : adresse d'expédition et nombre de destinataires */
    function newsletterAction()
    {
        $admin = $this->user->find((new Criteria())->add("role", "administrator")->setLimit(1), "email");
        $this->set('adminEmail', $admin ? $admin->email : '');
        $task = new NewsletterBackgroundTask();
        $this->set('statistic', array(
            'subscribersEmailsCount' => count($task->getEmails('subscribers')),
            'allCount' => count($task->getEmails('all')),
        ));
    }

    function newsletterEmailAction()
    {
        $this->set("newsletterEmailsCount", $this->newsletterEmail->getCount((new Criteria())->add("active", "1")));
    }

    /**
     * Import d'un fichier d'adresses (une par ligne), qui remplace la liste des abonnés.
     * Les lignes qui ne sont pas des adresses valides et les doublons sont écartés.
     */
    function importNewsletterEmailAction()
    {
        $csvFile = new UploadedFile("csvFile");
        try {
            $csvFile->validate();
            $emails = array();
            foreach (preg_split("#[\r\n]+#", (string) file_get_contents($csvFile->getTempName())) as $line) {
                $email = trim($line, " \t\"';,");
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $emails[strtolower($email)] = $email;
                }
            }
            $this->newsletterEmail->del(new Criteria());
            foreach ($emails as $email) {
                $record = new NewsletterEmailRecord();
                $record->email = $email;
                $record->active = "1";
                $record->save();
            }
        } catch (Exception $e) {
            // fichier absent ou refusé : la liste reste telle quelle
        }
        $this->redirect($this->moduleLink("newsletterEmail"));
    }

    /** Export des abonnés et des webmasters qui acceptent la lettre (un fichier .csv, une adresse par ligne) */
    function exportNewsletterEmailAction()
    {
        $this->autoRender = false;
        $emails = array();

        $c = new Criteria();
        $c->add("active", "1");
        foreach ($this->newsletterEmail->findAll($c, "email") as $row) {
            $emails[] = $row['email'];
        }
        $c = new Criteria();
        $c->add("newsletterActive", 1);
        foreach ($this->site->findAll($c, "DISTINCT webmasterEmail") as $row) {
            if ($row['webmasterEmail']) {
                $emails[] = $row['webmasterEmail'];
            }
        }
        $content = implode("\r\n", array_unique($emails)) . "\r\n";
        header("Content-type: application/octet-stream");
        header('Content-Disposition: attachment; filename="newsletter-emails-' . date("Y-m-d") . '.csv"');
        header("Content-length: " . strlen($content));
        echo $content;
    }
}
