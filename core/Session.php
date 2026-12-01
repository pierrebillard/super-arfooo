<?php
/**
 * Super Arfooo - session du visiteur : compte connecté, rôle, valeurs gardées d'une page à l'autre
 *
 * Réécrit en novembre 2026.
 *  - à chaque page, le compte d'une session ouverte est relu : supprimé, désactivé, rôle ou mot de passe
 *    changé, il est déconnecté ;
 *  - cookie « se souvenir de moi » accepté pour les comptes webmasters seulement ;
 *  - nouvel identifiant de session à la connexion (contre la fixation de session) ;
 *  - la déconnexion supprime le cookie de session avec son vrai chemin (l'ancien code se trompait de chemin
 *    pour un annuaire installé dans un sous-dossier, et le cookie restait) ;
 *  - la session ne s'ouvre que si le visiteur en a déjà une (son témoin est là) ou si la page y écrit quelque
 *    chose. Un simple visiteur, ou un robot, n'en a pas : ses pages ne portent ni témoin ni interdiction de
 *    cache, et le serveur ne garde aucun fichier pour lui. Une session restée vide est refermée.
 */
class Session extends CoreObject
{
    private static $instance = null;

    /** @return Session */
    public static function getInstance()
    {
        return self::$instance ?? (self::$instance = new self());
    }

    /** Clés qui ne justifient pas de garder une session : rôle « visiteur », ancien choix de langue */
    const IDLE_KEYS = array('role' => true, 'arfooo_lang' => true);

    private function __construct()
    {
        // Une session déjà ouverte, ou un témoin de session présenté par le navigateur : on la reprend
        if (session_status() === PHP_SESSION_NONE && isset($_COOKIE[session_name()])) {
            session_start();
        }
        if (!$this->revalidate()
            && !$this->loginFromRememberToken(Request::getInstance()->getCookie("rememberToken"))) {
            if ($this->started()) {
                $_SESSION['role'] = "guest";
                $this->closeIfIdle();
            }
        }
    }

    private function started()
    {
        return session_status() === PHP_SESSION_ACTIVE;
    }

    /** Ouvre la session si elle ne l'est pas encore (au moment d'y écrire) */
    private function start()
    {
        if (!$this->started() && !headers_sent()) {
            session_start();
        }
        return $this->started();
    }

    /**
     * Session sans compte et sans rien d'utile dedans : elle est détruite et son témoin retiré, pour que ce
     * visiteur retrouve des pages sans témoin ni interdiction de cache.
     */
    private function closeIfIdle()
    {
        if (array_diff_key($_SESSION, self::IDLE_KEYS) || headers_sent()) {
            return;
        }
        $name = session_name();
        $params = session_get_cookie_params();
        $_SESSION = array();
        session_destroy();
        // En-têtes posés par l'ouverture de la session : interdiction de cache, et témoin d'un nouvel identifiant
        // (mode strict). Les autres témoins de la page sont gardés.
        $kept = array();
        foreach (headers_list() as $header) {
            if (stripos($header, 'Set-Cookie:') === 0 && stripos($header, 'Set-Cookie: ' . $name . '=') !== 0) {
                $kept[] = $header;
            }
        }
        header_remove('Set-Cookie');
        foreach ($kept as $header) {
            header($header, false);
        }
        foreach (array('Cache-Control', 'Pragma', 'Expires') as $h) {
            header_remove($h);
        }
        setcookie($name, '', array('expires' => time() - 42000, 'path' => $params['path'], 'domain' => $params['domain'],
            'secure' => $params['secure'], 'httponly' => $params['httponly'], 'samesite' => $params['samesite'] ?: 'Lax'));
        unset($_COOKIE[$name]);
    }

    /** Le compte de la session existe-t-il toujours, actif, avec le même rôle et le même mot de passe ? */
    private function revalidate()
    {
        $userId = (int) $this->get("userId");
        $role = $this->get("role");
        if (!$userId || !$role || $role == "guest") {
            return false;
        }
        $row = Model::factoryInstance("user")->findByPk($userId);
        return !empty($row) && $row['active'] == '1' && $row['role'] == $role
            && hash_equals((string) $row['password'], (string) $this->get("password"));
    }

