<?php
/**
 * Super Arfooo - contrôleur de base des pages publiques, de l'administration et de la modération
 *
 * Réécrit en novembre 2026.
 */

class AppController extends Controller
{
    protected $viewClass = "AppTemplateLiteView";

    /**
     * Réserve le contrôleur aux rôles donnés, à part les actions ouvertes aux visiteurs ;
     * sinon renvoi vers la page de connexion. Passe par l'Acl, qui refuse aussi les demandes
     * venues d'un autre site pour l'administration et la modération.
     */
    protected function requireRole($roles, $loginPath, array $guestActions = array())
    {
        foreach ((array) $roles as $role) {
            $this->acl->allow($role, $this->name, "*");
        }
        foreach ($guestActions as $action) {
            $this->acl->allow("guest", $this->name, $action);
        }
        if (!$this->acl->isAllowed($this->session->get("role"), $this->name, $this->action)) {
            $this->redirect(AppRouter::getRewrittedUrl($loginPath));
        }
    }

    /**
     * Variables de la page. Une liste paginée demandée au-delà de sa dernière page n'existe pas : page
     * introuvable, au lieu d'une page vide ou d'une copie de la première que les moteurs indexeraient.
     */
    protected function set($p1, $p2 = null)
    {
        if ($p1 === "pageNavigation" && is_array($p2) && isset($p2['currentPage'], $p2['totalPages'])
            && (int) $p2['currentPage'] > max(1, (int) $p2['totalPages'])) {
            $this->return404();
        }
        parent::set($p1, $p2);
    }

    /**
     * Vrai si le visiteur connecté est le webmaster de la fiche. Jamais vrai sans compte : une fiche sans
     * webmaster (webmasterId 0) n'appartient à aucun visiteur, et « 0 » == false est vrai en PHP.
     */
    protected function ownsSite($site)
    {
        $userId = (int) $this->userId;
        return !empty($site) && $userId > 0 && (int) $site->webmasterId === $userId;
    }

    /** « https://annuaire.fr » (sans chemin), d'après siteRootUrl */
    protected function siteOrigin()
    {
        $parts = parse_url((string) Config::get('siteRootUrl'));
        return (isset($parts['scheme']) ? $parts['scheme'] : 'https') . '://' . (isset($parts['host']) ? $parts['host'] : '')
             . (isset($parts['port']) ? ':' . $parts['port'] : '');
    }

    /** Jeton des formulaires de l'administration, créé une fois par session */
    protected function adminFormToken()
    {
        if (!$this->session->get('adminFormToken')) {
            $this->session->set('adminFormToken', bin2hex(random_bytes(16)));
        }
        return (string) $this->session->get('adminFormToken');
    }

    /** Envoi de formulaire (POST) portant le bon jeton de l'administration ? */
    protected function validAdminPost()
    {
        return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
            && hash_equals($this->adminFormToken(), (string) $this->request->token);
    }

    /**
     * Morceau de page chargé dans une fenêtre (contact, signalement, avis, photo, mot de passe oublié) :
     * un moteur de recherche qui suit son adresse ne doit pas l'indexer.
     */
    protected function popupPage()
    {
        header('X-Robots-Tag: noindex, nofollow');
    }

    /** Page précédente si elle est sur l'annuaire, sinon $fallback */
    protected function backTo($fallback)
    {
        $referer = (string) $this->request->getRefererUrl();
        $root = (string) Config::get("siteRootUrl");
        $sameSite = $referer !== '' && (($referer[0] === '/' && substr($referer, 0, 2) !== '//')
            || ($root !== '' && stripos($referer, rtrim($root, '/') . '/') === 0));
        return $sameSite ? $referer : $fallback;
    }

    /** Listes proposées par les formulaires d'une fiche et d'une catégorie (administration et modération) */
    protected function setItemFormChoices()
    {
        foreach (array(
            "allKeywordsList" => $this->keyword->generateSortedList(),
            "yesNoOptions" => array("0" => _t("No"), "1" => _t("Yes")),
            "priorites" => range(0, 10),
            "adCriterias" => $this->adCriteria->getSelectList(),
        ) as $name => $choices) {
            $this->set($name, $choices);
        }
    }

    /** Formulaire d'une fiche pour l'administrateur ou le modérateur : ses avis, les catégories, les webmasters */
    protected function setSiteFormLists($siteId)
    {
        $this->set("comments", $this->comment->findAll((new Criteria())->add("siteId", $siteId)));
        $this->set("selectCategories", $this->category->createOptionsList());
        $this->set("webmasters", $this->user->getArray((new Criteria())->add("role", "webmaster"), "email"));
        $this->setItemFormChoices();
    }

    /** Lignes tapées dans une zone de texte : une valeur par ligne, espaces du bord retirés, lignes vides écartées */
    protected static function typedLines($text)
    {
        return array_values(array_filter(array_map("trim", preg_split("#\r?\n#", (string) $text)), "strlen"));
    }

    /** Retire d'une liste de bannissement les entrées cochées, puis revient à la liste */
    protected function unban(Model $list, $checked, $page)
    {
        if (!empty($checked)) {
            $list->del((new Criteria())->add("banId", (array) $checked, "IN"));
        }
        $this->redirect($this->moduleLink($page));
    }
}
