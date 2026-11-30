<?php
/**
 * Super Arfooo - champs supplémentaires des fiches (texte, liste, cases, plage, adresse, fichier),
 * propres à certaines catégories
 *
 * Réécrit en novembre 2026.
 * Fichier joint : l'ancien fichier du champ est cherché pour la fiche enregistrée seulement (l'ancien code
 * le cherchait dans tout l'annuaire et pouvait rattacher à la fiche le fichier d'un autre site).
 * Valeurs enregistrées relues sans création d'objets (unserialize avec allowed_classes à false).
 * Cases à cocher : option n gardée sous la forme du bit 2^(n-1) (1, 2, 4, 8...).
 */
class ExtraFieldModel extends Model
{
    protected $primaryKey = "fieldId";

    /** Champs d'une catégorie (et de ses catégories parentes), dans l'ordre réglé */
    function getCategoryFields($categoryId)
    {
        // Un champ rattaché à une catégorie vaut aussi pour toutes ses sous-catégories
        $inherited = (new Criteria())
            ->addInnerJoin("extrafieldcategories", "extrafieldcategories.fieldId", "extrafields.fieldId")
            ->addInnerJoin("categoryparents", "categoryparents.parentId", "extrafieldcategories.categoryId")
            ->add("categoryparents.childId", $categoryId)
            ->addOrder("position");
        return $this->findAll($inherited);
    }

    function getOptions($fieldId)
    {
        return $this->extraFieldOption->findAll((new Criteria())->add("fieldId", $fieldId)->addOrder("position"));
    }

    /** Champs d'une catégorie avec leur réglage (config) et leurs options : fieldId => champ */
    function getCategoryFieldsWithOptions($categoryId)
    {
        $fields = array();
        foreach ($this->getCategoryFields($categoryId) as $field) {
            $field['options'] = array();
            $config = $field['config'] ? @unserialize($field['config'], array('allowed_classes' => false)) : array();
            $field['config'] = is_array($config) ? $config : array();
            $fields[$field['fieldId']] = $field;
        }
        $c = new Criteria();
        $c->add("fieldId", array_keys($fields), "IN");
        foreach ($this->extraFieldOption->findAll($c) as $option) {
            $fields[$option['fieldId']]['options'][$option['value']] = $option;
        }
        return $fields;
    }

    /** Champs obligatoires remplis et fichiers joints conformes ; message d'erreur, ou rien */
    function validate($newItem)
    {
        foreach ($this->getCategoryFieldsWithOptions($newItem->categoryId) as $field) {
            $fieldId = $field['fieldId'];
            if ($field['required'] && (empty($newItem->extraField) || empty($newItem->extraField[$fieldId]))) {
                return "You don't fill required field " . $field['name'];
            }
            // Champ « lien » : adresse web en http ou https seulement (elle sort dans un href)
            if ($field['type'] == 'url' && !empty($newItem->extraField[$fieldId])) {
                $posted = $newItem->extraField[$fieldId];
                $link = is_array($posted) ? (isset($posted['url']) ? $posted['url'] : '') : $posted;
                $link = is_scalar($link) ? trim((string) $link) : 'x:';
                if ($link !== '' && $link !== 'http://' && $link !== 'https://' && !SiteModel::isWebUrl($link)) {
                    return _t('link_error_not_web');
                }
            }
            if ($field['type'] == 'file') {
                $file = new UploadedFile('extraField_' . $fieldId . '_file');
                $extensions = isset($field['config']['extensions']) ? $field['config']['extensions'] : '';
                $file->addFilter('extension', preg_split('/\s*,\s*/', (string) $extensions));
                $file->addFilter('maxSize', intval(isset($field['config']['maxSize']) ? $field['config']['maxSize'] : 0) * 1024);
                if ($file->wasUploaded()) {
                    try {
                        $file->validate();
                    } catch (Exception $e) {
                        return $e->getMessage();
                    }
                }
            }
        }
    }

