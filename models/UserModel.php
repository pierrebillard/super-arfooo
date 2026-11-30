<?php
/**
 * Super Arfooo - comptes (administrateurs, modérateurs, webmasters)
 *
 * Réécrit en novembre 2026.
 */
class UserModel extends Model
{
    protected $primaryKey = "userId";

    /** Comptes d'un rôle, en enregistrements */
    function getUsersWithRole($role)
    {
        return $this->findAll((new Criteria())->add("role", $role), "*", true);
    }

    /** Nouvelle adresse e-mail du compte, reportée sur ses fiches */
    function changeUserEmail($userId, $email)
    {
        $this->updateByPk(array("email" => $email), $userId);
        $c = new Criteria();
        $c->add("webmasterId", $userId);
        $this->site->update(array("webmasterEmail" => $email), $c);
    }

    /** Toute écriture dans les comptes vide ce qui est gardé en cache à leur sujet */
    protected function afterWrite()
    {
        Cacher::getInstance()->clean("tag", array("user"));
    }
}

class UserRecord extends ModelRecord
{
}
