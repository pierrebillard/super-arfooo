<?php
/**
 * Super Arfooo - administration : tâches de fond (lettre d'information, réponse des sites,
 * liens retour, miniatures), pilotées en arrière-plan (réponses JSON)
 *
 * Réécrit en novembre 2026.
 * start et nextStart sont appelées par la tâche elle-même (fork), sans session : elles exigent le jeton
 * tiré au hasard à la préparation de la tâche (sans lui, n'importe qui pouvait les appeler).
 */

class Admin_TaskController extends AppController
{
    private static $tasks = array("newsletter", "siteHttpCode", "siteBacklink", "siteThumb");

    private $backgroundTask;

    function init()
    {
        $this->requireRole("administrator", "/admin/main/login", array("start", "nextStart"));

        // (l'ancien code appelait la tâche même quand son nom était inconnu : erreur 500)
        $taskId = (string) $this->request->taskId;
        if (!in_array($taskId, self::$tasks, true)) {
            $this->return404();
        }
        $className = ucfirst($taskId) . "BackgroundTask";
        $this->backgroundTask = new $className();
        $this->viewClass = "JsonView";
    }

    function getStatusAction()
    {
        $this->set($this->backgroundTask->getStatus());
    }

    function pauseAction()
    {
        $this->set("result", $this->backgroundTask->pause());
    }

    function resumeAction()
    {
        $this->set("result", $this->backgroundTask->resume());
    }

    function stopAction()
    {
        $this->set("result", $this->backgroundTask->stop());
    }

    function startAction()
    {
        $this->requireTaskToken();
        $this->backgroundTask->start();
    }

    function nextStartAction()
    {
        $this->requireTaskToken();
        $this->backgroundTask->nextStart();
    }

    /** Prépare la tâche puis la lance dans une requête séparée ; « started » dit si l'annuaire a pu s'appeler */
    function initAction()
    {
        $this->backgroundTask->init();
        $this->set("started", $this->backgroundTask->fork($this->moduleLink("start")));
    }

    private function requireTaskToken()
    {
        if (!$this->backgroundTask->acceptsToken((string) $this->request->token)) {
            $this->return404();
        }
    }
}
