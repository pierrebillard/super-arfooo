-- ============================================================
-- Migration 030 : plan OpenStreetMap de la fiche (remplace Google Maps)
-- geocodedAt : date de la dernière recherche de l'adresse auprès de Nominatim (une recherche par fiche,
-- nouvel essai au plus tôt 30 jours après un échec). Voir components/SiteMap.php.
-- Le réglage googleMapEnabled est gardé (Configurations > Pages détails des sites) ; la clé d'API Google et le
-- niveau de zoom n'ont plus d'usage.
-- ============================================================
ALTER TABLE `{PREFIX}sites`
    ADD COLUMN `geocodedAt` DATETIME NULL DEFAULT NULL;

DELETE FROM `{PREFIX}settings` WHERE `key` IN ('googleMapApiKey', 'googleMapZoom');
