# Super Arfooo

Super Arfooo est un script d'annuaire de sites en PHP, pour PHP 8.2 à 8.5. [Super Webmaster](https://super-webmaster.com/) l'a écrit à partir d'Arfooo, le script de Guillaume Hocine et Adrian Galewski (2007 à 2010).

Il est gratuit et open source. Vous pouvez l'installer, le modifier et le redistribuer, à condition de citer ses auteurs : c'est la licence Creative Commons BY 4.0, détaillée dans [LICENSE.md](LICENSE.md).

Version actuelle : **1.10.0**, du 23 décembre 2026. Avant une mise à jour, sauvegardez la base (Système > Sauvegarder la base, dans l'administration) et copiez les fichiers de l'annuaire.

## Ce que fait Super Arfooo

Un webmaster propose son site, un modérateur le lit, la fiche part en ligne. Le principe d'Arfooo n'a pas bougé. Ce qui a changé, c'est tout le reste.

Les webmasters ont un compte. Ils retrouvent leurs fiches et les modifient quand ils veulent ; chaque modification repasse par la modération avant d'être publiée. Une fiche qui ne convient pas n'est plus simplement refusée : le modérateur demande une correction, avec la raison et un lien pour modifier. Le refus définitif existe toujours, motivé, et il bloque le domaine.

Les fiches sont plus complètes qu'avant. Description longue, logo, capture d'écran du site, numéro SIRET vérifié sur l'annuaire officiel des entreprises, horaires d'ouverture, et jusqu'à trois liens vers des pages intérieures du site selon la longueur de la description. Chaque fiche reçoit un score de qualité calculé sur des critères affichés, son PageRank sur 10 calculé par Super Webmaster à partir des liens que reçoit le site, et des données structurées lisibles par les moteurs de recherche.

Les offres payantes (Privilège, VIP et Pro, aux prix que vous fixez) achètent la rapidité de traitement et la mise en avant. Pas le lien : une fiche gratuite validée a le même lien qu'une fiche payée. Le paiement passe par PayPal ou par carte avec Stripe, en mode test tant que vous ne le basculez pas. Avec Stripe, la TVA peut être confiée à Stripe : avec Managed Payments, il la calcule, la déclare et la reverse à votre place ; avec Stripe Tax, il la calcule et vous la déclarez. Pour chaque offre, les fiches peuvent être validées automatiquement dans un créneau horaire ; elles arrivent alors dans une file « à relire », pour qu'un humain les lise quand même.

Le webmaster colle l'adresse de son site : l'annuaire lit la page d'accueil et choisit la catégorie, avec deux ou trois autres propositions à portée de clic ; s'il donne son SIRET, le code d'activité de l'entreprise confirme ou corrige ce choix. Les listes de catégories restent sous ses yeux, pour vérifier ce choix ou repérer où ranger ses autres sites. Le formulaire ne montre d'abord que trois champs obligatoires, le reste est replié en rubriques, et la saisie est gardée dans le navigateur : une page rechargée ou un onglet fermé par erreur ne fait rien perdre. L'installation propose 2 215 catégories de départ sur trois niveaux (30 familles, 265 sous-catégories, 1 920 activités, dont une famille entière pour l'intelligence artificielle), chacune avec son nom anglais, ses mots de détection et ses codes NAF. Vous pouvez les garder, les renommer, en supprimer ou les importer plus tard dans un annuaire déjà en place.

Dix thèmes sont livrés et se choisissent dans l'administration : Classique ; Catalogue (fiches en cartes compactes avec leur vignette, catégories en tuiles, sombre par défaut) ; Marché (la recherche et les catégories dans l'en-tête, comme sur un site de petites annonces) ; Minuit (fond bleu nuit, jaune vif, menu latéral sur grand écran) ; Console (fond noir, police de code) ; Mystique (indigo et or, cadres ornés, pour l'ésotérisme) ; Orbite (spatial, lueur orange) ; Papier (fond ivoire, titres à empattements) ; Pixel (pixel art aux couleurs pastel) ; Rétro 2000 (fenêtres grises en relief des années 2000). La page Apparence propose ensuite six préréglages (Classique, Maître Fou, Ardoise, Atelier, Lagon, Nuit), à appliquer d'un clic puis à retoucher : couleur, police, arrondis, en-tête clair, sombre ou coloré, mode clair, sombre ou celui de l'appareil du visiteur, logo, icône du site, illustrations et bannière du haut de page. Le tout sans toucher au code. Pour aller plus loin, un thème enfant remplace un seul gabarit et hérite de tout le reste. Le français et l'anglais sont livrés, et un même annuaire peut servir plusieurs langues (voir « Plusieurs langues », plus bas).

Les fiches se parcourent aussi par localité : pays, régions, villes, avec une carte de France cliquable. Vous choisissez les pays que votre annuaire couvre dans Configurations > Pays couverts (la France seule, les pays francophones, les pays anglophones, ou les 40 pays livrés).

Vous pouvez vendre quatre emplacements publicitaires : l'accueil, le haut des catégories, la fiche des sites et le sponsor d'une catégorie précise. L'annonceur choisit sa durée sur la page Publicité, écrit son encart ou envoie sa bannière, puis paie par Stripe ou PayPal. Rien ne s'affiche avant votre relecture.

## Prérequis

- PHP 8.2, 8.3, 8.4 ou 8.5 (testé avec PHP 8.2.12 et 8.5.12)
- Extensions PHP : mysqli, mbstring, gd avec le format WebP, curl
- MySQL ou MariaDB (testé avec MariaDB 10.4, MariaDB 11.8 en mode strict et MySQL 8.4)
- Apache avec mod_rewrite et les fichiers `.htaccess` autorisés, ou nginx avec les règles données à la rubrique Sécurité
- Facultatif : Chrome ou Chromium sur le serveur, pour les captures d'écran des sites

L'assistant d'installation vérifie tout cela et bloque la suite s'il manque PHP 8.2 ou une extension indispensable.

## Installation

### En 5 minutes, avec un seul fichier

1. Chez votre hébergeur, créez une base de données vide. Notez son nom, l'utilisateur et le mot de passe : l'assistant vous les demandera.
2. Créez votre compte Super Webmaster, gratuit, et générez-y une clé de licence. Téléchargez `install-super-arfooo.php` depuis ce compte : c'est un seul petit fichier, et votre clé est déjà dedans.
3. Déposez-le à la racine de votre site, ou dans le dossier de l'annuaire. Le gestionnaire de fichiers de votre hébergeur suffit ; un logiciel FTP marche aussi.
4. Ouvrez `https://votre-site/install-super-arfooo.php`. Pour prouver que le site est le vôtre, il vous demande un code à 6 chiffres qu'il vient d'écrire dans le fichier `installer-code.php`, à côté de lui : ouvrez ce fichier avec le gestionnaire de fichiers et recopiez le code.
5. L'installateur vérifie votre hébergement, télécharge Super Arfooo, contrôle sa signature et met les fichiers en place. L'assistant habituel prend ensuite le relais, sans revérifier l'hébergement : langue et adresses, base de données, puis compte administrateur. `install-super-arfooo.php` et le fichier du code s'effacent d'eux-mêmes.

Ça bloque ? L'installateur dit pourquoi. Le cas le plus courant : l'hébergeur interdit au site de télécharger des fichiers. Prenez alors la méthode classique.

### Méthode classique

1. Téléchargez `super-arfooo-x.y.z.zip`, le zip complet de la [dernière version publiée](https://github.com/pierrebillard/super-arfooo/releases/latest). Envoyez ses fichiers chez votre hébergeur, à la racine du site ou dans un sous-dossier.
2. Créez une base de données vide, avec un utilisateur qui a tous les droits dessus.
3. Ouvrez `https://votre-site/install/` et suivez les étapes. L'assistant crée les tables et votre compte administrateur.

### Dans les deux cas

- Supprimez le dossier `install/` à la fin. L'administration vous le rappelle tant qu'il est là.
- Ajoutez la tâche planifiée décrite plus bas.
- La clé de licence est gratuite et n'expire pas : 8 par compte Super Webmaster, une par annuaire. Elle ouvre ce qui vient de Super Webmaster : l'installateur, les mises à jour en un clic, le PageRank des fiches, une place dans la liste des annuaires Super Arfooo de super-webmaster.com, avec un lien vers votre annuaire. L'installateur la porte déjà ; sinon elle se saisit dans l'assistant, ou plus tard dans Système > Clé de licence. Un annuaire sans clé s'installe et tourne quand même, sans ces services.

Avec une clé de licence, l'installation est annoncée à Super Webmaster : la clé, l'adresse de l'annuaire et sa version. Sans clé, rien n'est envoyé.

## Tâche planifiée

La validation automatique des fiches tourne toutes les 10 minutes. Avec cron :

```
*/10 * * * * php /chemin/vers/super-arfooo/cron/autovalidate.php
```

Sans cette ligne, l'annuaire marche quand même : ce sont alors les visites qui déclenchent la validation, au plus une fois toutes les 10 minutes. Un annuaire sans visiteur la nuit attendra donc le premier visiteur du matin.

La même tâche fait les captures d'écran des fiches qui n'ont pas encore leur vignette, six par passage au plus. Sans elle, une capture part quand un visiteur affiche la fiche, et son navigateur attend l'image pendant que le serveur la fabrique.

## Mettre à jour

Quand une version sort, la page Système > Vérifier les mises à jour propose un bouton « Mettre à jour maintenant » aux annuaires qui ont leur clé de licence. L'annuaire sauvegarde la base et les fichiers qu'il va remplacer, télécharge la nouvelle version, vérifie sa signature, remplace les fichiers et met la base à jour. Il ne touche jamais à `config/db.php`, `uploads/`, `save/` ni au `.htaccess`. Si la copie échoue, les fichiers d'origine sont remis en place. Il faut les extensions PHP zip et sodium, présentes sur la plupart des hébergements ; sinon la page le dit, et la méthode à la main reste :

1. Sauvegardez la base : Administration > Système > Sauvegarder.
2. Remplacez les fichiers par ceux de la nouvelle version, sans toucher à `config/db.php`, `uploads/` ni `save/`.
3. Ouvrez l'administration. Si la base doit évoluer, un bandeau le signale : le bouton Système > Mise à jour de la base applique les changements, après une sauvegarde automatique. En ligne de commande, c'est `php bin/migrate.php`.

Quand une nouvelle version sort, l'administration l'annonce. Pour le savoir, elle lit une fois par jour un petit fichier de version sur super-webmaster.com. Cette vérification se coupe dans Système.

## Venir d'Arfooo ou d'Arfooo Ultimate

Un annuaire qui tourne sous Arfooo 2.0.x ou sous Arfooo Ultimate se reprend sans rien ressaisir. Les fiches, les catégories, les comptes et les réglages restent dans la base : Super Arfooo adapte les tables autour, et n'efface rien. Le parcours a été rejoué sur les tables d'Arfooo 2.0.2 et d'Arfooo Ultimate 1.0, avec le préfixe `Arfooo_` que proposait leur installateur.

1. Sauvegardez la base de l'ancien annuaire (un export phpMyAdmin suffit) et renommez son dossier, par exemple en `annuaire-ancien`. Ne le supprimez pas : c'est votre retour en arrière.
2. Installez Super Arfooo dans un dossier vide, à la même adresse, par l'une des deux méthodes décrites plus haut.
3. À l'étape « Base de données », saisissez les accès de la base de l'ancien annuaire et le préfixe de ses tables. Tout est écrit dans l'ancien fichier `config/db.php`. L'assistant reconnaît l'annuaire, annonce ce qu'il y a trouvé et propose de le reprendre. À ce stade, il n'écrit que le nouveau `config/db.php`.
4. Copiez le dossier `uploads/` de l'ancien annuaire dans le nouveau : ce sont les vignettes et les photos des fiches.
5. Ouvrez l'administration avec votre identifiant et votre mot de passe habituels. L'écran « Mise à jour de la base » s'affiche tout seul. Il enregistre une sauvegarde, puis adapte les tables. Supprimez ensuite le dossier `install/`.

Entre l'étape 3 et l'étape 5, les visiteurs lisent « L'annuaire est en cours de mise à jour », avec un code 503 qui demande aux moteurs de recherche de repasser plus tard.

Les adresses des pages ne changent pas : une fiche reste à `/son-titre-s12.html`. Arfooo Ultimate terminait les siennes par une barre (`/son-titre-s12/`). Super Arfooo reconnaît un annuaire venu d'Ultimate et renvoie pour de bon chaque ancienne adresse vers la nouvelle : les liens reçus et les pages connues de Google continuent d'arriver. La description pour les moteurs saisie dans Ultimate devient le résumé de la fiche, et son titre pour les moteurs est repris tel quel : il reste modifiable dans le formulaire de la fiche, côté administration. Les mots de passe sont repris tels quels, puis rangés sous une forme plus sûre à la première connexion.

Ce qui ne suit pas : le thème et les plugins d'époque, et les modifications faites à la main dans le code. Une fois la base mise à jour, l'ancien script ne peut plus la lire. Pour un essai tranquille, travaillez sur une copie de la base, dans un sous-dossier : l'assistant propose alors d'enregistrer la nouvelle adresse de l'annuaire.

## Référencement

Le plan du site se construit tout seul à l'adresse `/sitemap.xml`, à partir de la base : pas de bouton à presser après une validation, une heure de décalage au plus. Il ne liste que les catégories qui contiennent au moins une fiche, avec la date de leur dernière fiche ; les catégories vides demandent aux moteurs de ne pas les indexer. Il en va de même pour les pages par localité (pays, régions, villes) quand cette navigation est ouverte. Les pays couverts se choisissent dans Configurations > Pays couverts. `robots.txt` est construit de la même façon et donne l'adresse du plan. Déclarez `/sitemap.xml` une fois dans la Search Console de Google et dans Bing Webmaster Tools : la page Annuaire > Plan du site et moteurs de l'administration résume tout cela.

IndexNow prévient Bing, Yandex, Seznam et Naver dès qu'une fiche est publiée ou modifiée. Il est coupé par défaut et s'active dans Configurations > IndexNow. Google ne l'utilise pas.

## Plusieurs langues

Depuis la version 1.7.0, un annuaire peut répondre dans plusieurs langues. Cochez-les dans Réglages généraux > Langues de l'annuaire et choisissez la langue par défaut. Celle-ci garde ses adresses sans préfixe ; les autres répondent sous leur code, `/en/` pour l'anglais. Les pages présentes dans chaque langue se signalent aux moteurs par des balises hreflang, le plan du site les liste toutes, et un sélecteur de langue apparaît dans l'en-tête. Avec une seule langue cochée, rien ne change.

Le français et l'anglais sont livrés complets. Pour une autre langue, ajoutez son code dans le menu Traductions de l'administration : elle démarre avec les textes anglais, et la même page sert à tout traduire, phrase par phrase, avec le pourcentage déjà fait. Interface, e-mails, catégories, pages, titre de l'annuaire. Un pack de langue, fichier JSON exporté depuis cette page, emporte ces traductions vers un autre annuaire ; à l'import, l'annuaire montre ce qui va changer avant d'écrire quoi que ce soit.

Une fiche vit dans la langue où elle a été inscrite. Les e-mails partent dans la langue de leur destinataire, et ceux de l'administrateur dans la langue par défaut.

## Ce que l'annuaire contacte à l'extérieur

La liste est courte, et vous gardez la main dessus :

- **super-webmaster.com** : le fichier de version, une fois par jour ; le nom de domaine des fiches validées, au plus une fois par mois et par fiche, pour afficher leur PageRank. Les deux se coupent dans l'administration. Un annuaire qui a sa clé de licence envoie aussi cette clé, son adresse et sa version : avec le fichier de version, puis à l'installation, à une mise à jour et à la reprise d'un ancien Arfooo. Rien sur ses visiteurs ni sur ses fiches. Retirer la clé (Système > Clé de licence) arrête ces envois, et les mises à jour en un clic avec.
- **recherche-entreprises.api.gouv.fr** : le numéro SIRET saisi par un webmaster, pour retrouver l'entreprise.
- **Les sites inscrits** : l'annuaire les visite pour vérifier qu'ils répondent, chercher le lien retour quand vous l'exigez, lire leur flux RSS et faire la capture d'écran.
- **api.indexnow.org**, seulement si vous activez IndexNow : l'adresse des fiches publiées ou modifiées.
- **PayPal et Stripe**, seulement quand vous activez le paiement.
- **Cloudflare Turnstile**, seulement si vous l'activez dans Configurations > Protection anti-spam : le navigateur du visiteur charge le contrôle de Cloudflare, et l'annuaire envoie à Cloudflare le jeton obtenu et l'adresse IP du visiteur.
- **OpenStreetMap**, seulement si vous activez le plan de la fiche (Configurations > Pages détails des sites). Le plan n'est chargé depuis openstreetmap.org que quand le visiteur clique sur « Afficher le plan ». Pour placer une fiche, l'annuaire envoie une fois son adresse au service de recherche Nominatim d'OpenStreetMap, au plus une demande par seconde.

## Sécurité

Les formulaires publics (inscription, proposition d'un site, contact, signalement, mot de passe oublié) n'ont plus de captcha à recopier. Un champ piège et un délai minimal arrêtent les robots simples, sans rien à régler. Pour les autres, la page Configurations > Protection anti-spam explique en quatre étapes comment brancher Cloudflare Turnstile en mode invisible : un compte gratuit suffit, et le nom de domaine reste où il est. Les adresses e-mail jetables (près de 10 000 domaines) sont refusées.

Les dossiers qui ne doivent jamais être servis au navigateur (`cache/`, `compiled/`, `config/`, `database/`, `bin/`, `cron/`, `save/`) sont fermés par des fichiers `.htaccess`, et aucun script ne peut s'exécuter dans `uploads/`. Le dossier `save/` contient les sauvegardes de la base, donc les comptes et leurs mots de passe (hachés, mais quand même) : vérifiez qu'il répond bien « accès refusé » sur votre serveur.

Sous nginx, les `.htaccess` sont ignorés. Il faut reproduire ces règles dans la configuration du serveur : refuser l'accès aux sept dossiers ci-dessus, interdire l'exécution de PHP dans `uploads/`, et envoyer vers `index.php` toute adresse qui ne correspond pas à un fichier existant. L'annuaire de démonstration tourne ainsi, sous nginx 1.28, PHP 8.5 et MariaDB 11.8.

## Développer en local

Sous Windows avec XAMPP, faites pointer `C:\xampp\htdocs\arfooo` vers le dossier du projet (un lien symbolique suffit), démarrez Apache et MySQL, puis ouvrez `http://localhost/arfooo/install/`. Après une modification d'un gabarit `.tpl` ou d'un fichier de langue, videz `compiled/` pour voir le résultat.

Le serveur intégré de PHP (`php -S`) ne convient pas : le script construit ses adresses à partir du dossier d'installation, et les feuilles de style ne se chargent pas.

## Crédits

- **Super Arfooo** : Super Webmaster, depuis 2026, licence Creative Commons BY 4.0.
- **Arfooo**, dont il est tiré : Guillaume Hocine et Adrian Galewski, 2007 à 2010, licence Creative Commons BY 2.0 France.
- Les composants tiers (HTML Purifier, Template Lite, jQuery, TinyMCE...) gardent leur propre licence : la liste est dans [LICENSE.md](LICENSE.md).

L'historique des changements est dans [CHANGELOG.md](CHANGELOG.md).

## In English

Super Arfooo is a PHP web directory script for PHP 8.2 to 8.5, written by [Super Webmaster](https://super-webmaster.com/) from Arfooo (2007 to 2010, by Guillaume Hocine and Adrian Galewski). It is free and open, under the Creative Commons BY 4.0 licence (see [LICENSE.md](LICENSE.md)). The interface ships in French and English.

Requirements: PHP 8.2 to 8.5 with mysqli, mbstring, gd (WebP) and curl; MySQL or MariaDB; Apache with mod_rewrite. Upload the files, create an empty database, open `/install/`, then delete the `install/` folder and add the cron line `*/10 * * * * php /path/to/super-arfooo/cron/autovalidate.php`. To update, back up the database, replace the files (keep `config/db.php`, `uploads/` and `save/`) and click System > Database update in the admin.

Several languages (since 1.7.0): tick them in General settings > Directory languages and pick the default one. The default language keeps unprefixed addresses; the others live under `/en/`, `/it/` and so on, with hreflang tags, sitemap alternates and a language switcher. The Translations menu of the admin lists every text of the site, the admin and the emails, plus categories and pages, with a search, a "to translate" filter and progress per part. Add any language by its code; it starts from the English texts. Language packs (JSON) carry translations from one directory to another, with a preview before anything is written. Emails go out in the recipient's language.

Coming from Arfooo 2.0.x or Arfooo Ultimate: back up the database, install Super Arfooo in an empty folder, and give the wizard the database and the table prefix of the old directory. It recognises the directory and offers to take it over. Copy the old `uploads/` folder, log in to the admin with your usual account and click the database update. Listings, categories, accounts and settings are kept, page addresses stay the same, and the old addresses of Arfooo Ultimate (ending with a slash) are redirected for good.
