-- ============================================================
-- Migration 020 : nettoyage de ce que ni le site ni la base n'utilisent plus
-- - Allopass (service fermé) : table des codes, colonnes des critères, moyen de paiement
-- - Statistiques lues sur la recherche Google (PageRank, liens retour, pages indexées) :
--   Google bloque ces requêtes, l'opérateur link: ne répond plus depuis 2017
-- - Détecteur de copie par la recherche Google : service de Google fermé
-- - Interrupteurs de l'administration qui ne commandaient plus rien
-- Une sauvegarde est faite automatiquement avant par Système > Mise à jour de la base.
-- ============================================================
DROP TABLE IF EXISTS `{PREFIX}allopasscodes`;
DROP TABLE IF EXISTS `{PREFIX}cachegoogledetails`;

ALTER TABLE `{PREFIX}packages` DROP COLUMN `allopassId`, DROP COLUMN `allopassNumber`;
ALTER TABLE `{PREFIX}sites` DROP COLUMN `isDuplicateContent`;

DELETE FROM `{PREFIX}paymentprocessors` WHERE `processorId` = 'Allopass';

DELETE FROM `{PREFIX}settings` WHERE `key` IN (
    'showingPagerankEnabled', 'showingBacklinksCountEnabled', 'showingIndexedPagesCountEnabled',
    'wayForPagerankExtraction', 'pageRankCachingEnabled', 'pageRankCacheExpiration', 'additionalServerUrl',
    'duplicateContentCheckerEnabled', 'duplicateContentCheckerPhrasesToCheckCount',
    'duplicateContentCheckerWordsInPhraseCount', 'duplicateContentCheckerAllowableDuplicatedPhrasesCount',
    'automaticCommentValidation', 'captchaEnabledOnComments', 'informWebmastersForAdminRefuseDecision',
    'metaTagScannerEnabled'
);
