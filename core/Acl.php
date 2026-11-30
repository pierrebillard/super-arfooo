<?php
/**
 * Super Arfooo - droits d'accès aux actions des contrôleurs, par rôle
 *
 * Réécrit en novembre 2026. Chaque contrôleur déclare dans init() ce que chaque rôle peut faire
 * (allow), puis demande isAllowed() pour l'action en cours.
 *
 * Protection contre les demandes forgées (CSRF) : une page d'un autre site peut faire ouvrir à un
 * administrateur connecté une adresse comme /admin/site/delete/5. Une demande venue d'un autre site est
 * donc traitée comme celle d'un visiteur non connecté (rôle guest) :
 *  - administrateur et modérateur : toute demande venue d'un autre site ;
 *  - webmaster : les envois de formulaire et les actions de suppression venus d'un autre site
 *    (les liens des e-mails vers l'espace webmaster continuent de fonctionner).
 * L'origine est lue dans l'en-tête Sec-Fetch-Site, que le navigateur ajoute lui-même et qu'une page ne
 * peut pas modifier (Chrome, Edge, Firefox, Safari 16.4 et suivants). Pour un navigateur plus ancien,
 * c'est l'adresse de la page d'origine (Referer) qui est contrôlée, comme avant.
 *
 * Une adresse ouverte hors de toute page (lien cliqué dans une messagerie de bureau, favori, adresse tapée)
 * n'est ni « d'un autre site » ni « de l'annuaire » : le navigateur dit « none ». Elle reste permise pour
 * afficher une page, jamais pour une action qui modifie (DIRECT_FORBIDDEN) : dans l'annuaire, ces actions
 * partent toujours d'un bouton ou d'un lien d'une page de l'annuaire.
 */
class Acl extends CoreObject
{
    private static $instance = null;
    private $allows = array();

    /** Rôles connectés, concernés par la protection */
    const PRIVILEGED = array("administrator", "moderator", "webmaster");

    /** Actions qu'un webmaster ne peut pas lancer depuis un autre site */
    const WEBMASTER_PROTECTED = '#^(delete|ban|remove|reset)#i';

    /** Actions qui modifient : jamais lancées par une adresse ouverte hors d'une page de l'annuaire */
    const DIRECT_FORBIDDEN = '#^(delete|save|update|upload|send|import|test|remove|(ban|reset|clear|markReviewed|setThumb|validate|refuse|stop|pause|resume|start|nextStart)$)#i';

    /**
     * @return Acl
     */
    public static function getInstance()
    {
        return self::$instance ?? (self::$instance = new self());
    }

    /**
     * Autorise $role à lancer $controller->$method ($method « * » : toutes les actions du contrôleur)
     */
    public function allow($role, $controller, $method)
    {
        $this->allows[$role][$controller][$method] = true;
    }

    /**
     * $role peut-il lancer $controller->$method ? Un rôle connecté a aussi les droits d'un visiteur.
     * @return bool
     */
    public function isAllowed($role, $controller, $method)
    {
        if (in_array($role, self::PRIVILEGED) && $this->isForeignRequest($role, $method)) {
            return $this->isAllowed("guest", $controller, $method);
        }

        $rights = isset($this->allows[$role][$controller]) ? $this->allows[$role][$controller] : array();
        if (!empty($rights["*"]) || !empty($rights[$method])) {
            return true;
        }
        // Rien pour ce rôle : un compte connecté garde les droits d'un visiteur
        return $role != "guest" && $this->isAllowed("guest", $controller, $method);
    }

    /**
     * La demande vient-elle d'un autre site, dans un cas où le rôle ne doit pas l'accepter ?
     */
    private function isForeignRequest($role, $action)
    {
        $site = isset($_SERVER['HTTP_SEC_FETCH_SITE']) ? strtolower($_SERVER['HTTP_SEC_FETCH_SITE']) : "";

        $changes = $role !== "webmaster" && preg_match(self::DIRECT_FORBIDDEN, (string) $action) === 1;
        if ($site !== "") {
            // same-origin : page de l'annuaire ; none : adresse tapée, favori, lien d'une messagerie de bureau
            $foreign = !in_array($site, array("same-origin", "none"), true) || ($site === "none" && $changes);
        } else {
            // Navigateur sans Sec-Fetch-Site : adresse de la page d'origine, quand le navigateur la donne ;
            // sans elle, une action qui modifie est refusée
            $refererUrl = Request::getInstance()->getRefererUrl();
            $siteRootUrl = Config::get("siteRootUrl");
            $foreign = $refererUrl ? strncmp($siteRootUrl, $refererUrl, strlen($siteRootUrl)) != 0 : $changes;
        }

        if (!$foreign) {
            return false;
        }
        if ($role !== "webmaster") {
            return true;
        }
        $httpMethod = isset($_SERVER['REQUEST_METHOD']) ? strtoupper($_SERVER['REQUEST_METHOD']) : "GET";
        return $httpMethod !== "GET" || preg_match(self::WEBMASTER_PROTECTED, (string) $action) === 1;
    }
}
