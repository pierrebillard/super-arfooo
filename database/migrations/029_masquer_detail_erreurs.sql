-- ============================================================
-- Migration 029 : le détail des erreurs n'est plus montré aux visiteurs
-- Arfooo installait l'annuaire avec l'affichage des erreurs activé : en cas de panne, n'importe quel visiteur
-- voyait les chemins des fichiers sur le serveur, les requêtes SQL et les valeurs transmises.
-- Le détail reste noté dans save/error.html. L'administrateur peut le réactiver le temps d'un dépannage
-- (Configurations > Cache & optimisation).
-- ============================================================
UPDATE `{PREFIX}settings` SET `value` = '0' WHERE `key` = 'errorHandlerDisplayErrorEnabled';