    /** Connexion par le cookie « se souvenir de moi » (webmasters seulement) */
    private function loginFromRememberToken($token)
    {
        if (!is_string($token) || !preg_match('/^(\d+)\.[a-f0-9]{64}$/', $token, $m)) {
            return false;
        }
        $row = Model::factoryInstance("user")->findByPk((int) $m[1]);
        if (empty($row) || $row['active'] != '1' || $row['role'] != 'webmaster'
            || !PasswordHash::checkRememberToken($token, $row['password'], $row['userId'])) {
            return false;
        }
        $this->storeUser($row);
        return true;
    }

    /** Après un loginUser() refusé : secondes d'attente imposées par LoginThrottle (0 : simple erreur de saisie) */
    public $loginLockedSeconds = 0;

    /**
     * Connecte un compte actif du rôle demandé
     * @param string $mode « login » (identifiant) ou « email »
     * @return bool
     */
    public function loginUser($login, $password, $mode = "email", $role = "webmaster")
    {
        $this->loginLockedSeconds = 0;
        if (empty($login) || !is_scalar($login) || !is_scalar($password) || (string) $password === '') {
            return false;
        }
        // Trop d'échecs pour ce compte depuis cette adresse, ou pour cette adresse : aucun essai pendant l'attente
        $ip = Request::getInstance()->getIp();
        $this->loginLockedSeconds = LoginThrottle::lockedFor($role, $login, $ip);
        if ($this->loginLockedSeconds > 0) {
            return false;
        }
        $users = Model::factoryInstance("user");
        $c = new Criteria();
        $c->add($mode == "login" ? "login" : "email", $login);
        $c->add("role", $role);
        $c->add("active", "1");
        $row = $users->find($c);
        if (empty($row) || !PasswordHash::verify($password, $row['password'])) {
            LoginThrottle::fail($role, $login, $ip);
            $this->loginLockedSeconds = LoginThrottle::lockedFor($role, $login, $ip);
            return false;
        }
        LoginThrottle::clear($role, $login, $ip);

        // Ancien MD5 ou algorithme dépassé : nouveau hachage, sans rien demander
        if (PasswordHash::needsRehash($row['password'])) {
            $hash = PasswordHash::hash($password);
            $users->updateByPk(array("password" => $hash), $row['userId']);
            $row['password'] = $hash;
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $this->storeUser($row);
        return true;
    }

    /**
     * Connecte un compte actif du rôle demandé sans mot de passe : réservé à la connexion avec Google ou Facebook
     * (components/SocialLogin.php), une fois l'identité du compte confirmée par le fournisseur
     * @return bool
     */
    public function loginUserById($userId, $role = "webmaster")
    {
        $row = Model::factoryInstance("user")->findByPk((int) $userId);
        if (empty($row) || $row['active'] != '1' || $row['role'] != $role) {
            return false;
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $this->storeUser($row);
        return true;
    }

    /** Jeton du cookie « se souvenir de moi » du compte connecté */
    public function rememberToken()
    {
        return PasswordHash::rememberToken($this->get("userId"), $this->get("password"));
    }

    /** Toutes les colonnes du compte dans la session (identifiant : e-mail si pas d'identifiant) */
    private function storeUser($row)
    {
        foreach ($row as $key => $value) {
            $this->set($key, $value);
        }
        if (empty($row['login'])) {
            $this->set("login", $row['email']);
        }
    }

    public function del($key)
    {
        if ($this->started()) {
            unset($_SESSION[$key]);
        }
    }

    /** Écrit une valeur : c'est ce qui ouvre la session d'un visiteur qui n'en avait pas */
    public function set($key, $value)
    {
        if ($this->start()) {
            $_SESSION[$key] = $value;
        }
    }

    /** @return mixed valeur, ou false si absente ; sans session, le rôle est « guest » */
    public function get($key)
    {
        if ($this->started() && isset($_SESSION[$key])) {
            return $_SESSION[$key];
        }
        return $key === "role" ? "guest" : false;
    }

    /** Déconnexion : session vidée, cookie supprimé, session détruite */
    public function destroy()
    {
        $_SESSION = array();
        if (isset($_COOKIE[session_name()])) {
            $params = session_get_cookie_params();
            Response::getInstance()->setCookie(session_name(), '', time() - 42000, $params['path']);
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    /** @return array */
    public function toArray()
    {
        return $this->started() ? $_SESSION : array();
    }
}
