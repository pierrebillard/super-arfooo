<?php
/**
 * Super Arfooo - données envoyées par le visiteur : formulaire (POST), cookies, adresse IP, page d'origine
 *
 * Réécrit en novembre 2026. $request->champ ou $request->get('champ') lit un champ du formulaire.
 */
class Request extends DataAggregator
{
    private static $instance = null;

    /** @return Request */
    public static function getInstance()
    {
        return self::$instance ?? (self::$instance = new self());
    }

    public function __construct()
    {
        parent::__construct($_POST);
    }

    /**
     * Champ du formulaire, ou false s'il est absent
     * @return mixed
     */
    public function get($key)
    {
        return isset($this->data[$key]) ? $this->data[$key] : false;
    }

    /**
     * Plusieurs champs d'un coup : nom => valeur (false si absent)
     * @return array
     */
    public function getArray($fields)
    {
        $out = array();
        foreach ($fields as $key) {
            $out[$key] = $this->get($key);
        }
        return $out;
    }

    /** Le champ existe-t-il et n'est-il pas vide ? */
    public function hasValue($key)
    {
        return isset($this->data[$key]) && $this->data[$key] !== "";
    }

    /** @return string|false adresse de la page d'origine */
    public function getRefererUrl()
    {
        return isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : false;
    }

    /** @return string adresse IP du visiteur */
    public function getIp()
    {
        return isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    }

    /** @return string|false */
    public function getCookie($name)
    {
        return isset($_COOKIE[$name]) ? $_COOKIE[$name] : false;
    }

    /** Cookie posé avec les protections de Response::setCookie() */
    public function setCookie($name, $value, $expire = 0)
    {
        Response::getInstance()->setCookie($name, $value, $expire);
    }
}