    /** Enregistre les champs supplémentaires envoyés pour la fiche (remplace les valeurs précédentes) */
    function saveExtraFieldsValues($item, $newItem)
    {
        $itemId = $item->siteId;
        $fields = $this->getCategoryFieldsWithOptions($item->categoryId);

        // Fichiers déjà joints à CETTE fiche, par champ
        $c = new Criteria();
        $c->addInnerJoin('extrafields', 'extrafields.fieldId', 'extrafieldvalues.fieldId');
        $c->add('type', 'file');
        $c->add('extrafieldvalues.itemId', $itemId);
        $files = $this->extraFieldValue->getArray($c, 'text', 'extrafields.fieldId');

        $this->extraFieldValue->del((new Criteria())->add("itemId", $itemId));

        foreach ($fields as $fieldId => $field) {
            if (!isset($newItem->extraField[$fieldId])) {
                continue;
            }
            $posted = $newItem->extraField[$fieldId];
            $value = new ExtraFieldValueRecord();
            $value->itemId = $itemId;
            $value->fieldId = $fieldId;

            try {
                switch ($field['type']) {
                    case "text":
                    case "textarea":
                        $value->text = $posted;
                        break;
                    case "select":
                    case "radio":
                        if (!is_scalar($posted) || !isset($field['options'][$posted])) {
                            continue 2;
                        }
                        $value->value = $posted;
                        break;
                    case "range":
                        $value->value = $posted;
                        break;
                    case 'url':
                        $value->text = serialize($posted);
                        break;
                    case "checkbox":
                        $bits = 0;
                        foreach ((array) $posted as $option) {
                            if (!is_scalar($option) || !isset($field['options'][$option])) {
                                continue 3;
                            }
                            $bits += pow(2, (int) $option - 1);
                        }
                        $value->value = $bits;
                        break;
                    case 'file':
                        $data = !empty($files[$fieldId]) ? @unserialize($files[$fieldId], array('allowed_classes' => false)) : array();
                        $data = is_array($data) ? $data : array();
                        $data['title'] = is_array($posted) && isset($posted['title']) ? $posted['title'] : '';
                        $upload = new UploadedFile('extraField_' . $fieldId . '_file');
                        if ($upload->wasUploaded()) {
                            $upload->setSavePath(CODE_ROOT_DIR . 'uploads/files/');
                            $upload->save();
                            $data['fileSrc'] = $upload->getSavedFileName();
                        }
                        $value->text = serialize($data);
                        break;
                }
                $value->save();
            } catch (Exception $e) {
                // un champ refusé (fichier non conforme...) n'empêche pas d'enregistrer les autres
            }
        }

        $this->site->updateByPk(array("haveExtraFields" => !empty($newItem->extraField) ? "1" : "0"), $itemId);
    }

    /**
     * Champs remplis de la fiche pour l'affichage : fieldId => nom, type, valeur, libellé, suffixe, réglage
     */
    function getItemExtraFields($item)
    {
        $fields = $this->getCategoryFieldsWithOptions($item->categoryId);
        $c = new Criteria();
        $c->add("itemId", $item->siteId);
        $values = $this->extraFieldValue->getArray($c, "*", "fieldId", true);

        $out = array();
        foreach ($fields as $fieldId => $field) {
            if (empty($values[$fieldId])) {
                continue;
            }
            $stored = $values[$fieldId];
            switch ($field['type']) {
                case "select":
                case "radio":
                    $value = $stored['value'];
                    $label = isset($field['options'][$value]) ? $field['options'][$value]['label'] : '';
                    break;
                case "checkbox":
                    $value = array();
                    $label = array();
                    foreach ($field['options'] as $option) {
                        if ($stored['value'] & pow(2, $option['value'] - 1)) {
                            $value[] = $option['value'];
                            $label[] = $option['label'];
                        }
                    }
                    break;
                case "range":
                    $value = $label = $stored['value'];
                    break;
                case 'url':
                case 'file':
                    $value = @unserialize((string) $stored['text'], array('allowed_classes' => false));
                    $value = is_array($value) ? $value : array();
                    // Lien enregistré avant le contrôle : un protocole dangereux n'atteint pas le gabarit
                    if (isset($value['url']) && (!is_scalar($value['url']) || SiteModel::isUnsafeLink($value['url']))) {
                        $value['url'] = '';
                    }
                    $label = '';
                    break;
                default: // text, textarea
                    $value = $label = $stored['text'];
            }
            $out[$fieldId] = array(
                'name'   => $field['name'],
                'type'   => $field['type'],
                'value'  => $value,
                'label'  => $label,
                'suffix' => $field['suffix'],
                'config' => $field['config'],
            );
        }
        return $out;
    }

    /**
     * Critères de recherche sur les champs supplémentaires de la catégorie (valeurs du visiteur en
     * requête préparée)
     */
    function createExtraFieldsCriteria($categoryId, $extraFieldsValues)
    {
        $c = new Criteria();
        $p = Config::get("DB_PREFIX");
        foreach ($this->getCategoryFields($categoryId) as $field) {
            $fieldId = $field['fieldId'];
            $wanted = isset($extraFieldsValues[$fieldId]) ? $extraFieldsValues[$fieldId] : null;
            if (empty($wanted) || ($field['type'] == "range" && empty($wanted['from']) && empty($wanted['to']))) {
                continue;
            }

            $sub = new Criteria();
            switch ($field['type']) {
                case "text":
                case "textarea":
                    $sub->add("text", $wanted, "LIKE");
                    break;
                case "checkbox":
                    $bits = 0;
                    foreach ((array) $wanted as $option) {
                        $bits += pow(2, (int) $option - 1);
                    }
                    $bits = (int) $bits;
                    $sub->add("value & $bits = $bits");
                    break;
                case "select":
                case "radio":
                    $sub->add("value", $wanted);
                    break;
                case "range":
                    if (!empty($wanted['from'])) {
                        $sub->add("value", $wanted['from'], ">=");
                    }
                    if (!empty($wanted['to'])) {
                        $sub->add("value", $wanted['to'], "<=");
                    }
                    break;
            }
            $sql = "EXISTS (SELECT * FROM " . $p . "extrafieldvalues WHERE itemId = " . $p . "sites.siteId AND fieldId = ? AND "
                 . $sub->prepareQuery() . ")";
            $c->addRaw($sql, array_merge(array($fieldId), $sub->getParams()));
        }
        return $c;
    }
}

class ExtraFieldRecord extends ModelRecord
{
}
