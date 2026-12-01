-- ============================================================
-- Migration 060 : textes des pages Contact et Partenaires (version 1.4.0)
-- - contactPage : encadré affiché au-dessus du formulaire de contact (Réglages > Page Contact). Vide au départ :
--   la page reste comme avant tant que rien n'est écrit.
-- - partnerPage : texte affiché sous la liste des partenaires (Réglages > Page Partenaires), par exemple les
--   sites acceptés et la façon de proposer un échange. Vide au départ.
-- Aucune valeur déjà présente n'est touchée.
-- ============================================================
INSERT INTO `{PREFIX}custommessages` (`messageId`, `title`, `description`, `userText`, `userDefined`, `type`)
SELECT 'contactPage', '', '', '', '0', 'custom' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}custommessages` WHERE `messageId` = 'contactPage');
INSERT INTO `{PREFIX}custommessages` (`messageId`, `title`, `description`, `userText`, `userDefined`, `type`)
SELECT 'partnerPage', '', '', '', '0', 'custom' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}custommessages` WHERE `messageId` = 'partnerPage');
