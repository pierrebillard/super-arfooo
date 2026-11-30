<?php
/**
 * Super Arfooo - modération : champs supplémentaires d'une catégorie (formulaire chargé en arrière-plan)
 *
 * Réécrit en novembre 2026.
 */

class Moderation_ExtraFieldController extends AppController
{
    /** Réservé aux modérateurs et à l'administrateur (l'ancien contrôleur n'avait aucun contrôle d'accès) */
    function init()
    {
        $this->requireRole(array("moderator", "administrator"), "/moderation/main/login");
    }

    function getByCategoryIdAction()
    {
        $this->set("extraFields", $this->extraField->getCategoryFieldsWithOptions($this->request->categoryId));
        $this->viewFile = "itemForm";
    }
}
