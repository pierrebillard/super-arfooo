<?php
/**
 * Super Arfooo - valeurs des champs supplémentaires de chaque fiche
 *
 * Réécrit en novembre 2026.
 */
class ExtraFieldValueModel extends Model
{
    /**
     * Supprime le fichier joint d'un champ « fichier » de la fiche (bouton Supprimer du formulaire),
     * avec sa valeur. Les autres types de champ ne sont pas touchés.
     */
    public function deleteFieldValue($itemId, $fieldId)
    {
        $value = $this->find((new Criteria())->add('itemId', $itemId)->add('fieldId', $fieldId));
        if (!$value) {
            return;
        }
        $field = $this->extraField->findByPk($fieldId);
        if (!$field || $field->type != 'file') {
            return;
        }
        $data = @unserialize((string) $value->text, array('allowed_classes' => false));
        if (!empty($data['fileSrc'])) {
            $path = CODE_ROOT_DIR . 'uploads/files/' . basename($data['fileSrc']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        $this->del($c);
    }
}

class ExtraFieldValueRecord extends ModelRecord
{
}
