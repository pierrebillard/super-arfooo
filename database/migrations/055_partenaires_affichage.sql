-- ============================================================
-- Migration 055 : emplacement des partenaires (Annuaire > Partenaires)
-- « page » : page dédiée /partenaires.html reliée au pied de page, comme avant ; « home » : bloc en bas de l'accueil ;
-- « both » : les deux. « page » par défaut : l'affichage d'un annuaire déjà installé ne change pas.
-- ============================================================
INSERT INTO `{PREFIX}settings` (`key`, `value`)
SELECT 'partnersDisplay', 'page' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `{PREFIX}settings` WHERE `key` = 'partnersDisplay');
