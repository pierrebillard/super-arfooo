<?php
/**
 * Super Arfooo - contrôleur : les actions d'une partie du site (XxxController, méthodes xxxAction)
 *
 * Réécrit en novembre 2026.
 * session, request, response, acl et userId se chargent à la première utilisation ; toute autre propriété
 * inconnue donne le modèle du même nom ($this->site : SiteModel).
 */
#[AllowDynamicProperties]
abstract class Controller extends CoreObject
{
    /** Action en cours (« index », « edit »...) */
    public $action;
    /** Nom du contrôleur sans « Controller » (« Admin_Site ») */
    public $name;
    /** Dernière partie du nom, première lettre en minuscule (« site ») : dossier des gabarits */
    public $niceName = "";
    /** Variables passées au gabarit */
    public $viewVars = array();
    /** Gabarit à afficher (sinon celui de l'action) */
    public $viewFile;
    /** Dossier de la partie du site (« admin/ », « moderation/ » ou vide) */
    public $localDir = "";

    /** @var Session */
    public $session;
    /** @var Request */
    protected $request;
    /** @var Response */
    protected $response;
    /** @var Acl */
    protected $acl;
    protected $userId;

    protected $autoRender = true;
    protected $viewClass = "TemplateLiteView";
    /** Modèles chargés à la demande (comme les autres propriétés inconnues) */
    protected $models = array();
    protected $data;

    public function __construct()
    {
        $this->name = substr(get_class($this), 0, -strlen("Controller"));
        $parts = explode("_", $this->name);
        $this->niceName = lcfirst(end($parts));

        // Propriétés retirées pour passer par __get à la première lecture
        foreach (array_merge($this->models, array("userId", "session", "request", "response", "acl")) as $field) {
            unset($this->$field);
        }
    }

    /**
     * Première lecture d'une propriété : un service partagé (session, requête, réponse, droits d'accès),
     * le numéro du compte connecté, ou le modèle qui porte ce nom
     */
    public function __get($name)
    {
        $shared = array("session" => "Session", "request" => "Request", "response" => "Response", "acl" => "Acl");
        if (isset($shared[$name])) {
            $class = $shared[$name];
            return $this->$name = $class::getInstance();
        }
        if ($name === "userId") {
            return $this->userId = $this->session->get("userId");
        }
        return $this->$name = Model::factoryInstance($name);
    }

    /**
     * Variable(s) pour le gabarit : set("nom", valeur) ou set(array(nom => valeur))
     */
    protected function set($p1, $p2 = null)
    {
        if ($p2 === null && is_array($p1)) {
            foreach ($p1 as $key => $value) {
                $this->viewVars[$key] = $value;
            }
        } else {
            $this->viewVars[$p1] = $p2;
        }
    }

    /** Message pour le gabarit : erreur s'il commence par « - » (errorMessage), sinon okMessage */
    protected function throwInfo($msg)
    {
        if (isset($msg[0]) && $msg[0] == "-") {
            $this->set("errorMessage", substr($msg, 1));
        } else {
            $this->set("okMessage", $msg);
        }
    }

    /**
     * Adresse d'une action de ce contrôleur (adresse lisible si la réécriture est active)
     * @return string
     */
    protected function moduleLink($action = "", $absolute = true)
    {
        $url = ($this->localDir ? "/" . rtrim($this->localDir, "/") : "") . "/" . $this->niceName;
        if ($action) {
            $url .= "/" . $action;
        }
        $url = AppRouter::getRewrittedUrl($url, $absolute);
        // (l'ancien code collait ici l'adresse à elle-même au lieu d'ajouter le « / » de tête)
        if ($absolute && ($url === "" || $url[0] != "/")) {
            $url = "/" . $url;
        }
        return $url;
    }

    /** Contenu de la page, par la vue du contrôleur */
    public function render()
    {
        return $this->autoRender ? (new $this->viewClass())->render($this) : "";
    }

    /** Redirige vers $url et arrête le script */
    protected function redirect($url, $httpCode = 302)
    {
        header("Location: " . str_replace(array("\r", "\n"), "", (string) $url), true, $httpCode);
        exit();
    }

    /** Page « introuvable » (gabarit front/404 de la partie du site) et arrêt du script */
    protected function return404()
    {
        http_response_code(404);
        $this->niceName = "front";
        $this->viewFile = "404";
        Display::set("adPage", "error404");
        echo $this->render();
        exit();
    }
}
