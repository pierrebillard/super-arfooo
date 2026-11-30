<?php
/**
 * Super Arfooo - administration : champs supplémentaires des catégories (texte, liste, lien, fichier...)
 * et leurs options
 *
 * Réécrit en novembre 2026.
 */

class Admin_ExtraFieldController extends AppController
{
    /** Réglages propres à chaque type de champ */
    /** Genres de champ acceptés (ceux de la colonne type) */
    const TYPES = array('text', 'textarea', 'select', 'radio', 'checkbox', 'range', 'url', 'file');

    private static $configFields = array(
        'url'  => array('nofollow' => '', 'anchor' => ''),
        'file' => array('extensions' => '', 'maxSize' => ''),
    );

    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Champs d'une catégorie pour le formulaire de fiche (chargé en arrière-plan) */
    function getByCategoryIdAction()
    {
        $this->set("extraFields", $this->extraField->getCategoryFieldsWithOptions($this->request->categoryId));
        $this->viewFile = "itemForm";
    }

    /**
     * Nouveau champ (rattaché à la catégorie du formulaire) ou champ modifié, avec ses options.
     * Une option dont le libellé est vidé est supprimée.
     */
    function saveFieldAction()
    {
        $fieldId = !empty($this->request->fieldId) ? (int) $this->request->fieldId : null;
        if ($fieldId) {
            $extraField = $this->extraField->findByPk($fieldId);
            // (l'ancien code continuait sur un champ disparu et s'arrêtait en erreur)
            if (empty($extraField)) {
                return $this->return404();
            }
        } else {
            $extraField = new ExtraFieldRecord();
        }
        // Un champ sans nom, ou d'un genre inconnu, n'est pas enregistré : le formulaire envoyé vide créait un
        // champ fantôme dans la catégorie, et un serveur MySQL en mode strict répondait par une erreur.
        $type = (string) $this->request->type;
        $returnUrl = isset($this->request->returnUrl) ? (string) $this->request->returnUrl : '';
        if (trim((string) $this->request->name) === '' || !in_array($type, self::TYPES, true)) {
            $this->redirect($this->sameSiteUrl($returnUrl) ? $returnUrl : $this->backTo(AppRouter::getRewrittedUrl("/admin/category/")));
        }
        $data = $this->request->getArray(array("name", "type", "required", "description", "suffix"));
        $data['required'] = !empty($data['required']) ? '1' : '0';
        $data['description'] = (string) $data['description'];
        $data['suffix'] = (string) $data['suffix'];
        $extraField->fromArray($data);

        if (!empty($this->request->config) && is_array($this->request->config) && isset(self::$configFields[$type])) {
            $config = array_intersect_key($this->request->config, self::$configFields[$type]);
            if ($config) {
                $extraField->config = serialize(array_map(function ($v) {
                    return is_scalar($v) ? (string) $v : '';
                }, $config));
            }
        }
        $extraField->save();

        if (!$fieldId) {
            $fieldId = $extraField->fieldId;
            $link = new ExtraFieldCategoryRecord();
            $link->categoryId = $this->request->categoryId;
            $link->fieldId = $fieldId;
            $link->save();
        }

        $this->saveOptions($fieldId, (array) $this->request->option);
        $this->redirect($this->sameSiteUrl($returnUrl) ? $returnUrl : $this->backTo(AppRouter::getRewrittedUrl("/admin/category/")));
    }

    /** Options d'une liste : valeur => libellé, numérotées dans l'ordre reçu */
    private function saveOptions($fieldId, array $options)
    {
        $position = 0;
        foreach ($options as $value => $label) {
            if (empty($value)) {
                continue;
            }
            $label = trim((string) $label);
            $c = new Criteria();
            $c->add("fieldId", $fieldId);
            $c->add("value", $value);
            $existing = $this->extraFieldOption->find($c);

            if ($existing) {
                if ($label !== '') {
                    $this->extraFieldOption->update(array("label" => $label, "position" => ++$position), $c);
                } else {
                    $this->extraFieldOption->del($c);
                }
            } elseif ($label !== '') {
                $option = new ExtraFieldOptionRecord();
                $option->fieldId = $fieldId;
                $option->value = $value;
                $option->label = $label;
                $option->position = ++$position;
                $option->save();
            }
        }
    }

    function editAction($fieldId)
    {
        $extraField = $this->extraField->findByPk($fieldId);
        if (empty($extraField)) {
            $this->return404();
        }
        $extraField->options = $this->extraField->getOptions($fieldId);
        // Réglages remis à plat pour le formulaire (config[nofollow]...) ; aucun objet recréé
        $config = @unserialize((string) $extraField->config, array('allowed_classes' => false));
        if (is_array($config)) {
            foreach ($config as $key => $value) {
                $extraField['config[' . $key . ']'] = $value;
            }
        }
        $this->set("extraField", $extraField);
        $this->set("extraFieldJson", JsonView::php2js($extraField));
        $returnUrl = (string) $this->request->getRefererUrl();
        $this->set('returnUrl', $this->sameSiteUrl($returnUrl) ? $returnUrl : '');
    }

    /** Suppression, puis retour à la catégorie du champ */
    function deleteAction($fieldId)
    {
        $extraField = $this->extraField->findByPk($fieldId);
        if (empty($extraField)) {
            $this->return404();
        }
        $first = (new Criteria())->add("fieldId", $extraField->fieldId)->setLimit(1);
        $categoryId = $this->extraFieldCategory->get("categoryId", $first);
        $extraField->del();
        $this->redirect(AppRouter::getRewrittedUrl($categoryId ? "/admin/category/edit/" . $categoryId : "/admin/category/"));
    }

    /** Ordre des champs après glisser-déposer (réponse JSON) */
    function savePositionsAction()
    {
        $this->viewClass = "JsonView";
        foreach ((array) $this->request->positions as $fieldId => $position) {
            $this->extraField->updateByPk(array("position" => (int) $position), $fieldId);
        }
        $this->set("status", "ok");
    }

    /** Adresse de l'annuaire (chemin, ou adresse complète commençant par siteRootUrl) ? */
    private function sameSiteUrl($url)
    {
        $root = rtrim((string) Config::get("siteRootUrl"), '/') . '/';
        return $url !== '' && (($url[0] === '/' && substr($url, 0, 2) !== '//') || stripos($url, $root) === 0);
    }
}
