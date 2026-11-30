-- ============================================================
-- Migration 049 : page « Mentions légales » (Réglages > Mentions légales, /info/legalNotice)
-- Texte vide au départ : la page et le lien du pied de page n'apparaissent qu'une fois le texte rédigé par
-- l'administrateur (un modèle à compléter lui est proposé). Un texte déjà présent n'est jamais touché.
-- ============================================================
INSERT INTO `{PREFIX}custommessages` (`messageId`, `title`, `description`, `userText`, `userDefined`, `type`)
SELECT 'legalNotice', '', '', '', '0', 'custom' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}custommessages` WHERE `messageId` = 'legalNotice');
