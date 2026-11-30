-- ============================================================
-- Migration 053 : premiers pas dans l'administration (version 1.2.0)
-- adminFirstLoginPending : 1 = la prochaine connexion de l'administrateur arrive sur Réglages, une seule fois
--   (admin/controllers/MainController.php, loginAction), puis repasse à 0.
-- adminChecklist : état de la liste « Premiers pas » du tableau de bord, mots séparés par « | » :
--   « hidden » = liste masquée par l'administrateur ; « categories » = « Ranger les catégories » coché à la main
--   (les autres lignes se cochent seules, d'après les réglages).
-- Annuaire neuf (aucune fiche) : arrivée sur Réglages et liste affichée. Annuaire déjà en service : ni l'une ni
-- l'autre, son propriétaire n'a pas besoin qu'on lui montre le chemin. Une valeur déjà présente n'est jamais touchée.
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'adminFirstLoginPending', IF(EXISTS (SELECT 1 FROM `{PREFIX}sites`), '0', '1') FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'adminFirstLoginPending');

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'adminChecklist', IF(EXISTS (SELECT 1 FROM `{PREFIX}sites`), 'hidden', '') FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'adminChecklist');
