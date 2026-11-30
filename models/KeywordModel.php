<?php
/**
 * Super Arfooo - mots-clés proposés aux fiches
 *
 * Réécrit en novembre 2026.
 */
class KeywordModel extends Model
{
    protected $primaryKey = "keywordId";

    /** Première lettre des mots-clés et nombre de mots par lettre */
    function getLetterIndex()
    {
        return $this->findAll((new Criteria())->addGroup("letter"), "UPPER(LEFT(keyword, 1)) as letter, COUNT(*) as keywordsCount");
    }

    /** Mots-clés qui commencent par cette lettre */
    function getKeywordsWithPrefix($keywordPrefix)
    {
        $c = new Criteria();
        $c->addRaw("LEFT(keyword, 1) = ?", array((string) $keywordPrefix));
        $c->addOrder("keyword");
        return $this->findAll($c, "keywordId, keyword, SUBSTRING(keyword, 1, 2) as prefix");
    }

    /** Tous les mots-clés par ordre alphabétique : numéro => mot */
    function generateSortedList()
    {
        return $this->getArray((new Criteria())->addOrder("keyword"), "keyword");
    }

    /** Un mot-clé ajouté, renommé ou supprimé change ce qu'affichent les pages : caches vidés (aucun compteur de catégorie ne bouge) */
    protected function afterWrite()
    {
        $this->site->updateStats(array());
    }
}

class KeywordRecord extends ModelRecord
{
}
