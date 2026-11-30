<?php
/**
 * Super Arfooo - codes de confirmation envoyés par e-mail (compte, fiche, lettre d'information)
 *
 * Réécrit en novembre 2026.
 * Code tiré au hasard par random_bytes (l'ancien md5(mt_rand()) était prévisible), même longueur de 32 caractères.
 */
class VerificationModel extends Model
{
    protected $primaryKey = "code";

    /**
     * Code de confirmation pour un élément et un type (le même s'il existe déjà).
     * $itemId null : empreinte de $data.
     * @return VerificationRecord
     */
    function addVerification($itemId, $type, $data = "")
    {
        $itemId = $itemId === null ? md5($data) : $itemId;
        $existing = $this->find((new Criteria())->add("itemId", $itemId)->add("type", $type));
        if (!empty($existing)) {
            return $existing;
        }

        do {
            $code = bin2hex(random_bytes(16));
        } while ($this->findByPk($code));

        $verification = new VerificationRecord();
        $verification->fromArray(array("itemId" => $itemId, "type" => $type, "code" => $code, "data" => $data));
        $verification->save();
        return $verification;
    }

    /** @return VerificationRecord|false */
    function findByCodeType($code, $type)
    {
        return $this->find((new Criteria())->add("code", $code)->add("type", $type));
    }
}

class VerificationRecord extends ModelRecord
{
}
