-- ============================================================
-- Migration 026 : catégories de départ et détection automatique de la catégorie
-- keywords    : mots qui servent à reconnaître la catégorie d'après le titre, la description et la page d'accueil d'un site
-- nafCodes    : codes NAF 2025 (sous-classe 43.22G, classe 43.22, groupe 43.2 ou division 43), séparés par des espaces
-- taxonomyKey : identifiant stable de la catégorie dans database/taxonomy/categories.json (vide pour une catégorie créée à la main)
-- ============================================================
ALTER TABLE `{PREFIX}categories`
  ADD COLUMN `keywords` TEXT NULL,
  ADD COLUMN `nafCodes` VARCHAR(255) NOT NULL DEFAULT '',
  ADD COLUMN `taxonomyKey` VARCHAR(100) NOT NULL DEFAULT '',
  ADD KEY `taxonomyKey` (`taxonomyKey`);

INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'categoryDetectionEnabled', '1' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'categoryDetectionEnabled');
