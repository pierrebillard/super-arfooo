<?php
/**
 * Super Arfooo - mots-clés choisis pour chaque fiche
 *
 * Réécrit en novembre 2026.
 */
class KeywordsOfSiteModel extends Model
{
    protected $primaryKey = "keywordOfSiteId";

    /**
     * Remplace les mots-clés de la fiche. Plus de $maxKeywordCount (réglage par défaut si null) :
     * aucun n'est gardé.
     */
    function storeKeywords($siteId, $keywords, $maxKeywordCount = null)
    {
        $this->del((new Criteria())->add("siteId", $siteId));

        $keywords = array_unique((array) $keywords);
        if ($maxKeywordCount === null) {
            $maxKeywordCount = Config::get("maxKeywordsCountPerSite");
        }
        if (count($keywords) > $maxKeywordCount) {
            return;
        }
        $stored = 0;
        foreach ($keywords as $keywordId) {
            if (empty($keywordId)) {
                continue;
            }
            $record = new KeywordsOfSiteRecord();
            $record->keywordId = $keywordId;
            $record->siteId = $siteId;
            $record->save();
            $stored++;
        }
        $this->site->updateByPk(array("haveKeywords" => $stored ? "1" : "0"), $siteId);
    }
}

class KeywordsOfSiteRecord extends ModelRecord
{
}
