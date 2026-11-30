<?php
/**
 * Super Arfooo - classe de base des objets du cœur : dernier message d'erreur
 *
 * Réécrit en novembre 2026. throwError() n'affiche plus le message dans la page (il pouvait contenir des
 * valeurs venues d'un visiteur) : il le garde pour getLastError().
 */
class CoreObject
{
    private $lastError;

    /**
     * Garde le message d'erreur et renvoie false
     * @return bool
     */
    protected function throwError($msg)
    {
        return $this->setLastError($msg);
    }

    /** @return string|null */
    public function getLastError()
    {
        return $this->lastError;
    }

    /** @return bool */
    protected function setLastError($msg)
    {
        $this->lastError = $msg;
        return false;
    }
}
