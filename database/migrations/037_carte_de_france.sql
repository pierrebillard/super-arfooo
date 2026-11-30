-- ============================================================
-- Migration 037 : carte de France cliquable sur la page d'accueil
-- Réglage franceMapOnHome (Réglages généraux). La carte ne s'affiche que si la page par localité est
-- active et que la France fait partie des pays de l'annuaire. Voir components/FranceMap.php.
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'franceMapOnHome', '1' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'franceMapOnHome');
