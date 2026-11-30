<?php
/**
 * Super Arfooo - mesure du code HTTP des fiches publiées qui n'en ont pas encore
 *
 * Le contrôle complet reste une tâche de l'administration (Sites en erreur HTTP, SiteHttpCodeBackgroundTask). Sans
 * lui, une fiche n'avait jamais de code et son score affichait une croix sur « Page accessible ». La tâche
 * planifiée (cron/autovalidate.php) mesure maintenant quelques fiches à chaque passage, puis recalcule leur note.
 */
class SiteHttpCodeQueue
{
    /** Mesure jusqu'à $limit fiches publiées sans code HTTP ; renvoie le nombre de fiches mesurées */
    public static function run($limit = 10)
    {
        $sites = Model::factoryInstance('site');
        $c = new Criteria();
        $c->add('status', 'validated');
        $c->add('httpCode IS NULL');
        $c->add('url', '', '<>');
        $c->addOrder('siteId');
        $c->setLimit((int) $limit);
        $rows = $sites->findAll($c, 'siteId, url');
        if (!$rows) {
            return 0;
        }
        $client = new HttpClient();
        $calculator = new QualityScoreCalculator();
        foreach ($rows as $row) {
            $code = (int) $client->checkResponseCodeOfSite($row['url']);
            $sites->updateByPk(array('httpCode' => $code), (int) $row['siteId']);
            $calculator->recalculateOne((int) $row['siteId']);
        }
        return count($rows);
    }
}
