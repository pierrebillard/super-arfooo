-- ============================================================
-- Migration 048 : sites acceptés selon leur pays (Configurations > Pays couverts, components/CountryCheck.php)
-- restrictCountries : 1 = pays du site obligatoire dans le formulaire, seulement les pays cochés, et alertes pour le
-- modérateur (extension, indicatif, nom d'un autre pays). Coupé sur un annuaire déjà installé : son propriétaire choisit.
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'restrictCountries', '0' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'restrictCountries');
