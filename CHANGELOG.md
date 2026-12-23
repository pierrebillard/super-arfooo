# Historique des versions

Les numéros suivent la règle habituelle : le dernier chiffre change pour une correction, celui du milieu pour un ajout, le premier quand une mise à jour demande une intervention de votre part.

## 1.10.0 (23 décembre 2026)

Un journal des erreurs de paiement, avec la cause et la réparation.

- Un paiement qui échoue avant la page de Stripe ou de PayPal ne laisse aucune trace chez eux : le client voyait une erreur, et vous ne le saviez pas. Réglages > Moyens de paiement liste maintenant ces erreurs sur 90 jours, avec leur cause (clé refusée, service en panne, bouton PayPal refusé, montant différent, notification de Stripe rejetée, remboursement impossible) et ce qu'il faut faire.
- La même erreur répétée dans la journée tient sur une ligne, avec son nombre. Aucune clé ni adresse e-mail n'est gardée dans le journal. Un client qui renonce, ou dont la banque refuse la carte, n'y figure pas.
- Un outil de suivi peut lire ce journal en JSON, avec une clé que vous créez sur la même page. La lecture est fermée tant qu'aucune clé n'existe.
- Mise à jour de la base : une étape (071) ajoute la table du journal et le réglage de la clé.

## 1.9.1 (23 décembre 2026)

Le bouton PayPal ouvre directement la page PayPal de Stripe.

- Depuis le 30 septembre 2026, Stripe n'accepte plus l'ancienne façon de demander un seul moyen de paiement. Le bouton PayPal ouvrait donc la page de Stripe avec tous les moyens de paiement, PayPal compris. Il ouvre maintenant une page réservée à PayPal.
- Aucune mise à jour de la base.

## 1.9.0 (23 décembre 2026)

Deux vrais boutons pour payer : carte bancaire et PayPal.

- L'écran de paiement montre maintenant la commande à côté des offres : le prix, ce que l'offre apporte, puis un bouton Carte bancaire et un bouton PayPal. Un clic sur l'un des deux ouvre la page de paiement ; il n'y a plus de moyen de paiement à cocher avant. L'accélération d'un site en attente et la commande d'une publicité ont les mêmes boutons.
- Nouveau réglage dans Réglages > Moyens de paiement > Stripe : « Bouton PayPal ». Le client paie avec PayPal, l'argent arrive sur votre compte Stripe. PayPal doit être activé dans votre compte Stripe. Le réglage est désactivé à l'installation, et sans effet avec Managed Payments.
- Si Stripe refuse PayPal, le client arrive sur la page de Stripe habituelle au lieu d'une erreur, et le refus est noté dans le journal du serveur.
- La page d'accélération affichait deux caractères parasites au-dessus de son titre : corrigé.
- Mise à jour de la base : une étape (070) ajoute le réglage.

## 1.8.5 (7 décembre 2026)

Sites en erreur HTTP : seulement les vrais.

- La page Sites en erreur HTTP listait des sites en parfait état qui refusent seulement le robot de l'annuaire : 403, 406, 429 ou 503 d'un pare-feu, ou un 202 sur une vraie page. Toute réponse autre que 200 est maintenant vérifiée par une vraie lecture de la page. Un site qui refuse le robot est relu par le service de lecture des pages (réglage de la 1.8.4) : s'il répond, il n'est plus compté en erreur, ni dans sa note de qualité, ni pour la validation automatique.
- Une page 202, 203 ou 206 avec un vrai contenu compte comme une page en ligne.
- Les codes déjà affichés datent du dernier contrôle : relancez-le dans Sites en erreur HTTP après la mise à jour. La page le rappelle.
- Aucune mise à jour de la base.

## 1.8.4 (7 décembre 2026)

Le badge reconnu même quand le site refuse le robot de l'annuaire.

- Certains hébergeurs refusent le robot de vérification de l'annuaire : le pare-feu de WordPress.com, Cloudflare ou une limite de débit. Le badge posé sur l'accueil n'était alors jamais trouvé, et la fiche perdait sa place prioritaire. Nouveau réglage dans Réglages > Général > Inscription des sites : « Service de lecture des pages ». Quand un site refuse le robot, l'annuaire demande la page à ce service, qui l'ouvre ailleurs et renvoie son code HTML. Le badge, le lien retour et la réponse du site sont alors vérifiés comme d'habitude. Vide par défaut : rien ne change.
- Sans service, ou si le service ne lit pas la page non plus, la fiche reste en attente avec la mention « Vérification bloquée par l'hébergeur du site » dans Sites en attente. Le bouton « J'ai vérifié le badge » donne alors à la fiche le même avantage qu'un badge trouvé par l'annuaire : elle passe devant les fiches gratuites et sa validation automatique arrive plus tôt. Vous la validez ensuite, ou la validation automatique s'en charge.
- Dans le formulaire d'inscription, le bouton « Vérifier » du badge le dit aussi au webmaster : son hébergeur bloque le robot, il peut laisser le badge en place et envoyer sa fiche.
- Le contrôle du lien retour des fiches publiées ne note plus un lien comme disparu quand le site refuse seulement le robot : le lien garde son dernier état connu.
- Un site qui refuse le robot n'est plus pris pour un site en panne quand le service de lecture le lit : sa validation automatique n'est plus bloquée pour un faux code 403.
- Mise à jour de la base : une étape (069) ajoute le réglage, vide, et une colonne pour la mention.

## 1.8.3 (4 décembre 2026)

Une image de partage par langue.

- L'image de partage de Réglages > Général se traduit maintenant comme le titre et la description de l'annuaire. Dans Traductions, partie Réglages, donnez l'adresse d'une autre image pour chaque langue : un lien vers la version anglaise, partagé sur Facebook ou LinkedIn, montre alors une image écrite en anglais. Une langue sans image traduite garde celle de la langue par défaut.
- Aucune mise à jour de la base.

## 1.8.2 (4 décembre 2026)

Un annuaire en deux langues qui ne mélange plus ses fiches, et une validation automatique sur deux mois.

- Nouveau réglage dans Réglages > Général : « Fiches montrées dans les listes ». Avec « Langue de la page seulement », la version française de l'annuaire ne montre que les fiches inscrites en français, et la version anglaise que les fiches en anglais. Cela vaut pour l'accueil, les catégories et leurs compteurs, les classements, les pages de lieux, la recherche, les mots-clés, les flux, le plan du site et llms.txt. Google juge la langue d'une page sur son texte visible : une liste moitié française, moitié anglaise, identique sous les deux adresses, ressemble à une page jamais traduite. Par défaut, rien ne change.
- Avec ce réglage, une catégorie n'annonce sa version dans une autre langue (hreflang) que si cette version a des fiches ou un vrai texte. Une version vide reste hors de Google.
- La validation automatique des fiches gratuites peut maintenant se régler jusqu'à 180 jours, comme le délai annoncé. Pour 50 à 60 jours, saisissez 1 200 et 1 440 h dans Offres et validation. Avant, la fourchette s'arrêtait à 30 jours et un nombre plus grand était remplacé par 24 à 30 h à l'enregistrement.
- Mise à jour de la base : une étape (068) ajoute le réglage, désactivé.

## 1.8.1 (4 décembre 2026)

Un délai gratuit plus long, et le nom de vos offres repris partout.

- Dans Offres et validation, le délai de validation des fiches gratuites peut aller jusqu'à 180 jours (4 320 h). Avant, il s'arrêtait à 30 jours. Un long délai gratuit pousse vers une offre payante plus rapide.
- Au-delà de 3 jours ronds, la page Offres écrit ce délai en jours : « Validation sous 60 jours » plutôt que « Validation sous 1440 h ».
- Vous avez renommé l'offre Privilège, en Express par exemple ? La page Offres reprend ce nom dans la présentation de l'offre VIP (« Tout Express, plus 30 jours à la une »). Sa description pour les moteurs ne cite plus le nom des offres.
- Quand la taxe est comprise dans le prix (Managed Payments, ou Stripe Tax taxe comprise), le montant perçu affiché dans Offres et validation porte la mention « avant TVA » : la TVA, qui dépend du pays de l'acheteur, en sort encore.

## 1.8.0 (4 décembre 2026)

La TVA des paiements par carte, prise en charge par Stripe.

- Nouveau réglage dans Moyens de paiement > Stripe : « TVA des paiements par carte », avec trois choix. Par défaut, rien ne change : la taxe n'est pas calculée.
- Managed Payments : Stripe devient le vendeur. Sa page de paiement affiche « Vendu via Link », et il calcule, collecte, déclare et reverse lui-même la taxe dans plus de 80 pays, dont toute l'Union européenne, le Royaume-Uni et les États-Unis. Vous n'avez plus de déclaration de TVA à faire pour ces ventes. Il faut d'abord l'activer dans votre compte Stripe (Paramètres > Managed Payments). Comptez 3,5 % par vente en plus des frais habituels de Stripe, qui traite aussi les demandes de remboursement de vos clients. Le client peut payer dans sa monnaie ; l'annuaire, lui, reçoit et contrôle toujours le montant dans sa propre devise.
- Stripe Tax : Stripe calcule la taxe du pays de l'acheteur et la note sur le paiement, mais vous la déclarez et la reversez vous-même. Il ne collecte que dans les pays où votre entreprise a ajouté une inscription fiscale dans son compte Stripe (l'OSS de l'Union européenne, par exemple). La page de paiement demande alors l'adresse de facturation, et un acheteur professionnel peut y saisir son numéro de TVA.
- Un second choix fixe le prix des offres : taxe comprise (par défaut) ou taxe en plus. Taxe comprise, l'acheteur paie le prix affiché et la taxe en est déduite. Taxe en plus, Stripe l'ajoute sur sa page de paiement : dites-le dans le texte de la page Offres.
- Les paiements sont classés comme services fournis par voie électronique. Au retour du paiement et dans le webhook, l'annuaire contrôle le montant hors taxe quand Stripe a ajouté la taxe au prix.
- Mise à jour de la base : une étape (067) ajoute ces réglages, désactivés.

## 1.7.1 (4 décembre 2026)

Un dixième thème, Catalogue.

- Nouveau thème Catalogue, à choisir dans la page Thèmes de l'administration. Les fiches s'y présentent en cartes compactes, chacune avec une vignette carrée tirée de la capture du site, les catégories en tuiles, et les chiffres (nombre de sites, caractères, dates) dans une police à chasse fixe. Il s'ouvre en mode sombre, garde le mode clair pour qui le choisit, et suit l'accent indigo, sauf si vous choisissez une autre couleur dans Apparence. Ses deux polices (DM Sans, Geist Mono) sont livrées avec lui, sous licence OFL : aucune n'est chargée depuis un autre site.
- Catalogue ne remplace aucun gabarit : il habille ceux du thème classique et suit donc chaque mise à jour sans retouche.
- Les e-mails d'un annuaire sous Catalogue prennent ses couleurs (bandeau sombre, boutons et liens indigo).

## 1.7.0 (4 décembre 2026)

Un annuaire en plusieurs langues.

- Nouveau : un même annuaire répond dans plusieurs langues. Dans Réglages généraux > Langues de l'annuaire, vous cochez les langues ouvertes aux visiteurs et vous choisissez la langue par défaut. Un annuaire qui garde une seule langue ne voit aucune différence, ni dans ses pages ni dans ses adresses.
- La langue par défaut garde ses adresses, sans préfixe. Les autres langues répondent sous leur code : /en/ pour l'anglais, /it/ pour l'italien. La langue d'une page vient de son adresse, jamais du navigateur du visiteur, et Google trouve chaque version à sa place. /en sans barre finale renvoie vers /en/ ; le préfixe d'une langue fermée donne une page introuvable.
- Les pages qui existent dans chaque langue (accueil, catégories, classements, nouveautés, localités, partenaires, contact, offres, inscription) annoncent leurs autres versions aux moteurs avec des balises hreflang, x-default désignant la langue par défaut. Le plan du site les reprend, robots.txt donne un plan par langue, et chaque langue a son llms.txt (/en/llms.txt). Une page fermée aux moteurs n'en porte jamais.
- Un sélecteur de langue s'affiche dans l'en-tête dès que deux langues sont ouvertes. Il mène à la même page dans l'autre langue quand elle y existe, sinon à son accueil.
- Nouveau menu Traductions dans l'administration. Il montre tous les textes du site public, de l'administration et de la modération, langue par langue, avec le texte de référence à côté, une recherche, un filtre « à traduire » et le pourcentage déjà traduit de chaque partie. Une phrase se corrige sur place, sans ouvrir un fichier. Les catégories, les pages et les e-mails, le titre et la description de l'annuaire et les présentations des partenaires se traduisent au même endroit.
- Ajouter une langue : choisissez son code (it, de, es...) sur la page Traductions. Elle part des textes anglais, que vous traduisez à votre rythme, et s'ouvre aux visiteurs le jour où vous la cochez dans les réglages.
- Packs de langue : un bouton exporte toutes les traductions d'une langue dans un fichier JSON, un autre l'importe dans un autre annuaire. Avant d'écrire quoi que ce soit, l'import affiche combien de textes sont nouveaux, identiques ou en conflit avec les vôtres, et vous décidez si vos propres traductions sont remplacées.
- Formulaire d'une catégorie : un bloc par langue ouverte, pour son nom, son adresse, son titre et ses descriptions. Un champ laissé vide reprend le texte de la langue par défaut.
- Guides, blog et articles invités : chaque page a sa langue et peut être déclarée traduction d'une autre. Les deux versions se citent alors pour les moteurs, et chaque langue a sa propre liste.
- Une fiche vit dans la langue où le webmaster l'a inscrite, à une seule adresse : demandée sous un autre préfixe, elle renvoie vers la bonne. Les catégories, les nouveautés et les classements montrent toutes les fiches, quelle que soit leur langue.
- Les e-mails partent dans la langue de leur destinataire, celle de la page où le webmaster a ouvert son compte ou inscrit sa fiche. Ceux de l'administrateur restent dans la langue par défaut. Quand vous ouvrez le français ou l'anglais, l'annuaire prépare les e-mails et les pages de départ dans cette langue, sans toucher à une page que vous avez déjà réécrite.
- Chaque page porte le code de sa langue (balise html, og:locale, flux RSS, données structurées) et écrit les nombres à sa façon : 12 345 en français, 12,345 en anglais. Dans une langue autre que celle par défaut, les dates s'écrivent en toutes lettres (« December 4, 2026 ») : « 04-12-2026 » se lit 12 avril aux États-Unis. La langue par défaut garde le format choisi dans la configuration. Les pages en anglais perdent l'espace française avant les deux-points (« Categories: 2215 » au lieu de « Categories : 2215 »), et la carte de France y écrit « no sites ».
- Correction : modifier une catégorie dans l'administration changeait son adresse sans prévenir. Le formulaire n'envoyait pas l'adresse libre, refaite d'après le nom à chaque enregistrement : corriger une faute dans le nom cassait les liens vers la catégorie. L'adresse libre s'affiche maintenant dans le formulaire et ne bouge plus tant que vous ne la changez pas vous-même. Même chose pour l'adresse traduite de chaque langue.
- Mise à jour de la base : deux étapes (065 et 066) ajoutent les tables des traductions et la langue des fiches, des comptes et des guides. Tout ce qui existe passe dans la langue de l'annuaire.

## 1.6.1 (4 décembre 2026)

Le fichier llms.txt présente tout l'annuaire.

- Le fichier /llms.txt, celui que lisent les assistants d'IA, liste maintenant vos guides, vos billets de blog et vos articles invités, chacun avec sa description. Jusqu'ici il s'arrêtait aux catégories, aux pages utiles et aux dernières fiches : une page publiée dans ces parties restait invisible pour eux.
- Les pages utiles du même fichier gagnent le classement par qualité et la page des partenaires, quand elles sont ouvertes et montrent au moins un site.

## 1.6.0 (3 décembre 2026)

Un blog et des articles invités.

- Nouveau : le blog de l'annuaire, sur /blog/. Vous y publiez vos nouvelles et vos conseils depuis Annuaire > Blog, avec le même éditeur que les guides. Chaque billet a son adresse, /blog/mon-billet/. La liste et ses billets apparaissent dans le menu, le pied de page et le plan du site dès le premier billet publié.
- Nouveau : les articles invités, sur /articles/. C'est la place des articles qu'on vous commande sur une plateforme de netlinking. Chaque article est signé « Article invité · en partenariat avec » le nom du partenaire. Ses liens restent suivis par les moteurs, comme le demandent ces plateformes. Le formulaire garde le site du partenaire, présenté à Google comme auteur, et une note interne jamais affichée : plateforme, numéro de commande, prix. La liste se trouve dans le pied de page et dans le plan du site.
- Guides, blog et articles : jusqu'à trois images envoyées avec le texte. Elles sont rangées sur l'annuaire, converties en WebP et ajoutées à la fin du texte, où vous les placez ensuite avec l'éditeur.
- Une seule adresse par page : /blog et /articles/mon-article, sans la barre finale, renvoient vers l'adresse avec la barre (redirection permanente).
- L'adresse proposée d'après le titre ne coupe plus un mot quand le titre dépasse 70 caractères.
- Votre annuaire a déjà une catégorie dont l'adresse est /blog/ ou /articles/ ? Elle reste en place tant que vous ne publiez rien dans la partie du même nom. Le premier billet ou le premier article publié prend cette adresse : renommez d'abord la catégorie.

## 1.5.1 (1er décembre 2026)

Mot de passe des comptes ouverts avec Google ou Facebook.

- Un webmaster qui a ouvert son compte avec Google ou Facebook voit « Choisir un mot de passe » dans « Mes sites ». On ne lui demande pas l'ancien, qu'il n'a jamais connu. Une fois le mot de passe choisi, il se connecte aussi avec son adresse e-mail, et la page redevient « Changer le mot de passe ».
- Un nouveau mot de passe compte 10 caractères au moins, comme avec « Mot de passe oublié ».
- « Mes sites » sans aucune fiche : un seul bouton « Inscrire un site », celui du cadre vide.

## 1.5.0 (1er décembre 2026)

Connexion avec un compte Google ou Facebook.

- Vos webmasters créent leur compte et se connectent en un clic, sans mot de passe à retenir : boutons « Continuer avec Google » et « Continuer avec Facebook » sur la page de connexion. L'annuaire reçoit leur nom et leur adresse e-mail, rien d'autre, et ne publie rien sur leur compte.
- Un webmaster qui a déjà un compte le relie à Google ou à Facebook depuis « Mes sites ». Avec Google, la même adresse e-mail suffit : l'adresse est confirmée par Google. Facebook ne garantit pas que l'adresse soit confirmée, donc elle ne suffit jamais à ouvrir un compte existant.
- Les comptes de l'équipe (administrateur, modérateur) ne se connectent jamais par ce moyen.
- Réglages > Connexion avec Google et Facebook : les adresses à recopier chez Google et chez Facebook, le pas-à-pas pour créer les deux applications, gratuites, et les champs de leurs identifiants. Chaque bouton n'apparaît qu'une fois son application réglée : rien ne change chez vous avant.
- Les conditions d'utilisation gagnent une section « Connexion avec Google ou Facebook » dès qu'un bouton est actif, et une nouvelle page, /info/dataDeletion, explique comment effacer son compte. Facebook la demande avant d'accepter l'application.

## 1.4.4 (1er décembre 2026)

- Accueil : le nombre de derniers sites validés se règle dans Réglages généraux, de 1 à 30. Il valait 6, sans moyen d'en changer. La mise à jour garde 6 : rien ne bouge chez vous tant que vous n'y touchez pas. Prenez un nombre qui remplit vos rangées, par exemple 10 pour deux rangées de 5 sur grand écran.
- Formulaire d'inscription : l'exemple du champ « nom de l'entreprise » citait une vraie société. Il devient « Ex : Mon Entreprise ».

## 1.4.3 (1er décembre 2026)

Le parcours d'inscription d'un site, revu écran par écran sur Annuaire 2 Voyance. Treize écrans en tout.

- Création de compte : le webmaster est connecté tout de suite et revient à la page qu'il voulait (formulaire gratuit, paiement d'une offre, revendication). Il devait retaper son e-mail et son mot de passe. Si la confirmation par e-mail est activée, rien ne change.
- Le bouton « Remplir depuis le site » lit enfin les pages dont le serveur annonce un autre jeu de caractères que la page elle-même. Le titre arrivait illisible et le formulaire restait vide, sans un mot d'explication. Il dit maintenant ce qu'il a repris, ou pourquoi il n'a rien pu lire.
- L'exemple de présentation courte du formulaire est le même pour tous les annuaires : « En une phrase : ce que propose votre site, et à qui. »
- Nouveau badge de l'annuaire, à poser sur l'accueil du site avant même la validation. Deux textes au choix : « Référencé sur » avec une coche, ou « Je soutiens » avec un cœur, chacun en version claire et sombre (/badge.svg et /badge-support.svg). Le formulaire d'inscription gratuite les propose, marqués Facultatif, avec le code à copier et un bouton « Vérifier mon accueil ».
- Quand l'accueil du site porte un lien vers l'annuaire, la fiche gratuite passe devant les autres fiches gratuites dans la file de validation, et son délai de validation automatique est divisé par deux. Sans badge, la fiche est acceptée comme avant.

## 1.4.2 (1er décembre 2026)

- Pied de page : les profils officiels de l'annuaire (Réglages généraux > Profils officiels) s'affichent en icônes sous sa présentation. Facebook, Instagram, X, LinkedIn, YouTube, TikTok, Pinterest et Threads sont reconnus, et toute autre adresse reçoit une icône de lien. Jusqu'ici, ces profils n'étaient cités que dans les données lues par Google, et vos visiteurs ne les voyaient pas.

## 1.4.1 (1er décembre 2026)

Suite de la 1.4.0, après un nouvel audit d'Annuaire 2 Voyance (93 sur 100).

- Fiche d'un site : le détail du score qualité, critère par critère, n'est plus montré qu'au webmaster de la fiche et à l'équipe de l'annuaire. Les visiteurs voient la note. Ce bloc d'environ 150 mots, identique d'une fiche à l'autre, faisait passer les fiches courtes pour des pages en double.
- Le bouton « Revendiquer cette fiche » mène un visiteur non connecté directement à la page de connexion, qui le ramène ensuite à la revendication. Il passait par une redirection.
- La capture d'un site, sur sa fiche, indique sa largeur et sa hauteur.
- Page des pays : les quatre premiers drapeaux se chargent tout de suite, les autres à la demande.

## 1.4.0 (1er décembre 2026)

Version tirée d'un deuxième audit de l'annuaire Annuaire 2 Voyance, passé de 82 à 89 sur 100 avec la 1.3.

- Réglages > Page Contact : un encadré au-dessus du formulaire, pour dire ce que vous proposez et sous quel délai vous répondez. Réglages > Page Partenaires : un texte sous la liste, pour dire quels sites vous acceptez et comment proposer un échange. Vides, les deux pages restent comme avant.
- Le bouton « Proposer un site » mène un visiteur non connecté directement à la page de connexion. Il passait par une redirection, relevée par Google sur toutes les pages.
- Images : le logo, les vignettes et les drapeaux indiquent leur largeur et leur hauteur, et la page ne saute plus pendant le chargement. La première vignette d'une liste se charge tout de suite, les suivantes à la demande.
- Pages par pays : le nom du pays est en français, avec la bonne préposition (« au Canada », « à Monaco », « aux États-Unis »). On lisait « Sites web en Belgium ». Un pays sans fiche sort de Google, comme une région vide ; la page des pays aussi, tant qu'aucune fiche n'a de lieu.
- Un titre de page très court, comme « Contact » ou le nom d'un site, reçoit le nom de l'annuaire à la suite, s'il tient.
- Intertitres : une page de catégorie annonce ses sous-catégories par un H2, au lieu de sauter du H1 au H3. Toutes les catégories : un intertitre par famille, au lieu d'une liste de 750 mots d'un seul tenant.
- Fiche non revendiquée : les trois liens profonds et les champs supplémentaires de type adresse passent en nofollow, comme le lien principal. Ils restaient suivis.
- Une fiche publiée que l'administration ou la modération modifie reçoit sa date de mise à jour. Le plan du site et les données structurées gardaient la date précédente.
- Plan du site : les conditions d'utilisation y entrent ; la page newsletter, un simple formulaire, sort de Google.
- Le numéro de version de PHP n'est plus envoyé dans les en-têtes de réponse.
- Descriptions réécrites pour les mentions légales, les partenaires, le classement et les offres. Les badges du score qualité, dans les listes, sont plus contrastés. Le lien vers les offres, sur l'accueil, n'est plus en nofollow.

## 1.3.3 (30 novembre 2026)

Correction de la 1.3.2, à installer tout de suite si vous l'avez.

- La mise à jour vers la 1.3.2 s'arrêtait en route. Sa mise à jour de base 058 lisait un fichier du dossier install/, que vous avez supprimé après l'installation, comme il se doit. Les fichiers passaient en 1.3.2, mais la base restait avec deux mises à jour en attente : l'administration renvoyait vers « Mise à jour de la base », qui échouait à son tour. La 058 porte maintenant ses propres textes et la 1.3.3 termine le travail.
- Votre annuaire est resté bloqué en 1.3.2 ? Ouvrez Système > Vérifier les mises à jour et installez la 1.3.3. Vos fiches, vos réglages et vos textes n'ont pas été touchés.
- Le contrôle fait avant chaque version refuse désormais une mise à jour de base qui lit le dossier install/.

## 1.3.2 (30 novembre 2026)

Version tirée d'une revue des 62 pages de l'administration, une par une.

- Sites en attente : chaque fiche devient une carte. Titre, adresse, date, offre et délai (en rouge s'il est dépassé), vignette, catégorie et description, puis les boutons Valider, Demander une correction et Refus définitif sur la carte même. Une correction ou un refus sans raison ne part pas : le volet de la raison s'ouvre. La barre « Pour les fiches cochées » reste en haut de l'écran pendant que vous descendez la liste. La modération a la même page.
- Modifier la fiche, dans l'administration et la modération : le formulaire occupe toute la largeur. Il n'en prenait que la moitié.
- Les champs longs, comme l'objet et le texte d'un e-mail, prennent la largeur de leur colonne. L'éditeur de texte aussi : bloqué à 360 pixels, il débordait sur un téléphone dans le formulaire d'inscription.
- Modèles d'e-mails : les noms hérités d'Arfooo, en anglais (« When you validate a site »...), prennent ceux d'un annuaire neuf, dans la langue de l'annuaire. La mise à jour 058 laisse tel quel un nom que vous avez changé.
- Publicité : la maquette des emplacements est refaite. Chaque emplacement est un cadre en pointillés avec sa liste, « Aucune publicité » remplace « ad off » et chaque page porte son nom en français.
- Pays couverts : les deux options passent l'une sous l'autre, l'aide en dessous. Elles étaient tassées en colonnes de trois mots.
- Le pied de page de l'administration et de la modération reprend celui des pages publiques.
- Plan du site : les pages À propos, contact, mentions légales et partenaires y entrent. Une mise à jour le refait tout de suite, sans attendre l'heure de cache.
- Trois textes restaient en anglais ou affichaient leur clé : lever le bannissement d'un tag, le mot de passe d'un administrateur, le compteur de caractères de la description.
- Correction : après une mise à jour, l'administration et la modération gardaient leurs anciennes traductions tant qu'une page n'avait pas changé. Elles sont remises à neuf à chaque mise à jour ; la 059 fait ce ménage une fois pour les annuaires déjà installés.

## 1.3.1 (30 novembre 2026)

Version tirée de l'audit SEO et IA d'un annuaire en service.

- Fichier llms.txt fabriqué par l'annuaire, à l'adresse /llms.txt : son nom, sa description, chaque famille avec ses rubriques et leur description, les pages utiles et les 50 dernières fiches. Les assistants d'IA qui le lisent comprennent en une fois ce que contient l'annuaire.
- Données structurées. L'accueil présente le site sous le nom court de l'annuaire (le titre long reste en nom secondaire) et son éditeur, avec son logo et ses profils officiels. Une catégorie devient une page de liste, avec son fil d'Ariane et les fiches qu'elle montre. Les offres, le contact, les mentions légales, les classements et les pages par pays, qui n'avaient rien, reçoivent une description de base.
- Page À propos : Réglages > À propos. Qui édite l'annuaire, comment les fiches sont relues, ce que vous refusez. La page et son lien en pied de page apparaissent dès que le texte est enregistré.
- Catégories vides : celle qui porte un vrai texte, 150 mots ou plus, reste dans Google, dans le plan du site et dans le llms.txt. Le seuil se règle dans Réglages ; 0 rend l'ancien comportement.
- Rubriques voisines : en bas d'une sous-catégorie, des liens vers les autres rubriques de la même famille.
- Image de partage : une adresse d'image au format 1200 × 630, dans Réglages, remplace le logo quand une page est partagée sur un réseau social.
- Profils officiels de l'annuaire (page Facebook, compte X, fiche Google...), un par ligne dans Réglages : ils sont cités dans les données structurées de l'accueil.
- Correction de la 1.3.0 : sur les pages Nouveautés et Top qualité, le lien d'une fiche non revendiquée est en nofollow, comme dans les catégories.
- Le classement filtré par note (top-rank-1.html à top-rank-10.html) sort de Google et renvoie vers top-rank.html, dont il répétait presque toute la liste.
- Le lien Par localité mène à /geo/, l'adresse de référence ; le lien Gestion d'un visiteur non connecté mène directement à la connexion, sans passer par une redirection.
- Le .htaccess d'une nouvelle installation impose le HTTPS aux navigateurs (en-tête HSTS). Celui d'un annuaire déjà installé n'est jamais modifié par une mise à jour.

## 1.3.0 (30 novembre 2026)

- Fiches non revendiquées. Quand vous inscrivez vous-même un site, sans webmaster, choisissez « Fiche ajoutée par l'annuaire » dans la modification de la fiche. Son lien vers le site passe en nofollow, et la fiche affiche « C'est votre site ? Revendiquez cette fiche ». La mise à jour 056 ajoute ce réglage ; vos fiches actuelles ne changent pas.
- Revendiquer une fiche. Le propriétaire du site se connecte ou crée son compte webmaster, puis prouve que le site est à lui : une balise dans sa page d'accueil, un fichier à la racine du site, ou un lien reçu à une adresse de son domaine, valable 48 heures. La fiche passe sur son compte, son lien devient suivi, et vous recevez un e-mail.
- Adresses e-mail cachées aux robots. Sur les pages publiques, chaque adresse devient un bouton « Cliquer pour voir l'e-mail ». Les robots qui ramassent les adresses pour le spam ne la trouvent plus ; le visiteur la voit d'un clic.
- Panneau de chiffres en verre dépoli (sites publiés, en attente, catégories, lien vers la gestion), pour les thèmes qui le placent dans leur bandeau.
- Badge des liens retour : il reprend l'icône de votre annuaire, réglée dans Apparence. La fleur de Super Arfooo ne sert plus qu'à défaut.
- Page Par localité : le continent de votre pays principal passe en premier. Un annuaire français montrait l'Afrique avant l'Europe, par ordre alphabétique. La France vient en tête de l'Europe, et tous les drapeaux ont le même cadre : les cartes des pays restent alignées.
- Pied de page public au modèle de l'installateur : Super Arfooo, son auteur, la licence et le forum des annuairistes. Les auteurs d'Arfooo restent cités, comme la licence le demande, dans le modèle des mentions légales et dans LICENSE.md.
- Note de qualité : le bandeau qui l'explique est lisible sur tous les thèmes.

## 1.2.1 (30 novembre 2026)

- Partenaires sur l'accueil : en haut de la page Annuaire > Partenaires, choisissez où ils s'affichent. Sur la page dédiée comme avant, en bas de la page d'accueil, ou les deux. Sur l'accueil, le bloc « Nos partenaires » reste compact : les bannières alignées, et le texte du lien pour un partenaire sans bannière. Un thème peut remplacer ce bloc (partner/homeBlock.tpl) pour l'habiller à sa façon. Sans réglage, rien ne change : la mise à jour 055 garde la page dédiée.
- Réglages > Offres : chaque champ reste sur la même ligne que son unité (€, h, jours), le créneau « entre ... et ... h » aussi, et les frais de chaque moyen de paiement passent sous le montant perçu. Le tableau ne déborde plus de la page.

## 1.2.0 (30 novembre 2026)

Version tirée du test complet d'une installation, fait comme un annuairiste débutant, et du contrôle d'un annuaire en service.

### Installation

- Le fichier à envoyer sur l'hébergement s'appelle maintenant install-super-arfooo.php. L'ancien nom, installer.php, marche toujours.
- Un seul parcours en six étapes, avec une barre qui montre où vous en êtes : vérification, réglages, base de données, création, administrateur, terminé. L'hébergement n'est plus vérifié deux fois.
- L'installation reste en clair, aux couleurs du logo. En haut, un lien vers le forum des annuairistes ; en bas, la licence Creative Commons BY 4.0, le forum et GitHub.
- Un bloc « Où créer la base chez votre hébergeur ? » donne la marche à suivre chez OVHcloud, IONOS, o2switch, Hostinger et PlanetHoster. Chez OVHcloud, le nom de la base est aussi le nom d'utilisateur.
- Catégories de départ : toutes (2 215), seulement certaines familles (une case par famille, avec son nombre de catégories), ou aucune. Un annuaire thématique n'a plus à supprimer des centaines de catégories hors sujet.
- Les adresses lisibles sont présentées comme le bon choix pour le référencement, avec un exemple ; les adresses classiques comme un repli.
- La case « Prévenir Super Webmaster de cette installation » disparaît : sans clé de licence, l'annuaire n'envoie plus rien.

### Administration

- Tableau de bord : une liste « Premiers pas » avec sa jauge (nom et apparence, mentions légales, description de l'annuaire, e-mails, catégories, clés anti-robot), dont les cases se cochent seules quand c'est fait. Une carte rappelle d'ajouter les clés anti-robot tant qu'elles manquent.
- Première connexion après l'installation : vous arrivez sur Réglages, avec un mot d'accueil. Après un enregistrement, « Réglages enregistrés » s'affiche et vous restez sur l'onglet en cours.
- Connexion de l'administration : formulaire centré, champs sur toute la largeur, pied de page avec le forum et GitHub. « Se déconnecter » ne se coupe plus sur deux lignes. L'en-tête mène au forum d'entraide.
- Thèmes : une carte par thème, avec une vignette, son nom, sa description et un bouton « Utiliser ce thème ». Le thème en service passe en premier, avec un lien vers Apparence.
- Système : un bouton « Vérifier maintenant » relit tout de suite la dernière version publiée, sans attendre le lendemain.
- Offres : une colonne « Rencontre, tchat, voyance » règle, offre par offre, si ces sites sont acceptés. Un annuaire de voyance peut donc les accepter dans l'offre gratuite. Quand toutes les offres les acceptent, la ligne disparaît des cartes de la page publique.
- Partenaires : le texte du lien, l'adresse et la présentation deviennent facultatifs. Une bannière seule s'affiche seule, sans lien si vous ne donnez pas d'adresse.
- Messages de contact : quand l'e-mail d'un visiteur n'a pas pu partir, son message est gardé. Le tableau de bord le signale, et la page Annuaire > Contact > Messages non envoyés les affiche.

### Site public

- Les paiements Stripe et PayPal, et le badge des fiches, portent le nom de votre annuaire (réglé dans Apparence) au lieu de « superarfooo ».
- Le pied de page reprend la description de votre annuaire au lieu de « Annuaire de sites web généraliste ».
- Pages Nouveautés et classements vides : un message et le bouton d'inscription, hors de Google et du plan du site tant qu'elles sont vides. Le texte de la page Top qualité décrit le vrai calcul de la note.
- E-mails qui ne partent pas : la lettre d'information, l'inscription d'un webmaster et la page Contact le disent au visiteur au lieu d'annoncer un envoi qui n'a pas eu lieu.
- La durée de création de la page ne s'affiche plus qu'à l'administrateur connecté. Le copyright va de l'année d'ouverture de l'annuaire à l'année en cours.
- Partage sur les réseaux : nom de l'annuaire et logo d'Apparence. La couleur de la barre du navigateur suit le mode clair ou sombre.
- Une ville ou une région appelée avec un mauvais nom renvoie vers la bonne adresse (301). La page « Mot de passe oublié » ouverte seule s'affiche en page complète.

## 1.1.2 (30 novembre 2026)

- Partenaires et guides : un bouton envoie l'image depuis votre ordinateur, sans l'héberger ailleurs. JPG, PNG, GIF ou WebP, 5 Mo au plus. La bannière d'un partenaire est gardée telle quelle (un bouton GIF animé reste animé) ; l'image d'un guide passe en WebP, plus léger. Le champ d'adresse reste là pour une image hébergée ailleurs, et l'image actuelle s'affiche en aperçu.
- Pages des catégories : avec la 1.1.1, quand une catégorie avait un texte, les cartes des sous-catégories se rangeaient dans une colonne étroite à côté du texte au lieu de passer dessous. Elles reprennent toute la largeur.

## 1.1.1 (30 novembre 2026)

- Mise à jour en un clic : quand une nouvelle version est publiée, une pastille rouge apparaît sur « Système » dans le menu de l'administration, et l'annonce du tableau de bord a son bouton « Mettre à jour maintenant ». Pendant la mise à jour, une barre en mouvement montre que le travail continue. Comptez une à deux minutes, sans fermer la page.
- Thèmes : la page Thèmes affiche le nom et la description de chaque thème, et « Désactivé » au lieu de « Hors service ». L'aperçu d'un thème montre enfin ses propres cartes de catégories : il reprenait celles gardées en cache pour le thème actif.
- Catégories : le texte d'une catégorie s'affiche maintenant sous son titre, avant les sous-catégories. Ce que vous écrivez après une ligne [suite] s'affiche sous la liste des sites, en première page. Vous pouvez donc donner à chaque catégorie un chapeau court et un texte plus long en bas de page.
- Mystique en mode clair : le bandeau d'accueil et la recherche restent sombres, et leurs textes sont de nouveau lisibles. Pixel : le mot « caractères » de l'échelle des liens ne déborde plus de sa colonne.
- Fichiers lisibles en ligne : les gabarits (.tpl) ne s'ouvrent plus depuis un navigateur. README.md, CHANGELOG.md et .gitignore ne sont plus dans le paquet, et la mise à jour les retire des annuaires déjà installés. Ils ne contenaient aucun secret, mais ils n'avaient rien à faire en ligne.
- Page Système : la phrase « Vérifiez que votre version de Super Arfooo est à jour » disparaît, la page le dit déjà.

## 1.1.0 (30 novembre 2026)

- Six nouveaux thèmes, à choisir dans Thèmes : Papier (ivoire et titres à empattements), Console (noir, police de code, touches orange), Orbite (nuit étoilée et lueur de planète), Mystique (indigo, or et décor peint, pour l'ésotérisme et le fantastique), Pixel (pixel art pastel) et Rétro 2000 (fenêtres grises d'un bureau des années 2000). Chacun existe en clair et en sombre, avec ses polices servies par l'annuaire (licences libres jointes) et des contrastes vérifiés.
- Une seule adresse pour l'annuaire : la version avec ou sans « www », et la version en http quand l'annuaire est en https, renvoient pour de bon (301) vers l'adresse choisie à l'installation. Google ne voit plus plusieurs copies du site, et la force des liens reçus ne se partage plus.
- Fin de l'installation : chez certains hébergeurs (OVH), le bouton « Supprimer le dossier install/ » laissait un dossier vide, et l'administration affichait quand même l'alerte. Le dossier vide est maintenant effacé à la première visite de l'administration, sans alerte.
- Mentions légales : nouvelle page Réglages > Mentions légales, avec un modèle à compléter (éditeur, directeur de la publication, hébergeur, logiciel, contenus et liens, données personnelles) où l'adresse de l'annuaire est déjà remplie. Tant que le texte est vide, la page publique n'existe pas et le pied de page n'a pas de lien. Une fois le texte enregistré, la page /info/legalNotice s'affiche avec ses intertitres et le lien « Mentions légales » apparaît dans le pied de page. Un rappel reste affiché dans l'administration tant que le texte garde des passages entre crochets. La mise à jour 049 prépare la page sur un annuaire déjà installé.
- Partenaires : nouvel écran Annuaire > Partenaires pour ranger les liens retour demandés par les annuaires où vous inscrivez le vôtre, et vos sites amis. Pour chacun : texte du lien, adresse, présentation courte, bannière facultative (bouton 88x31, bannière 468x60), lien suivi ou nofollow, ordre d'affichage. Un clic masque ou réaffiche un partenaire sans le perdre. Ils s'affichent sur la page /partenaires.html, reliée au pied de page dès qu'un partenaire est visible ; sans partenaire, ni page ni lien. Une adresse collée sans « https:// » est complétée. La mise à jour 050 crée la table.
- Guides : nouvel écran Annuaire > Guides pour publier des articles sur votre annuaire (choisir un artisan, préparer un déménagement, comparer des offres). Chaque guide a un titre, une adresse proposée d'après le titre et modifiable, un chapô, une description pour les moteurs, une image et un auteur facultatifs, et un texte mis en forme avec l'éditeur : intertitres, listes, citations, tableaux, liens et images. Un guide naît en brouillon ; un clic le publie ou le repasse en brouillon, et la suppression demande confirmation. Publié, il s'affiche sur /guides/nom-du-guide.html (titre, date, fil d'Ariane, données structurées Article pour Google, liens vers les autres guides) et dans la liste /guides.html, reliée au pied de page, et il entre dans le plan du site. Sans guide publié, ni page ni lien. Les tableaux défilent de côté sur un téléphone. Scripts, vidéos intégrées, formulaires et attributs d'événement sont retirés du texte à l'enregistrement ; un envoi refusé (formulaire expiré, adresse déjà prise) réaffiche le texte tapé au lieu de le perdre. L'éditeur de l'administration a maintenant sa fenêtre Tableau en français. La mise à jour 052 crée la table.
- Fiche d'un site : les lettres accentuées de la présentation courte, des liens vers les pages intérieures et du dirigeant ne s'affichent plus abîmées (« Ã‰ducateurs »), et une apostrophe ne s'affiche plus en code (« d&#039;hôtes »). Le filtre escape des gabarits supposait un texte en ISO-8859-1.
- « Signaler un problème » : le choix « Autre problème » était toujours refusé avec une erreur de sécurité. Corrigé.
- Score de qualité : nouvelle case « Pas d'adresse ouverte au public » dans le formulaire de la fiche (coordonnées), dans l'administration et la modération. Cochée, la rubrique GEO / Local SEO n'est ni affichée ni comptée, et la note se calcule sur les autres rubriques : un site en ligne ou qui travaille chez ses clients ne perd plus 25 points faute d'adresse. La mise à jour 051 ajoute la colonne ; aucune note ne change tant que la case n'est pas cochée.
- Score de qualité : « Page accessible (HTTP 200) » affiche « pas encore vérifiée » au lieu d'une croix tant que le site n'a pas été contrôlé. La tâche planifiée (cron/autovalidate.php) mesure maintenant le code HTTP de dix fiches publiées jamais contrôlées à chaque passage. La note des étoiles se recalcule aussi à l'enregistrement d'une fiche dans l'administration ou la modération.
- Formulaire d'inscription d'un site : le navigateur peut maintenant remplir lui-même l'adresse, le code postal, la ville, le pays, le téléphone, le nom de l'entreprise et l'e-mail (attributs autocomplete). Sur téléphone, le champ du téléphone et celui du WhatsApp ouvrent le pavé numérique, celui de l'e-mail le clavier avec @. Chaque libellé est relié à son champ : un clic sur « Ville » place le curseur dans la ville, et les lecteurs d'écran annoncent le bon libellé. Même chose pour l'e-mail des pages Contact, Newsletter et Mot de passe oublié, et de la fenêtre « Contacter le webmaster ».
- Fenêtres de message des pages publiques (« OK » après un envoi, alertes) : elles utilisent maintenant la fenêtre intégrée aux navigateurs (élément dialog). Les lecteurs d'écran l'annoncent, la touche Tab ne part plus dans la page derrière, Échap et le geste retour du téléphone la ferment, et le curseur revient où il était. Entrée et un clic à côté la ferment toujours. Plus d'animation pour les visiteurs qui ont demandé à réduire les animations.
- Thème sombre : les barres de défilement, les cases à cocher, les listes déroulantes et les calendriers du navigateur passent aussi en sombre (propriété color-scheme et balise du même nom, mises à jour par le bouton du thème). Avant, ils restaient clairs sur une page sombre.
- Petits nettoyages : le lien « par Super Webmaster » de l'en-tête de l'administration et de la modération est souligné par le navigateur et non plus par une bordure ; la liste pays et régions se vide sans repasser par du HTML ; dans le choix de la catégorie, la touche Entrée qui valide un caractère en japonais ou en chinois ne lance plus la recherche trop tôt.
- Guides : le lien « Guides » s'affiche aussi dans le menu du haut des trois thèmes (classique, Marché, Minuit) dès qu'un guide est publié.
- Partenaires : la bannière d'un partenaire est chargée comme n'importe quelle image, avec l'adresse de votre annuaire comme provenance. Les annuaires à bouton de vote (Tounet, Classement Pro) s'en servent pour vérifier que leur bouton est bien affiché chez vous : avant, la provenance était masquée et le bouton pouvait ne pas être compté.
- Guides : l'image d'un guide porte maintenant un texte alternatif (le titre du guide), ce qui la rend lisible par les lecteurs d'écran et trouvable dans la recherche d'images. Quand l'image est rangée dans l'annuaire (« /uploads/... »), sa largeur et sa hauteur sont écrites dans la page, qui ne saute plus à son arrivée. La liste des guides affiche l'image en tête de chaque carte.

## 1.0.1 (24 novembre 2026)

Première version stable, après quatre bêtas.

- E-mails envoyés au webmaster quand son site est validé, refusé ou à corriger : nouveaux textes de départ. L'objet porte le nom de l'annuaire, le corps l'adresse du site, puis viennent deux encarts : l'inscription sur l'annuaire de Super Webmaster et le script Super Arfooo pour monter son propre annuaire, avec un bouton. Tout se modifie ou se retire dans Réglages > E-mails. La mise à jour 045 pose ces textes sur un annuaire déjà installé, seulement là où l'administrateur n'avait pas changé les anciens.
- Image de la base d'un annuaire neuf refaite : elle comprend maintenant les mises à jour 042 à 048.
- E-mails habillés aux couleurs de l'annuaire : bandeau au nom ou au logo de l'annuaire, couleurs du thème public choisi (classique, Marché, Minuit) et des retouches d'Apparence, bouton principal pour l'action du message, encarts en cartes, pied réduit à la mention du pied de page. Une colonne de 600 px lisible sur téléphone, et une version en texte brut jointe à chaque e-mail pour les messageries qui n'affichent pas le HTML. Les textes de Réglages > E-mails ne changent pas : seul l'habillage autour.
- Objets courts au nom de l'annuaire, sans le nom ni l'adresse du site : « Annuaire Super Arfooo : votre site vient d'être validé », « … : votre site est en attente de validation », « … : modification nécessaire pour que votre site soit validé », « … : votre site n'a pas été accepté », « … : confirmez votre adresse e-mail », etc. Nouvelle variable [directory short name] : le nom réglé dans Apparence, sinon le titre de l'annuaire coupé avant « : », « - » ou « | ». Les e-mails aux webmasters et aux visiteurs prennent un bouton (« Voir ma fiche », « Modifier ma fiche », « Confirmer… »). La mise à jour 046 pose ces textes sur un annuaire déjà installé, seulement là où l'administrateur n'avait pas changé les textes de départ.
- E-mail d'un visiteur au webmaster : l'objet est celui du modèle, l'objet tapé par le visiteur passe en tête de son message. E-mail de mot de passe oublié : même forme, avec un bouton.
- Pied de page public : dans « Propulsé par Super Arfooo, script sous licence Creative Commons BY 4.0, de Super Webmaster », les mots « Super Arfooo » mènent maintenant à super-arfooo.com ; « Super Webmaster » mène toujours à super-webmaster.com.
- Accélérer la validation d'un site déjà proposé : l'accusé de réception d'un site gratuit porte un bouton « Validation en - de 24h » (délai pris dans l'offre). Il mène, sans connexion, par un lien signé valable 30 jours, à une page qui propose l'offre payante la moins chère dont le délai est plus court que celui des sites gratuits (sur la démo : Privilège, 1 €). Une fois le paiement confirmé par Stripe ou PayPal, la fiche passe en offre payante (priorité, délai compté depuis le paiement, tête de la file de modération), sans changement de contenu. Sans offre plus rapide, sans moyen de paiement réglé, ou pour un site déjà payant, validé ou refusé, le bouton n'apparaît pas. Nouvelles variables [speed up link] et [speed up hours].
- E-mails allégés : plus de grand titre qui répète l'objet, une à trois phrases et un bouton, les deux encarts en version courte, plus de récapitulatif ni de « Merci de votre inscription ». Pied réduit à une seule ligne « Propulsé par Super Arfooo… » (plus de phrase « Vous recevez cet e-mail parce que… »). « Basé sur Arfooo, de Guillaume Hocine et Adrian Galewski » reste dans le pied de page du site et ne figure plus dans les e-mails.
- E-mails : « dans la catégorie … » devient un lien vers la page de la catégorie (nouvelle variable [url of the category]). L'accusé de réception porte aussi, sous le bouton d'accélération, les deux encarts Super Webmaster et Super Arfooo. Les boutons « Inscrire mon site » et « Devenir annuairiste » portent à droite le logo de Super Webmaster et celui de Super Arfooo (images PNG hébergées sur super-webmaster.com ; le bouton reste lisible si les images sont bloquées).
- E-mail « Nouveau site proposé » à l'administrateur : il ne reprend plus la description, que l'ancien Arfooo coupait au 100e caractère en plein mot. Il donne l'adresse du site, la catégorie, l'offre (gratuite, ou payante avec le nom de l'offre et l'état du paiement), la date, l'e-mail et l'adresse IP de l'expéditeur, et un bouton vers les sites en attente. Sur un annuaire où l'adresse est facultative, une adresse vide s'écrit « aucune ». La mise à jour 047 pose ce texte là où l'administrateur n'avait pas changé l'ancien. Ailleurs, la variable [description of the site] est coupée entre deux mots et suivie de « … ».
- Annuaire neuf : « N'accepter que des sites web » est sur Oui, l'adresse du site est donc obligatoire. Un annuaire déjà installé garde son réglage.
- Adresse IPv6 : l'inscription d'un site échouait quand le visiteur arrivait en IPv6 sur une base en mode strict (la colonne de l'adresse IP ne prenait que 15 caractères). La mise à jour 047 l'élargit.
- Sites acceptés selon leur pays : dans Configurations > Pays couverts, la case « N'accepter que les sites des pays cochés » rend le champ « Pays du site » obligatoire dans le formulaire, avec seulement les pays cochés, et refuse les autres pays à l'envoi. Une extension de domaine, un indicatif de téléphone ou un nom de pays qui ne correspond pas devient une alerte pour le modérateur et bloque la validation automatique, sans bloquer l'envoi. L'adresse IP ne compte pas. Nouveau choix prêt à l'emploi : France, Belgique, Suisse, Luxembourg, Monaco. L'assistant d'installation propose la case ; elle reste décochée sur un annuaire déjà installé (mise à jour 048).
- Administration : le menu de gauche affiche le nombre d'éléments qui attendent, dans une pastille. Sites en attente, modifications en attente, problèmes signalés, avis à valider et publicités à relire sont en couleur ; validations automatiques à relire et sites en erreur HTTP en gris. Rien ne s'affiche à zéro. La modération a la même pastille sur ses sites en attente.

## 1.0.0-beta4 (20 novembre 2026)

- Administration et modération : l'icône du site réglée dans Apparence s'affiche aussi dans l'onglet du navigateur.
- Fiche ajoutée par l'équipe de l'annuaire (sans compte webmaster) : la page dit « Fiche rédigée et vérifiée par l'annuaire », au lieu de l'attribuer à l'entreprise.
- PHP 8.5 : plus d'avertissement « $http_response_header is deprecated » dans le journal d'erreurs (dialogue avec Super Webmaster sans curl).

**Garde-fous dans l'administration**
- Clé de licence : « Enregistrer » avec le champ vide ne l'efface plus (avant, la clé disparaissait et les mises à jour en un clic s'arrêtaient). Seul le bouton « Retirer la clé » la retire, après confirmation.
- Apparence : « Revenir à l'apparence du thème » demande une confirmation avant de supprimer du serveur le logo, l'icône, les illustrations et la bannière.
- Réglages généraux : les nombres ne peuvent plus être vides, nuls ou hors bornes. Un 0 dans « Sites par page » faisait planter les pages de catégorie, de mot-clé et de recherche. Le maximum de longueur d'une description ne descend plus sous le minimum.
- E-mails : un modèle de confirmation sans [confirm link], ou un pied de newsletter sans [unsubscribe link], est enregistré avec le lien remis en bas, et la page le signale. À l'envoi, un modèle ancien qui l'a perdu reçoit le lien quand même : une inscription se confirme toujours, une newsletter a toujours son lien de désinscription.
- Recherche : avec seulement « adresse du site » cochée dans « Chercher dans », la recherche fouille les adresses au lieu de renvoyer toutes les fiches. Sans aucune case cochée, elle fouille le titre et la description.
- Prix : ils s'affichent dans la devise réglée pour le moyen de paiement, et plus toujours en euros (réglé en dollars, l'annuaire montrait « 10 € » et encaissait 10 dollars). Deux moyens de paiement en devises différentes sont signalés.
- Offres : « À la une » n'est plus promis aux offres qui n'ont aucun jour à la une (la page annonçait 30 jours sans rien livrer), et il est annoncé pour toute offre qui en a.
- Offres : une offre déjà achetée, ou fournie par Super Arfooo (Privilège, VIP, Pro), ne peut plus être supprimée ; la page explique pourquoi.
- Description en HTML : les liens écrits dans une description portent toujours rel="nofollow", y compris pour une offre payante. Un paiement n'achète jamais un lien ; les liens suivis d'une fiche restent ses liens profonds. Vaut aussi pour les fiches déjà en ligne.
- Publicité : un emplacement ne peut plus être vendu deux fois. La page de paiement Stripe expire avant la fin de la réservation, « Mettre en ligne » refuse un emplacement déjà occupé, et un paiement arrivé sur une commande abandonnée passe en relecture avec une alerte, au lieu d'être perdu.

**Des réglages qui disent ce qu'ils font**
- Tri « Date de validation » : les fiches les plus récentes passent en tête des catégories, des mots-clés et de la recherche. Avant, les plus anciennes venaient d'abord.
- Libellés corrigés dans les réglages généraux : nombre de fiches pour un même site (page d'accueil comprise), nombre de fiches pour une même adresse, nombre minimal de mots du nuage, autres sites de la même catégorie sur une fiche, capture d'écran de chaque site, filigrane (grande photo, photos envoyées après l'activation), refus d'un site qui ne répond pas (vaut pour toutes les inscriptions), catégories parentes dans les adresses (ne change que l'adresse des catégories).
- Apparence : nouveau choix « Celui du thème » pour le mode d'affichage ; « Clair » force maintenant le clair sur tous les thèmes, Minuit compris. L'en-tête « Couleur d'accent » sans couleur choisie prend l'accent du thème (bleu sur Marché et Minuit) au lieu du rouge d'arfooo. Textes rectifiés : ce que fait « Appliquer » sur un thème prêt à l'emploi, le préréglage Classique, la police du thème, le nom affiché vide, l'image de l'accueil tant qu'aucun site n'est publié.
- Offres : les phrases publiques suivent les réglages. Délai de validation de Privilège, jours à la une de VIP, longueurs de description, relecture humaine annoncée seulement sans validation automatique. Les infobulles du formulaire ne citent plus une fourchette figée.
- Fiche appelée avec des paramètres de suivi (utm_source, gclid, fbclid) : elle s'affiche directement, au lieu d'être redirigée sans eux, et un outil de statistiques voit la campagne. La balise canonique désigne toujours l'adresse sans paramètres.
- Réglages généraux en onglets (Général, Fiche d'un site, Images, Inscription, Envoi des e-mails, Recherche...) au lieu d'une seule page de plus de cent options. Un seul bouton « Enregistrer », toujours visible, garde les réglages de tous les onglets ; les liens du menu de gauche ouvrent le bon onglet. Choix écrits en clair : format des dates (« 20-11-2026 (jour-mois-année) » au lieu de « d-m-Y »), « Seulement dans sa catégorie » ou « Aussi dans les catégories qui la contiennent » au lieu de « 1 / 2 », « Tous les mots (ET) » au lieu de « AND ». Anglais traduit (place du filigrane, « Ko »). Menus renommés : « Envoi des e-mails » et « Modèles d'e-mails » au lieu de deux « E-mails », « Préréglages » sur la page Apparence pour ne plus les confondre avec la page Thèmes.
- Conditions d'utilisation : un modèle à adapter est fourni à l'installation et par le bouton « Partir du modèle » (fiches, offres et remboursement, données personnelles, cookies). Une page encore vide le signale. La description et les conditions reviennent sur leur propre page après l'enregistrement, avec un message.
- Éditeur de texte en français : listes « Police » et « Taille », bulles des boutons, fenêtres du lien, de l'image, des couleurs et du code HTML. Il suit la langue de la page (français ou anglais), dans l'administration, la modération et le formulaire d'inscription d'un site quand la description en HTML est permise.
- Libellés des formulaires de l'administration et de la modération sans deux-points collé (« Conditions d'utilisation: » devient « Conditions d'utilisation »), comme dans les réglages généraux.
- Ménage dans l'administration : le menu « Publicité » ouvre les emplacements vendus, et l'ancienne publicité d'Arfooo (codes à coller par critère et par zone) n'apparaît que sur un annuaire qui s'en sert déjà. « Suivi des campagnes » quitte le menu (les adresses acceptent déjà les paramètres de suivi). Retirés de l'écran des réglages : le tirage au hasard de l'accueil (rien ne l'affichait), le service externe de captures (l'annuaire fait ses captures lui-même) et le protocole ftp. Le modèle d'e-mail « refuseSite », jamais envoyé, n'est plus proposé ; le message transmis à un webmaster n'a plus de champ objet inutile. La page « Offres » devient « Contenu des offres » et perd « Créer une offre », qui créait une offre que le site n'affichait jamais. La clé publiable Stripe est dite facultative. Le plugin d'exemple versionTool reconnaît enfin une version bêta.
- Textes rectifiés ailleurs : clé de licence (plus de boutique de thèmes annoncée, liste exacte de ce qui part vers super-webmaster.com), anti-spam (sept formulaires protégés, newsletter comprise), e-mails (« Nom du message » et « Texte de l'e-mail » au lieu de deux « Description »), moyens de paiement (le nom saisi ne sert qu'en administration, clés restreintes rk_ citées), lien retour d'une offre (n'agit qu'avec le réglage général), plugins (« Détails » au lieu de « Modifier »), suivi des campagnes (aide qui affirmait à tort qu'un lien de suivi menait à une page introuvable).

## 1.0.0-beta3 (20 novembre 2026)

**Clé de licence**
- La clé de liaison devient la clé de licence Super Arfooo. Elle est gratuite, n'expire pas, et se génère dans un compte Super Webmaster : 8 par compte, une par annuaire. Elle ouvre ce qui vient de Super Webmaster : l'installateur, les mises à jour en un clic, le PageRank des fiches, la liste publique des annuaires. Les clés déjà créées restent valables.
- L'installateur en un fichier se télécharge depuis le compte, avec la clé déjà dedans. L'installateur sans clé la demande avant de télécharger quoi que ce soit, et refuse une clé inconnue ou révoquée.
- Assistant d'installation : la clé posée par l'installateur est déjà dans son champ. Sans clé, l'annuaire s'installe quand même, et l'écran de fin dit ce qui manque.
- Mises à jour en un clic : elles sont servies aux annuaires qui ont leur clé. Sans clé, la page Système le dit et renvoie vers Système > Clé de licence ; la méthode à la main reste décrite. Une clé révoquée est annoncée dans l'administration, la mise à jour suivante est refusée avec son explication, et l'annuaire reste en ligne.
- Système > Clé de licence (l'ancien « Compte Super Webmaster ») : la clé est présentée à Super Webmaster avant d'être enregistrée. Inconnue, révoquée ou déjà attachée à un autre annuaire, elle est refusée avec la raison. Une clé collée en minuscules est acceptée.
- Ce que l'annuaire sous licence envoie à super-webmaster.com : sa clé, son adresse et sa version, une fois par jour au plus avec la recherche d'une nouvelle version, puis à l'installation, à une mise à jour et à la reprise d'un ancien Arfooo. La clé ne part jamais vers une autre adresse. Sans clé, l'annuaire n'envoie que ce qu'il envoyait déjà.
- Reprise d'un annuaire Arfooo ou Arfooo Ultimate : la clé de l'installateur attend la mise à jour de la base, qui l'enregistre. Le début et la fin de la reprise sont annoncés, pour qu'une reprise restée en plan soit repérée et aidée.
- Rien dans les fichiers installés ne dépend de la clé : un annuaire sans clé, ou dont la clé est révoquée, garde toutes ses fonctions. Seuls les services de Super Webmaster lui sont fermés.

## 1.0.0-beta2 (20 novembre 2026)

**Sécurité : six corrections après audit**
- Liens d'une fiche : le lien retour, le flux RSS, les réseaux sociaux, les pages d'avis, de mentions légales et de confidentialité, comme le lien d'un champ supplémentaire, doivent être des adresses en http ou https. Un autre protocole est refusé à l'enregistrement, pour le webmaster comme pour l'administrateur. Un lien déjà en base avec un protocole dangereux n'est plus affiché, sur le site comme dans les files d'attente de l'administration et de la modération.
- Photos et champs d'une fiche sans compte webmaster : un visiteur non connecté ne peut plus y toucher. Seuls le webmaster de la fiche et l'équipe de l'annuaire le peuvent.
- Administration et modération : une action qui modifie ou supprime ne part plus d'une adresse ouverte hors de l'annuaire (lien reçu dans une messagerie, favori, adresse tapée). Elle part d'un bouton ou d'un lien d'une page de l'annuaire. Ouvrir une page de l'administration par son adresse reste possible.
- Connexion : après cinq mots de passe faux pour un même compte depuis une même adresse IP, une attente est imposée, d'une minute d'abord, puis doublée à chaque nouvel échec, jusqu'à quinze minutes. Vingt échecs depuis une même adresse IP, tous comptes confondus, la mettent en attente quinze minutes. Vaut pour l'administration, la modération et l'espace webmaster.
- Description en HTML : elle est filtrée dès l'enregistrement (scripts, événements et balises hors de votre liste retirés), au lieu d'attendre l'affichage. Une description déjà en base est filtrée avant d'être ouverte dans un formulaire de modification, côté administration, modération et webmaster : l'éditeur de texte ne reçoit plus jamais une description brute.
- Capture d'écran des sites : seule une adresse publique est capturée. L'adresse du serveur, celles du réseau local et une redirection qui y mène sont refusées. Un visiteur ne déclenche plus la capture d'une fiche qui n'est pas publiée, et une seule capture tourne à la fois : les autres demandes reçoivent l'image par défaut.

**Mises à jour plus sûres**
- Une mise à jour de la base interrompue reprend où elle s'était arrêtée. Avant, la relance butait sur ce qui était déjà fait (« Duplicate column ») et il fallait passer par la ligne de commande. Le message d'erreur donne maintenant le rang de la requête fautive.
- Sans sauvegarde, pas de mise à jour de la base : si la sauvegarde automatique échoue (dossier save/ protégé, disque plein), l'annuaire s'arrête et le dit. Une case permet de continuer quand vous avez fait votre propre sauvegarde.
- La sauvegarde de la base est écrite table par table, au lieu d'être construite entière en mémoire, et son fichier est contrôlé : une sauvegarde vide ou absente est signalée, sur l'écran Sauvegarder comme avant une mise à jour.
- Sauvegarde restaurée avec phpMyAdmin ou en ligne de commande : certaines dates se décalaient de plusieurs heures, parce que le fichier ne disait pas dans quel fuseau elles étaient écrites. Elles sont maintenant écrites en heure universelle, et le fichier le dit. Les anciennes sauvegardes se restaurent comme avant depuis Système > Restaurer.
- Mise à jour en un clic : si la base ne suit pas, l'écran ne dit plus « Mise à jour terminée ». Il indique que les fichiers sont à jour et que la base reste à finir dans Système > Mise à jour de la base.
- Mise à jour en un clic : les fichiers qu'une version abandonne sont retirés du serveur, après avoir été mis dans la sauvegarde des fichiers. Seuls des fichiers livrés par Super Arfooo sont concernés, jamais les vôtres. Cela vaudra à partir de la version qui suit celle-ci, la première à livrer sa liste de fichiers.
- Mise à jour en un clic depuis la 1.0.0-beta : les fichiers et la base étaient bien mis à jour, mais l'écran affichait une erreur fatale de PHP à la place du compte rendu. La page mêlait les classes de l'ancienne version, déjà en mémoire, et la vue de la nouvelle. Cette version s'en accommode.
- Pour les mises à jour suivantes, le compte rendu s'affiche sur une page neuve, lue une seule fois : il est produit par la nouvelle version seule, sans mélange possible.
- Les fichiers que la 1.0.0-beta livrait et que cette version n'a plus (121, surtout des images et l'ancienne documentation) restent sur le serveur après cette première mise à jour : la 1.0.0-beta ne gardait pas la liste de ses fichiers. Ils ne servent plus et ne gênent pas. À partir de cette version, une mise à jour retire ce que la suivante abandonne.

**Référencement : corrections après audit**
- Une page de liste demandée au-delà de sa dernière page (la page 9 d'une catégorie qui en a 3) répond « page introuvable ». Avant, elle répondait normalement, avec une copie de la première page que les moteurs pouvaient indexer.
- Une seule adresse annoncée par page. L'adresse canonique recopiait l'adresse tapée : avec ou sans barre finale, en majuscules, par /index.php/, chaque variante se désignait elle-même. Elle est maintenant calculée d'après la page, et toutes les variantes désignent la même adresse. Vaut aussi pour les pages de région et de ville, quel que soit le nom écrit dans l'adresse.
- /index.html renvoie pour de bon vers l'accueil, au lieu d'une page introuvable.
- Les pages de résultats de recherche, la page de connexion des webmasters et la page introuvable demandent aux moteurs de ne pas les indexer. Une recherche sans résultat le dit, au lieu d'afficher un titre seul.
- Données structurées : l'accueil se présente (nom et adresse du site), et chaque catégorie décrit son fil d'Ariane, avec les mêmes liens que le fil affiché.
- Titres : les sections d'une fiche (Description, Informations...) et les titres des fiches dans une liste sont de vrais titres de niveau 2, sans changement d'apparence. La page de connexion n'a plus deux titres principaux.
- Classement par note : chacune des cinq pages a son titre (« ... : 3/5 »), au lieu du même titre pour toutes.
- Plan du site : la page de navigation par localité et la page Publicité y figurent quand elles sont ouvertes.
- Plan du site : nouveau fichier `sitemap-geo.xml` pour les pages de pays, de région, de département et de ville qui ont au moins une fiche. Une zone sans fiche n'y entre pas, comme une catégorie vide.
- Plan du site : chaque catégorie porte la date de sa dernière fiche publiée, modifiée ou vérifiée, sous-catégories comprises. Les moteurs savent ainsi quelles catégories ont bougé.
- `robots.txt` n'interdit plus la recherche. Ses pages demandent déjà à ne pas être indexées, et un moteur ne peut lire cette demande que s'il a le droit de visiter la page.
- Sur téléphone, les pages de catégorie débordaient de l'écran quand l'emplacement « Sponsorisez cette catégorie » était ouvert : l'encart se plaçait à côté de la description au lieu de passer dessous.

**Pays couverts par l'annuaire**
- L'annuaire est livré avec 40 pays, et la page « par localité » les montrait tous, quelle que soit sa langue. Vous choisissez maintenant ceux que votre annuaire couvre, dans Configurations > Pays couverts : quatre choix prêts à l'emploi (la France seulement, les pays francophones, les pays anglophones, les 40 pays), ou pays par pays.
- Un pays non couvert disparaît de la page par localité, du formulaire d'inscription et du plan du site, et ses pages répondent « introuvable ». Ses fiches restent dans l'annuaire, dans leurs catégories.
- À l'installation, l'étape du compte propose ce choix : les pays francophones pour un annuaire en français, les pays anglophones pour un annuaire en anglais. Un annuaire déjà installé garde ses 40 pays tant que vous n'y touchez pas.
- Page par localité : les noms des continents s'affichaient en anglais (« Africa », « America ») dans un annuaire en français.
- La navigation par localité s'ouvre ou se coupe depuis ce même écran.

**Vitesse : corrections après audit**
- Plus de session ouverte pour un simple visiteur. Avant, chaque page, même pour un robot, posait un témoin de session et interdisait toute mise en cache ; chaque passage laissait un fichier sur le serveur. La session ne s'ouvre plus qu'à la connexion, ou quand une page a quelque chose à retenir (une commande de publicité en cours). Un visiteur connecté garde des pages jamais mises en cache.
- Compteurs des catégories : inscrire, valider, déplacer ou supprimer une fiche ne recompte plus que sa catégorie et ses parentes, au lieu de toutes les catégories de l'annuaire. Une fois par jour, la tâche de fond les refait toutes, pour rattraper un écart venu d'ailleurs.
- Recherche : un index commun au titre et à la description (mise à jour 042 de la base). Avant, chaque recherche relisait toutes les fiches.
- Validation automatique : elle ne peut plus tourner deux fois en même temps (la tâche planifiée et le secours déclenché par une visite pouvaient se croiser et envoyer deux e-mails pour la même fiche).
- Fichiers `.htaccess` : les pages et les fichiers partent compressés quand l'hébergeur le permet, et le navigateur garde les feuilles de style et les scripts un mois, les polices un an, les images une semaine. Sous nginx, ces réglages se font dans la configuration du serveur.
- La purge des visites déjà comptées utilise l'index de sa date.
- Page d'un pays : deux requêtes pour toutes ses régions, au lieu de deux par région. La page de la France passe de 47 requêtes à 13.
- Page d'une catégorie : pour savoir si elle contient des fiches, l'annuaire interroge cette catégorie seule, au lieu de relire toutes les fiches publiées à chaque affichage.
- Le script de réglages chargé par les pages (`/javascript/config`) est gardé dix minutes par le navigateur, qui demande ensuite seulement s'il a changé. Avant, il était renvoyé en entier à chaque page.
- Cache des publicités : les pages de fiche, de catégorie, de mot-clé et de tag se partagent 256 fichiers par genre, au lieu d'un fichier par page. Un annuaire de 100 000 fiches remplissait le dossier `cache/` de 200 000 fichiers.
- Captures d'écran : avec la tâche planifiée en service, c'est elle qui fait les vignettes manquantes, quelques-unes par passage, les fiches les plus récentes d'abord. Le visiteur reçoit l'illustration par défaut en attendant, au lieu de laisser le serveur lancer un navigateur pendant sa visite (jusqu'à 25 secondes). Sans tâche planifiée, rien ne change. L'équipe obtient toujours la capture d'une fiche qu'elle relit.
- Vignettes des listes : chaque capture d'écran a une petite version (336 pixels de large), que le navigateur choisit dans les listes à la place de la capture entière. Sur l'annuaire d'essai, une vignette passe de 38 Ko à 14 Ko, sans perte de netteté sur un écran dense. Les petites versions des captures déjà en place se font toutes seules, au fil des pages affichées.

**Accessibilité : corrections après audit**
- Le contenu de la page vient avant la colonne latérale dans le code. Au clavier ou avec un lecteur d'écran, on arrive sur la page, puis sur la colonne, puis sur le pied de page. Avant, il fallait traverser toute la colonne (une trentaine de liens) pour atteindre le contenu. À l'écran, rien ne bouge.
- Menu du téléphone : à l'ouverture, le focus entre dans le menu et y reste ; Échap le referme et rend le focus au bouton. Avant, la touche Tab partait dans la page restée derrière le voile.
- Fenêtres ouvertes par-dessus la page (laisser un avis, signaler un problème, mot de passe oublié) : le focus y entre, y reste, puis revient au bouton qui l'a ouverte. La fenêtre s'annonce comme telle, avec son titre.
- Formulaire d'avis : la note se donne au clavier (Tab jusqu'aux étoiles, flèches pour choisir). Avant, les étoiles ne répondaient qu'à la souris, et la note est obligatoire : sans souris, impossible de laisser un avis.
- Contrastes de la fiche : la pastille du score passe en texte sombre sur ses couleurs vives (blanc sur orange donnait 2,8 pour 1, le minimum recommandé est 4,5), les coches et les croix du détail du score sont foncées, l'astérisque des champs obligatoires aussi.
- Mode sombre : l'accent déduit de votre couleur est éclairci jusqu'à rester lisible comme texte, sur le fond sombre comme sur les fonds teintés (compteurs des catégories et des pays). Un accent que vous avez choisi vous-même pour le mode sombre n'est pas touché.
- Fil d'Ariane annoncé comme tel aux lecteurs d'écran ; champs e-mail et mot de passe de la connexion reconnus par les navigateurs et les gestionnaires de mots de passe ; un clic sur le texte « Se souvenir de moi » coche la case.

**Formulaire d'inscription d'un site : l'essentiel d'abord**
- La page ne montre plus ses 55 champs d'un bloc. On arrive sur l'adresse du site, où l'annuaire lit la catégorie, le titre et la description, et sur les listes de catégories, visibles d'office : on y voit ce que l'annuaire propose, ce qui sert quand on a plusieurs sites à inscrire. Viennent ensuite les champs de la fiche (trois obligatoires), puis le reste, replié en rubriques qui disent ce qu'elles apportent et combien de champs y sont remplis : nom, logo et photos, liens vers les pages intérieures, entreprise et contact, localisation, mots-clés, flux RSS et partenariats, lien retour.
- Le bouton d'envoi reste en bas de l'écran pendant toute la saisie, avec le rappel de ce qui manque (« Il reste à remplir : Titre du site, Description ») ou le feu vert.
- Libellés au-dessus des champs, champs à la largeur de leur colonne, champs courts deux par ligne, texte saisi en 16 pixels : un iPhone n'agrandit plus la page à chaque champ. La colonne latérale est retirée de cette page.
- Sur téléphone, la page à faire défiler avant d'envoyer est deux fois plus courte (de 9 600 à 4 000 pixels environ sur l'annuaire d'essai), et près de deux fois plus courte sur ordinateur.
- Modification d'une fiche : la catégorie actuelle est écrite en clair, les listes ne s'ouvrent que pour en changer, et le bouton dit « Enregistrer les modifications ».
- Un champ refusé par le navigateur dans une rubrique repliée (une année hors bornes, une adresse mal écrite) ouvre sa rubrique, au lieu de bloquer l'envoi sans rien montrer.
- Année de création laissée vide : elle était enregistrée « 0 », valeur que le navigateur refusait ensuite à la modification de la fiche, et un serveur MySQL en mode strict refusait l'inscription. Elle reste vide.
- Aucun champ ajouté ni retiré : ce qui part vers l'annuaire est identique.
- Brouillon : la saisie est gardée dans le navigateur au fil de la frappe. Page rechargée, onglet fermé par erreur, retour le lendemain : la catégorie, les champs, les horaires et les cases reviennent, avec un avis daté et un bouton « Tout effacer ». Rien ne part vers l'annuaire avant l'envoi. Le brouillon s'efface à l'envoi de la fiche, ou au bout de sept jours. Le logo et les photos sont à remettre : un navigateur ne garde pas les fichiers.
- Infobulles du formulaire : elles sortent en 0,05 seconde au lieu de 0,1, répondent dans un carré de 32 pixels autour de l'icône au lieu de 16, et s'ouvrent aussi au clic. Sur un téléphone, où le survol n'existe pas, elles ne s'affichaient jamais : un toucher les ouvre, le suivant les referme.
- Administration : les icônes d'aide passaient par l'infobulle du navigateur, qui attend une seconde d'immobilité. Elles utilisent celle de l'annuaire, immédiate, sur les écrans des réglages, des offres, des catégories, des champs supplémentaires et des publicités. Les écrans des mots-clés et les champs supplémentaires d'une fiche gardent celle du navigateur. Les deux icônes d'aide de la fiche d'une catégorie (mots-clés, code NAF) ne se voyaient pas : elles sont dessinées.
- PHP 8.5 : le bouton « Trouver ma catégorie » écrivait un avertissement dans le journal des erreurs à chaque lecture d'un site, à cause de la fonction curl_close, déclarée obsolète. Son appel, sans effet depuis PHP 8.0, est retiré de tout le code.

**Titre pour les moteurs de recherche, fiche par fiche**
- Nouveau champ dans le formulaire d'une fiche, côté administration et modération : « Titre pour les moteurs de recherche ». Rempli, il remplace le titre de la fiche dans l'onglet du navigateur, dans les résultats de Google et dans les partages. Le titre affiché sur la page ne change pas. Vide, tout reste comme avant.
- Serveur MySQL en mode strict (le réglage courant chez les hébergeurs) : l'administration ne pouvait pas enregistrer une fiche dont le champ « webmaster » était vide (« Incorrect integer value »). Les champs numériques laissés vides sont enregistrés à 0.

**Serveur MySQL en mode strict : formulaires de l'administration passés un par un**
- Chaque formulaire de l'administration et de la modération a été envoyé sur un serveur en mode strict, tel quel puis champs facultatifs vidés (85 pages, 34 formulaires). Trois défauts corrigés.
- Offres : un prix laissé vide faisait échouer l'enregistrement de l'offre. Il vaut 0 désormais, et « 12,50 » comme « 12.50 » sont lus pareil.
- Champs supplémentaires d'une catégorie : le formulaire envoyé sans nom ou sans genre répondait par une erreur (et créait un champ fantôme sur un serveur tolérant). Il n'enregistre plus rien.
- Comptes : vider l'adresse d'un webmaster ou d'un modérateur, ou lui donner celle d'un autre compte, répondait par une erreur. L'ancienne adresse est gardée ; pour un webmaster, seule une adresse e-mail valide est acceptée.
- Tâche planifiée : chez un hébergeur qui limite PHP à certains dossiers, la recherche du navigateur des captures arrêtait la tâche à sa dernière étape, à chaque passage. Corrigé.

**Venir d'Arfooo ou d'Arfooo Ultimate**
- L'assistant d'installation reconnaît un annuaire déjà présent dans la base (Arfooo 2.0.x, Arfooo Ultimate, ou un Super Arfooo dont on réinstalle les fichiers) et propose de le reprendre. Il annonce ce qu'il a trouvé, demande si une sauvegarde existe, et n'écrit que `config/db.php`. Avant, il répondait « cette base contient déjà un annuaire » et s'arrêtait là. Le préfixe `Arfooo_`, celui que proposait l'installateur d'Arfooo, est accepté.
- Si l'annuaire repris change d'adresse (un essai sur une copie, un nouveau domaine), l'assistant propose d'enregistrer la nouvelle.
- Connexion de l'administrateur quand la base attend des mises à jour : l'écran « Mise à jour de la base » s'ouvre directement, au lieu du tableau de bord.
- Entre le remplacement des fichiers et la mise à jour de la base, les pages publiques affichent « L'annuaire est en cours de mise à jour » avec le code 503, qui demande aux moteurs de recherche de repasser. Avant, elles affichaient une erreur, avec le nom des colonnes de la base sur un annuaire venu d'Arfooo.
- Arfooo Ultimate : ses anciennes adresses, terminées par une barre (`/mon-site-s12/`), renvoient pour de bon vers les adresses en `.html`. La description pour les moteurs saisie dans Ultimate devient le résumé de la fiche quand il est vide ; ses colonnes d'origine restent dans la base.
- Arfooo Ultimate : les titres pour les moteurs saisis fiche par fiche sont repris (mise à jour 044 de la base).
- Un thème d'époque enregistré dans les réglages ne casse plus l'affichage : l'annuaire revient au thème de base. Le rang des catégories prend 0 par défaut (mise à jour 043 de la base).
- La marche à suivre est dans le README, « Venir d'Arfooo ou d'Arfooo Ultimate ».

**Emplacements publicitaires payants**
- L'annuairiste peut vendre quatre emplacements : la page d'accueil, le haut de toutes les catégories, la fiche des sites et le sponsor d'une catégorie précise. Chaque emplacement a ses prix pour 1 semaine, 1 mois et 3 mois, et n'accueille qu'un annonceur à la fois.
- Page « Publicité » (/publicite.html) : prix, disponibilité et date de libération de chaque emplacement. L'annonceur écrit un encart texte ou envoie une bannière (convertie en WebP, 970 x 250 pixels au plus), voit l'aperçu, puis paie par Stripe ou PayPal.
- Rien ne s'affiche sans relecture : la publicité payée attend dans Publicité > Publicités commandées. La durée achetée démarre à la mise en ligne.
- Relecture en deux temps. S'il faut une retouche, l'annuairiste clique sur « Demander une correction » et écrit ce qui ne va pas : l'annonceur reçoit un e-mail, modifie sa publicité depuis « Mes publicités », garde son emplacement et ne repaie rien. La publicité corrigée revient à la relecture. « Refuser et rembourser » reste là pour les cas sans issue, un contenu illégal par exemple, y compris quand une correction demandée n'arrive jamais.
- Les e-mails de la publicité donnent la bonne adresse quand l'annuaire est installé dans un sous-dossier : le lien oubliait le dossier.
- Le lien d'une publicité porte toujours rel="sponsored nofollow" et l'encart est marqué « Sponsorisé ».
- Un emplacement ouvert et libre affiche « Votre publicité ici » avec son premier prix. Les emplacements sont livrés fermés : ils s'ouvrent dans Publicité > Emplacements à vendre, une fois Stripe ou PayPal réglé.
- La tâche planifiée clôt les publicités arrivées au bout de leur durée. Elles cessent de s'afficher à l'heure dite, même si la tâche tarde.
- Prix dégressifs, à partir de 4,99 € la semaine : quand 1 mois ou 3 mois coûte moins cher que la même durée au tarif d'une semaine, la page barre ce tarif et affiche l'économie (14,99 € au lieu de 21,39 €, soit 30 % de moins).
- Promotion à compte à rebours : un pourcentage et une date de fin, réglés dans Publicité > Emplacements à vendre. Le prix habituel est barré, le décompte tourne jusqu'à la fin, puis les prix habituels reviennent seuls. Le compte à rebours ne ment pas : la fin d'une promotion en cours ne se repousse pas, et un prix qui change entre l'affichage et le paiement est remontré à l'annonceur avant qu'il paie.
- Migration 038 : tables des emplacements et des commandes. Migration 039 : prix de départ et réglages de la promotion. Le paiement d'une publicité ne compte jamais comme crédit d'une fiche payante.
- Page de paiement de Stripe : chaque vente, publicité ou offre d'inscription, y porte un nom clair, une description, une image et des repères (type d'achat, emplacement, durée) qui se retrouvent dans le tableau de bord de Stripe. Le prix reste dans la devise de l'annuaire, sans conversion proposée d'office.
- Bloqueurs de publicité : les cartes de prix et une partie de l'encart disparaissaient chez les visiteurs équipés d'un bloqueur, à cause de noms internes comme « ads-card ». Ces noms sont remplacés par des noms neutres, et les bannières envoyées vont dans uploads/images_spots/. Le lien d'une publicité garde rel="sponsored nofollow".
- Après la connexion, l'annonceur revient sur la commande qu'il avait ouverte, au lieu d'arriver sur « Mes sites ».
- Un administrateur qui commande lui-même retrouve « Mes publicités » au retour de Stripe ou de PayPal. Il était renvoyé à la page de connexion, le retour étant une demande venue d'un autre site.
- Page Publicité : chaque emplacement a sa maquette de page, où la bande colorée et son étiquette montrent la place vendue. Elle suit les couleurs du thème et le mode sombre.
- Au clic sur « Payer et continuer », le bouton passe en attente et un voile annonce l'ouverture de la page de paiement : la préparer prend quelques secondes. Un second clic est ignoré. Même chose pour le paiement d'une offre d'inscription.
- Essayé de bout en bout, avec un paiement en mode test sur la page de Stripe, et dans Chrome avec un bloqueur de publicité actif. Le passage chez PayPal n'est pas joué.

**Accueil et menu**
- Le bouton « Inscrire mon site » renvoyait un administrateur ou un modérateur connecté vers l'administration. Il ouvre maintenant le parcours d'inscription, comme pour un webmaster : vous voyez et essayez ce que voient vos visiteurs. La fiche envoyée suit le circuit habituel.
- Thèmes Marché et Minuit, mode sombre : dans la recherche de l'en-tête, les champs « quoi » et « où » avaient un fond plus foncé que la pastille qui les contient. Ils sont maintenant d'un seul ton. Le halo des champs suit la couleur d'accent, au lieu d'un orange fixe.
- La page d'accueil retrouve la colonne latérale de l'annuaire, comme les autres pages. Elle démarre en haut de la page : le bandeau d'ouverture et la recherche sont dans la colonne centrale.
- Feuilles de style et scripts : leur adresse porte la date du fichier. Après une mise à jour de l'annuaire, les visiteurs reçoivent la nouvelle version sans vider le cache de leur navigateur. Sans cela, une page mise à jour s'affichait avec l'ancienne feuille de style.
- Menu du haut et pied de page : un administrateur connecté voit « Administration », un modérateur « Modération », au lieu de « Se connecter ».
- La colonne latérale reste à l'écran quand la page défile, sur grand écran. Une colonne plus haute que la fenêtre défile d'abord avec la page, puis se cale sur son bas : aucun bloc n'est coupé. Sur téléphone, rien ne change.
- Colonne latérale : l'espace webmaster passe au-dessus des statistiques, et son lien reprend le nom qu'il avait dans Arfooo, « Gestion ».
- Un administrateur ou un modérateur connecté qui cliquait sur ce lien, ou sur « Inscrire mon site », arrivait sur la page de connexion des webmasters, comme s'il était déconnecté. Il est maintenant conduit à son propre espace : l'administration ou la modération.

**Thèmes**
- Thème classique rafraîchi : fonds blancs, rouge vif pour les boutons, bleu pour les liens (le duo des annuaires Arfooo d'origine, en teintes franches). Le bandeau de l'accueil prend un fond clair teinté par la couleur d'accent, avec deux disques aux couleurs du logo. Les blocs de la colonne latérale deviennent des encarts, chacun avec une pastille de couleur devant son titre. Une fiche sans capture d'écran reçoit une image bleue au lieu du globe gris. Le mode sombre suit.
- Le graphique « Plus la description est longue... » du bandeau débordait de son cadre sur un écran d'ordinateur portable : ses quatre marches se partagent maintenant la largeur.
- Nouveau thème « Marché », à choisir dans Thèmes, dans l'esprit des sites de petites annonces. Première ligne de l'en-tête : le bouton d'inscription, la recherche, puis des liens à pictogramme (nouveautés, top qualité, par localité, compte). Seconde ligne : les catégories principales. Ses couleurs sont celles du logo d'Arfooo, en version vive : un bleu franc pour le bandeau de l'accueil, les liens et la carte de France, un orange soleil pour l'inscription, les boutons principaux et la recherche, le vert pour dire qu'une fiche est validée, et les cinq couleurs du logo en pastilles devant les catégories. Une fiche sans capture d'écran reçoit une image bleue au lieu du globe gris : un thème peut désormais fournir la sienne (images/default-site.svg dans son dossier). Coins de 16 pixels, cartes sans cadre, pied de page clair, police Nunito Sans servie par l'annuaire. Il suit le mode sombre et les réglages d'Apparence : la couleur d'accent choisie dans l'administration remplace le bleu comme l'orange, le logo et les illustrations restent les vôtres.
- Nouveau thème « Minuit », un annuaire de nuit : fond bleu nuit, jaune vif pour les boutons, titres très gras, encarts à bord fin. Sur grand écran (1280 pixels et plus), un menu latéral fixe porte l'inscription, les rubriques, les catégories principales et le compte ; en dessous, le menu habituel reprend sa place. Le thème s'ouvre en mode sombre et le visiteur peut passer en clair, où le menu latéral et le bandeau de l'accueil restent de nuit. Ses titres sont en Lilita One, servie par l'annuaire comme Nunito Sans : rien n'est chargé chez Google.
- Icône du site (favicon), dans Configurations > Apparence : envoyez votre image, l'annuaire en fait un carré PNG de 192 pixels et la déclare pour les onglets, les favoris et l'écran d'accueil des téléphones. Sans image, la rosette reste. La mise à jour de la base (041) ajoute son réglage.
- Bannière du haut de page, dans Configurations > Apparence : une grande image à vos couleurs (mascotte, ville, univers), affichée au-dessus ou au-dessous du menu, sur toutes les pages ou sur l'accueil seulement. Elle reste en place quand vous changez de thème ou de préréglage. Deux présentations : une bande sur toute la largeur de la fenêtre, recadrée autour de la partie que vous choisissez quand elle deviendrait trop haute, ou l'image entière, jamais coupée ni agrandie, dont la bande prolonge la couleur des bords sur un grand écran. Sur téléphone, l'annuaire sert une copie allégée de 800 pixels, et vous pouvez envoyer une version faite pour les petits écrans : utile si votre bannière contient du texte, illisible une fois réduit. L'image est convertie en WebP, sa place est réservée avant le chargement (la page ne saute pas) et elle mène à l'accueil. La mise à jour de la base (040) ajoute ses réglages.
- Un thème peut annoncer son mode d'ouverture dans theme.json ("mode": "dark" ou "auto"). Il s'applique tant que le réglage d'Apparence est resté sur « clair » ; « sombre » et « automatique » restent prioritaires.
- Avec un thème à bandeau plein, la couleur d'accent choisie dans Apparence colore aussi le bandeau de l'accueil, et son bouton principal passe en blanc.
- Une action donne les catégories principales à un menu d'en-tête (menu/displayMainCategories), pour les thèmes qui en veulent un.
- Les thèmes enfants disposent d'un emplacement dans l'en-tête, entre le logo et le menu (includes/headerExtra.tpl), vide dans le thème de base.

**Une seule langue par annuaire**
- Le sélecteur FR / EN disparaît de l'en-tête et du pied de page. Un annuaire est en français ou en anglais : sa langue se choisit dans les réglages généraux et vaut pour tous les visiteurs. Les anciennes adresses en ?setlang= renvoient pour de bon à la même page sans ce paramètre.

**Carte de France cliquable**
- Nouvelles couleurs : zones bleues, séparateurs bleu nuit épais, zone survolée en orange, ombre douce sous la carte. Une zone qui a des fiches est d'un bleu plus soutenu. La carte se lit même sans aucune fiche (rapport de contraste de 5 pour 1 avec le fond) : ses zones vides étaient d'un rose très pâle bordé de blanc, presque invisibles.
- Les régions d'outre-mer sont en rangée sous la métropole, sans cadre (bin/france-map-layout.py, à relancer après une reconstruction de la carte).
- Quatre variables règlent les couleurs de la carte dans un thème ou dans les styles personnalisés : --map-fill, --map-fill-strong, --map-line, --map-hover.
- La page d'accueil peut afficher une carte de France : les 13 régions de métropole, Corse comprise, et les 5 régions d'outre-mer en encarts. Un clic mène à la région, où une seconde carte montre ses départements. Chaque zone indique son nombre de fiches.
- La carte est un dessin vectoriel écrit dans la page. Elle suit les couleurs du thème, le mode sombre et la largeur d'un téléphone. Chaque zone est un lien, utilisable au clavier et sans JavaScript.
- Réglages généraux : « Afficher la carte de France sur l'accueil ». La page France de la rubrique Par localité l'affiche toujours.
- Les pages de région, de département et de ville sans aucune fiche ne sont plus proposées à Google (noindex), comme les catégories vides.
- Migration 037 : réglage de la carte. Les tracés viennent des contours Admin Express de l'IGN (Licence Ouverte).

**Licence**
- À partir de cette version, Super Arfooo est diffusé sous la licence Creative Commons BY 4.0 International. Ce qui reste d'Arfooo garde sa licence d'origine, la CC BY 2.0 France : le détail est dans LICENSE.md. La version 1.0.0-beta, déjà téléchargée, reste sous CC BY 2.0 France.
- Le pied de page public annonce la licence du script : « Propulsé par Super Arfooo, script sous licence Creative Commons BY 4.0, de Super Webmaster. Basé sur Arfooo, de Guillaume Hocine et Adrian Galewski. »
- Les pieds de page citent toujours Arfooo et ses auteurs, sans lien vers arfooo.com. Celui de l'administration et celui de la modération affichaient « Propulsé par Arfooo Annuaire » : ils nomment maintenant Guillaume Hocine et Adrian Galewski.
- Les six fichiers de langue gardent la mention d'origine d'Arfooo, précédée d'une ligne qui dit ce qu'est le fichier. Les quatre fichiers de la géographie, écrits après Arfooo, perdent l'étiquette « @package Arfooo ».

**Nuage de tags**
- Une recherche tapée avec des signes (« +mot* ») créait un second tag « mot », entouré d'espaces. Les signes ne laissent plus d'espace au bord ni d'espace double, et une recherche faite seulement de signes ne crée aucun tag.
- Migration 036 : les tags déjà enregistrés sont remis au propre. Deux tags devenus identiques sont réunis et leurs nombres de recherches s'additionnent.

**Réécriture, étape 5**
- Les passages encore repris d'Arfooo sont réécrits fichier par fichier, sans changement de comportement. Fait : le modèle des fiches (models/SiteModel.php), les listes de fiches (models/SiteListModel.php) l'accès aux données (core/Model.php, core/Criteria.php, core/Database.php), puis les contrôleurs des fiches publiques, de l'espace webmaster et des comptes, des fiches et des catégories de l'administration, le modèle des catégories, la vue, le contrôleur de base, l'enregistrement de base, les droits d'accès, et les modèles des paiements, des publicités, des champs supplémentaires, des mots-clés, des comptes, des avis, des tags, des photos et de la recherche, ainsi que la lettre d'information et les flux RSS. Les listes des formulaires et les outils de bannissement, recopiés dans trois contrôleurs, n'existent plus qu'une fois.
- Un numéro de page illisible passé à une liste donne la première page, au lieu d'une erreur PHP.
- Gabarits de l'administration et de la modération : les lignes de formulaire, les sections et les listes de scripts de 50 gabarits passent par quatre gabarits communs (includes/row.tpl, sectionTop.tpl, sectionBottom.tpl, headScripts.tpl), et 29 tableaux de liste par deux autres (includes/listTop.tpl, listBottom.tpl). Les écrans ne changent pas.

**Drapeaux : liste des pays refaite**
- Les pays proposés pour le drapeau d'une fiche ou d'une catégorie portent leur nom en français ou en anglais selon la langue de la page, et sont triés dans cette langue. La liste d'Arfooo n'existait qu'en anglais, avec des libellés faux (« Russian », « Serbian », les deux Congo confondus). 247 pays, un par image de drapeau ; le fichier config/flags.php disparaît.

**E-mails : envoi par un serveur SMTP, échecs signalés**
- Réglages > E-mails : l'annuaire peut envoyer ses e-mails par un serveur SMTP, celui de votre boîte ou d'un service d'envoi, en STARTTLS ou en SSL, avec vérification du certificat. La fonction mail() de l'hébergement reste le mode de départ. Beaucoup de serveurs n'ont aucun programme d'envoi : mail() y échoue sans rien dire.
- Bouton « Enregistrer et envoyer un e-mail d'essai » : l'écran dit si le serveur d'envoi a accepté le message. Sinon il donne la raison, telle que le serveur la formule. Le dernier refus reste affiché tant qu'aucun envoi n'a réussi.
- L'essai d'un texte d'e-mail dit lui aussi s'il est parti. Sans aucune fiche dans l'annuaire, il l'explique au lieu de ne rien faire.
- Formulaires de contact : quand l'e-mail ne part pas, le visiteur est prévenu. Il lisait « Votre message a bien été envoyé » dans tous les cas.
- Adresse d'expédition réglable (vide : celle du compte administrateur). Le mot de passe SMTP n'est jamais réaffiché.
- Mot de passe oublié : l'annuaire envoie un lien pour choisir un nouveau mot de passe, valable une heure et une seule fois, au lieu d'un mot de passe en clair. L'ancien procédé changeait le mot de passe dès la demande : n'importe qui pouvait changer celui d'un autre en tapant son adresse, et si l'e-mail ne partait pas le compte restait fermé, administrateur compris. Rien ne change plus tant que la personne n'a pas ouvert son lien. La base ne garde que l'empreinte du lien. Une demande par compte toutes les deux minutes. Vaut pour les webmasters, les modérateurs et les administrateurs ; 10 caractères au moins.
- L'e-mail du mot de passe oublié demandé depuis l'administration ou la modération partait avec un sujet non traduit.
- Migration 034 : réglages de l'envoi. Migration 035 : nouveau type dans la table des vérifications.
- Tâches de fond : l'état (en cours, en pause, terminée) s'affiche dans la langue de l'administration, il restait en anglais. Le bouton « Résumer » devient « Reprendre ».
- Essayé contre un serveur SMTP local dans huit situations (compte, port fermé, serveur inconnu, certificat non reconnu) et, pour le chiffrement, jusqu'à l'identification auprès de smtp.gmail.com sur les ports 587 et 465.

**MySQL 8**
- Vérifié sur MySQL 8.4.13 en mode strict, à côté de MariaDB 10.4 avec les mêmes données : installation neuve en français et en anglais (39 tables, aucune ligne refusée), visite de 465 pages, 41 opérations d'écriture. Mêmes pages et mêmes résultats sur les deux serveurs, journal d'erreurs vide.
- Base d'un ancien annuaire mise à jour sur MySQL 8 : les tables de 2010 suivies des 33 mises à jour passent sans erreur et donnent la même structure que l'installation neuve. La mise à jour 001 nomme maintenant la règle de comparaison des trois tables de géographie (utf8mb4_general_ci) ; sans cela, MySQL 8 leur donnait sa règle par défaut, différente de celle des autres tables.
- Listes de fiches : entre deux fiches à égalité, l'ordre dépendait du serveur de base de données (la liste Référents de l'administration ne sortait pas dans le même ordre sur MariaDB et sur MySQL 8). Le numéro de la fiche départage maintenant, dans cette liste et dans le tri par défaut des catégories, des mots-clés et de la recherche.

**Protection anti-spam**
- Fin du captcha image d'Arfooo (4 caractères, sans version audio). Les six formulaires publics sont protégés sans rien demander au visiteur : champ piège, délai minimal de 3 secondes signé avec une clé propre à chaque annuaire, et Cloudflare Turnstile en mode invisible quand l'administrateur saisit ses clés.
- Nouvelle page Configurations > Protection anti-spam : état des protections, instructions pas à pas pour Cloudflare, contrôle de la clé secrète auprès de Cloudflare à l'enregistrement, essai en direct de la clé publique.
- Une clé secrète refusée par Cloudflare, ou Cloudflare injoignable, ne bloque jamais les visiteurs : le champ piège et le délai restent en place.
- Adresses e-mail jetables refusées à l'inscription, à la proposition d'un site et dans les formulaires de contact (liste disposable-email-domains, 9 971 domaines), avec une liste d'exceptions.
- Quand Turnstile est actif, la page Conditions d'utilisation cite l'avenant de confidentialité de Cloudflare, comme Cloudflare le demande pour le mode invisible.
- Mot de passe oublié : le contrôle anti-robot passe avant la recherche du compte, pour qu'un robot ne puisse pas tester quelles adresses sont inscrites.
- Migration 028 : nouveaux réglages, anciens réglages du captcha et table `captchacodes` supprimés.
- Turnstile essayé dans un navigateur avec les clés d'essai que Cloudflare publie, sur le formulaire de contact : jeton accepté (le message part), navigateur refusé par Cloudflare et jeton refusé (le message est bloqué, avec son explication), clé secrète fausse (le message part, comme prévu).

**Assistant d'installation**
- Installation abandonnée en route : si le navigateur est fermé après la création des tables et avant celle du compte, l'assistant reprend à la création du compte quand vous le rouvrez. Avant, il répondait « déjà installé » alors que l'annuaire n'avait aucun administrateur. Une fois le compte créé, il refuse de nouveau toute réinstallation.
- Création des tables échouée en route : les tables posées par cet essai sont retirées, et seulement elles. Le nouvel essai repart d'une base propre, au lieu de répondre « cette base contient déjà un annuaire ».
- Installateur en un fichier (installer.php) : un fichier .htaccess déjà présent dans le dossier n'est plus écrasé. Vos réglages restent en tête, les règles de Super Arfooo viennent à la suite, et une copie de votre fichier est gardée à côté (.htaccess.avant-super-arfooo). L'écran vous le dit.
- Refait dans la famille de l'administration : bandeau de la marque avec la version, suivi des six étapes, une carte par écran, mode sombre selon l'appareil, mise en page pour téléphone.
- Étape 1 : la réécriture des adresses est testée pour de vrai sur le serveur (Apache ou nginx) et la bonne option est cochée ; le changement de langue recharge l'écran.
- Étape 2 : vérification sans rien modifier (les dossiers ne sont plus passés en droits 777), extensions indispensables et recommandées séparées, GD avec WebP et curl contrôlés, erreur corrigée sur la ligne save/. La page phpinfo publique de l'ancien assistant est retirée.
- Étape 3 et 4 : erreurs de connexion ou de nom de base expliquées sur le formulaire, valeurs gardées ; préfixe contrôlé ; base déjà occupée par un annuaire refusée ; config/db.php écrit seulement quand tout a réussi ; résumé au lieu de la liste des tables.
- Étape 5 et 6 : identifiant, e-mail et mot de passe (10 caractères au moins) contrôlés dans le navigateur et sur le serveur ; compte créé une seule fois ; liste de fin avec le bouton qui supprime le dossier install/ et la ligne de la tâche planifiée à copier.
- L'assistant refuse de réinstaller un annuaire en service (config/db.php présent).
- Textes revus : plus de lien vers la documentation d'Arfooo 2.0.3, nombre réel de catégories de départ, plus d'affirmation invérifiable sur l'ancien projet.
- installer.php reprend le même bandeau.
- La base est créée d'un coup dans son état final : 39 tables, au lieu des tables d'Arfooo de 2010 suivies de 33 mises à jour rejouées une à une. Sur l'essai, la création passe de 5,7 à 1,7 seconde, et la base obtenue est identique à l'ancienne. Les mises à jour ajoutées après cette image s'appliquent ensuite comme avant.
- Le choix « adresses lisibles ou classiques » de l'étape 1 est enregistré. L'assistant écrivait toujours « lisibles » : sur un serveur sans réécriture d'adresses, tous les liens de l'annuaire neuf menaient à une page introuvable.
- Deux annuaires peuvent partager une base avec deux préfixes, ce que l'assistant conseille quand le préfixe est pris. Le deuxième échouait à la création des tables de géographie.
- Une ligne de départ refusée par le serveur arrête l'installation avec son message, au lieu de passer sous silence.

**Erreurs et sécurité**
- Un avertissement PHP né dans un gabarit (une valeur absente au moment de l'affichage) n'arrête plus la page : il est noté dans save/error.html et la page s'affiche. Avant, le visiteur voyait « Une erreur est survenue » à la place de toute la page. Dans le code qui décide et qui enregistre, un avertissement arrête toujours la page.
- Textes de l'administration et de la modération restés en anglais dans un annuaire en français : « Manage criteria », « Name of categorie », « Delete Image », « Waiting sites », et le type « autre » des problèmes signalés. Ils sont traduits. Le message « erreur serveur » des formulaires existe aussi en anglais.
- Nouveau contrôle avant publication, `php bin/check-release.php` : syntaxe de tous les fichiers PHP, mêmes textes en français et en anglais, textes appelés par les gabarits, accord entre l'installation neuve et les mises à jour de la base.
- Une requête refusée par la base de données n'est plus affichée au visiteur (l'ancien code montrait la requête, avec les noms des tables et des colonnes).
- Le détail des erreurs est masqué par défaut : le visiteur voit un message neutre, le détail est noté dans save/error.html. Migration 029 : le réglage est désactivé sur les annuaires existants, où Arfooo l'activait à l'installation. Il se réactive dans Configurations > Cache & optimisation le temps d'un dépannage.
- Les erreurs fatales et les exceptions non interceptées passent par le même traitement, au lieu de l'affichage brut de PHP.
- Le journal des erreurs échappe l'adresse, la page d'origine et le message, qui peuvent contenir ce qu'a tapé le visiteur.
- Mode débogage de la base : les requêtes vont dans le journal PHP, plus dans la page.

**Accès à la base de données réécrit (requêtes préparées)**
- core/Database.php, core/Criteria.php et core/Model.php réécrits : chaque valeur passée à une Criteria, à un INSERT ou à un UPDATE part en requête préparée, à part du texte de la requête. Les noms des méthodes ne changent pas.
- Les requêtes écrites à la main avec des valeurs tapées (recherche, adresse et ville, vérification des adresses proposées, motifs de correction et de refus, mots-clés, publicités, champs supplémentaires, statistiques, IndexNow) passent aussi en requêtes préparées, avec Criteria::addRaw() ou le dernier argument de sqlQuery() et sqlGetAll().
- Les résultats gardent exactement leur forme : chaque valeur en texte, nombres écrits comme MariaDB les écrit (contrôlé sous MariaDB 10.4 et 11.8).
- Plus de variable globale pour la connexion : Database::getInstance()->getLink().
- Autocomplétion des villes réparée : elle appelait une fonction inexistante et tombait en erreur à chaque frappe.

**Cœur entièrement réécrit**
- Tous les fichiers de core/ et core.php sont réécrits (lancement des pages, contrôleurs, routage des adresses, session, cache, enregistrements, traductions, chargement des classes, gestion des erreurs). Les noms des méthodes ne changent pas ; les adresses des fiches et des catégories restent exactement les mêmes (contrôlé sur 5 326 textes).
- Erreurs : une simple remarque ou une annonce de fonction obsolète est notée une fois dans le journal, sans arrêter la page (une nouvelle version de PHP qui en ajoutait une dans une bibliothèque faisait tomber des pages entières) ; les erreurs fatales sont notées elles aussi ; journal limité à 2 Mo (l'ancien devient save/error.old.html).
- Adresse d'action sans le paramètre attendu (/admin/category/edit sans numéro) : page « introuvable » au lieu d'une erreur.
- Cache écrit en deux temps (fichier temporaire puis renommage) : plus de lecture d'un fichier à moitié écrit quand deux visiteurs arrivent en même temps ; fichier abîmé ignoré ; identifiant limité au dossier cache/.
- Déconnexion : le cookie de session est supprimé avec son vrai chemin (il restait pour un annuaire installé dans un sous-dossier).
- Une classe inconnue ne fait plus planter le chargement automatique (class_exists() renvoie false).
- Enregistrements : un champ ne compte comme modifié que si sa valeur change vraiment (le passage de null à une chaîne vide était ignoré).
- Libellés de publicité de l'administration : « topnotes » devient « top notes » (la fonction qui sépare les mots ne marchait pas).
- utf8_substr() utilise mb_substr (l'ancienne expression échouait au-delà de 65 535 caractères).

**Demandes forgées depuis un autre site (CSRF) et cookies**
- Une demande venue d'un autre site est traitée comme celle d'un visiteur non connecté : toute demande pour l'administration et la modération, les envois de formulaire et les suppressions pour l'espace webmaster. Origine lue dans l'en-tête Sec-Fetch-Site fourni par le navigateur, adresse d'origine (Referer) pour les navigateurs anciens. Avant, une page piégée qui masquait son adresse pouvait faire lancer à un administrateur connecté une suppression par un simple lien.
- Les liens des e-mails vers l'espace webmaster continuent de fonctionner.
- Cookie de session et cookie « se souvenir de moi » : HttpOnly, SameSite=Lax, Secure en HTTPS ; identifiant de session inventé par un tiers refusé. Chemin du cookie corrigé pour un annuaire en http.

**Carte Google de la fiche**
- L'adresse et le titre d'une fiche ne peuvent plus sortir du JavaScript de la carte : un webmaster qui tapait `</script><script>...` dans son adresse faisait exécuter son code à chaque visiteur de la fiche (carte activée).
- Script de Google appelé en HTTPS (bloqué par les navigateurs en http sur un annuaire en HTTPS) et clé d'API encodée ; lancement de la carte compatible avec jQuery 3 (l'ancien `$(window).load()` s'arrêtait en erreur).

**Plan OpenStreetMap à la place de Google Maps**
- La fiche affiche un plan OpenStreetMap, sans clé ni facturation (Configurations > Pages détails des sites). Le plan n'est chargé depuis openstreetmap.org que si le visiteur clique sur « Afficher le plan » : aucune donnée n'est envoyée avant ce clic, et la page reste aussi rapide.
- Coordonnées de l'adresse recherchées une fois par fiche auprès de Nominatim (service de recherche d'OpenStreetMap), après l'envoi de la page au visiteur, au plus une demande par seconde pour tout l'annuaire. En attendant, ou si l'adresse est introuvable, le plan se centre sur la ville de la fiche.
- Adresse modifiée (rue, code postal, ville, pays, ville de la liste) : les coordonnées sont effacées et recherchées à nouveau.
- Données structurées : coordonnées précises de l'adresse quand elles sont connues (même plan désactivé), sinon celles de la ville, et lien du plan (hasMap). Code postal de la fiche au lieu du code principal de la ville choisie dans la liste (75001 pour tout Paris) ; pays en code ISO (FR) quand la fiche le connaît.
- « Voir sur le plan » dans la page Modifier la fiche de l'administration et de la modération (le lien de la modération menait à l'administration, interdite aux modérateurs).
- Migration 030 : colonne geocodedAt ; réglages googleMapApiKey et googleMapZoom supprimés. components/GoogleMap.php retiré (son service de géocodage était fermé, son script appelé en http et lancé d'une façon refusée par jQuery 3).

**Émojis et caractères rares acceptés (utf8mb4)**
- Migration 031 : tables de l'annuaire converties en utf8mb4 (règle de comparaison utf8mb4_general_ci, la même qu'avant). Un émoji tapé par un webmaster devenait « ???? », ou faisait échouer l'enregistrement sur une base en mode strict. Les index trop longs pour utf8mb4 (adresse des fiches, référence des paiements) portent sur le début du texte. Contrôlé sous MariaDB 10.4 et 11.8 : données et recherche plein texte identiques.
- Connexion à la base en utf8mb4 (config/main.php), sauvegardes comprises.

**Domaines des fiches refusées**
- Une adresse dont le domaine a déjà une fiche refusée définitivement est de nouveau refusée à l'inscription : l'ancien contrôle cherchait la fiche numéro 0 et ne trouvait jamais rien. Le domaine est reconnu en http comme en https, avec ou sans www ; la fiche elle-même n'est pas comptée, et l'administrateur garde la main.
- AppRouter::getHostNameFromUrl() : une adresse https sans nom de domaine n'est plus acceptée (condition sans parenthèses).

**Pages introuvables de l'administration et de la modération**
- Une page de modification qui vise un élément supprimé ou inexistant (catégorie, mot-clé, tag, message, forfait, publicité, compte, carte d'une fiche) affiche « Cet élément n'existe pas ou plus » avec un bouton de retour, au lieu d'une erreur.
- La page « introuvable » de l'administration n'existait pas (erreur à chaque fois) et celle de la modération se résumait à « 404 Not found ».

**Modèles, vues et contrôleurs publics réécrits**
- Les modèles (41 fichiers), les vues et les contrôleurs des pages publiques et de l'espace webmaster sont réécrits, avec les mêmes noms de méthodes. Chaque lot a été comparé à l'ancien code sur une visite de 465 pages et des essais d'écriture : seules changent les corrections ci-dessous.
- Mot de passe du webmaster : le formulaire demande le mot de passe actuel, affiche le résultat et garde la session ouverte. L'ancien ne demandait rien, n'affichait rien et déconnectait le webmaster à la page suivante. Les cookies « se souvenir de moi » des autres appareils cessent de valoir.
- Un webmaster ne peut plus lire la fiche d'un autre (adresse IP et e-mail compris) par /webmaster/getWebsiteData. L'action n'était appelée nulle part : elle est retirée.
- Une fiche modifiée sans aucun mot-clé perd ses anciens mots-clés. Ils restaient.
- Cache des fiches activé (Configurations) : une fiche lue dans le cache tombait en erreur dès la deuxième visite. La note de qualité, les horaires et le PageRank sont maintenant recalculés à chaque affichage.
- Clics vers un site : le compteur des statistiques avance de nouveau. Le premier clic de chaque visiteur tombait en erreur sur une table supprimée par la migration 020.
- Recherche avec un numéro de page qui n'est pas un nombre : page de résultats au lieu d'une erreur. Le classement par note n'affiche plus tel quel ce qui suit le chiffre dans l'adresse (« 5abc/5 »).
- Catégorie retenue pour le formulaire d'inscription : le cookie vaut pour tout l'annuaire. Il ne valait que pour le dossier de la catégorie, et le formulaire ne le voyait jamais.
- Offres : un prix de 1 000 € ou plus s'écrit à la française.
- Codes de confirmation par e-mail tirés par random_bytes (ils étaient prévisibles). JSON envoyé aux scripts avec < > & ' " échappés.
- Fichier joint d'un champ supplémentaire cherché pour la seule fiche enregistrée : il pouvait reprendre celui d'un autre site.
- Recherche : les signes + - " ( ) ~ * comptent comme des espaces, ce que voulait l'ancien code. La recherche d'une expression exacte entre guillemets, qui marchait par accident, ne marche plus.
- Page d'une fiche avec ses propres publicités, avis disparu, photo d'une fiche supprimée : plus d'erreur. Nuage de tags : les mots de la recherche Google au lieu du mot « s ».
- Taille, optimisation et sauvegarde de la base limitées aux tables du préfixe. Dossiers des gabarits compilés en 0755 au lieu de 0777.
- Lettre d'information : protection anti-robot et adresses jetables refusées. Signalement d'une fiche : type contrôlé, description de 2 000 caractères au plus. Photos : nombre maximal contrôlé avant l'enregistrement, fichiers d'un envoi refusé effacés.

**Administration et modération réécrites**
- Les contrôleurs de l'administration et de la modération sont réécrits, avec les mêmes noms de méthodes, puis leurs gabarits : menus décrits en données, haut de page commun, réglages généraux affichés par une boucle au lieu de 119 lignes de tableau, formulaires communs à la création et à la modification. Chaque lot a été comparé à l'ancien code sur une visite de 465 pages et sur des captures d'écran de toutes les pages : l'apparence ne change pas, seules changent les corrections ci-dessous.
- Mot de passe d'un administrateur ou d'un modérateur : le formulaire demande le mot de passe actuel, affiche le résultat et garde la session ouverte. Celui de l'administration changeait le mot de passe de tous les administrateurs à la fois.
- Comptes : le rôle est vérifié avant une modification ou une suppression, un administrateur ne peut plus supprimer son propre compte, un identifiant déjà pris est refusé.
- Un modérateur ne modifie plus une fiche déjà publiée : la modération se limite aux fiches en attente.
- Fiche modifiée depuis la modération : les photos se rattachent à la fiche (erreur avant), l'image va dans uploads/images_thumbs en WebP. Elle était écrite à la racine du site sous le nom « 1 ».
- Modération, page « Modifier le site » : un champ supplémentaire de type adresse ou fichier n'y figurait pas, et sa valeur disparaissait à l'enregistrement. Le formulaire reprend tous les types de champs, comme celui de l'administration.
- Modération : le bouton qui envoie une image pour la fiche fonctionne (il appelait l'administration, interdite aux modérateurs) et les libellés des boutons d'image se traduisent. Les liens et le bouton « Supprimer » qui menaient à l'administration ne s'affichent plus que pour un administrateur. Le choix du mode d'affichage de la description, jamais enregistré, est retiré.
- Connexion à la modération : un message annonce l'adresse e-mail ou le mot de passe refusé. La page se rechargeait sans rien dire.
- File d'attente de l'administration : les boutons qui ajoutent une variable au message fonctionnent (ils appelaient une fonction qui n'existait pas). Dans la liste des messages types, la ligne « Sélectionner » ne se répète plus avant chaque message.
- Le message affiché après l'enregistrement d'une fiche est traduit. Il sortait en anglais.
- Catégories supplémentaires d'une fiche : le choix « aucune » n'enregistre plus de catégorie 0, et une catégorie se retire.
- Réglages : le formulaire général ne peut plus écraser les réglages internes, ceux du moteur de recherche n'acceptent que des nombres, le thème choisi doit exister dans templates/.
- Adresse IP bannie vide ou mal écrite refusée, mot-clé vide refusé.
- Plus d'erreur sur une adresse dont le numéro de page n'est pas un nombre (tags, avis, webmasters, catégories, fiches bannies), ni sur une tâche de fond inconnue.
- Informations sur le système : la version de la base de données est lue sur le serveur. La page affichait « 5.0.44 » sur tous les annuaires.
- Connexion à l'administration : le message d'un identifiant ou d'un mot de passe refusé se traduit (il restait en français dans l'administration en anglais). Les pages « Mot de passe oublié » de l'administration et de la modération s'adaptent à l'écran d'un téléphone, comme les pages de connexion.
- Aperçu d'un thème : retour à l'accueil de l'annuaire par une redirection, sans script.
- Infobulle des adresses avec catégories parentes affichée en entier (un guillemet la coupait). Libellé « Activer la publicité » des catégories prédéfinies en français.
- Ménage : 57 images d'Arfooo qui ne servaient plus, une feuille de style et 78 règles CSS sans usage supprimées.
- Feuilles de style de l'administration et de la modération : 232 déclarations qu'une règle plus loin, de même sélecteur, redéfinissait de toute façon sont retirées (de 2 767 à 2 639 lignes, et de 1 988 à 1 877). Styles calculés identiques sur 147 écrans, en grand écran et sur téléphone.

**E-mails, tâches de fond et envoi de fichiers réécrits**
- Tâches de fond (lettre d'information, vignettes, liens retour, réponse des sites) : pour lancer une tâche, l'annuaire s'appelle lui-même à son adresse réelle, HTTPS et port compris. Il s'appelait toujours en http sur le port 80 : sur un site qui renvoie le http vers le HTTPS, aucune tâche ne démarrait.
- Le lancement d'une tâche exige un jeton tiré au hasard. Les adresses /admin/task/start et /admin/task/nextStart répondaient à n'importe qui.
- Une tâche longue garde sa liste dans la base : « Vider le cache » ne l'interrompt plus. En pause, l'état est relu toutes les deux secondes au lieu d'une boucle sans repos. Une tâche arrêtée n'envoie plus l'e-mail « terminé ».
- E-mails : le titre d'une fiche, sa description et le message d'un visiteur sont échappés dans le corps du message. Un webmaster pouvait glisser ses propres liens dans l'e-mail reçu par l'administrateur.
- Formulaires de contact : l'expéditeur est l'annuaire, et la réponse part vers l'adresse du visiteur. Envoyé au nom du visiteur, le message à l'administrateur pouvait être refusé par les messageries qui contrôlent l'expéditeur.
- Adresses contrôlées avant d'entrer dans les en-têtes, corps encodé en base64. Les variables sont remplacées dans le sujet des messages de validation, de refus et de bannissement, et dans le message de contact, qui finissait par « [name of directory] ».
- Lettre d'information envoyée à un fichier d'adresses : les lignes qui ne sont pas des adresses sont écartées.
- Envoi de fichiers : tout ce qu'un serveur peut exécuter est refusé (phtml, phar, cgi... l'ancienne liste s'arrêtait à php, php4 et php5), nom tiré par random_bytes, dossiers créés en 0755.
- Menus déroulants des catégories : une catégorie nommée « 0 » garde le séparateur devant ses sous-catégories.

**Scripts des pages réécrits**
- Formulaires publics (contact, signalement, inscription, mot de passe oublié, lettre d'information, photo) : un outil commun remplace le même bloc recopié dans six fichiers.
- Page Contact : le format de l'adresse e-mail est contrôlé avant l'envoi. Seule sa présence l'était.
- Connexion à l'espace webmaster : un champ vide est signalé dans la page. Le contrôle visait un formulaire qui avait changé de nom et ne s'appliquait plus.
- Clic vers un site : le comptage part en arrière-plan sans retenir le navigateur. L'ancien appel bloquait la page jusqu'à la réponse du serveur.
- Formulaire d'une fiche (inscription, modification par le webmaster, l'administration ou un modérateur) : outils de saisie, de photos et de mots-clés réécrits. Les champs supplémentaires d'une catégorie ne sont plus demandés deux fois au serveur à chaque changement.
- Administration et modération : un clic de souris sur « Ok », « Oui » ou « Annuler » d'une fenêtre de message fonctionne. Le voile gris passait au-dessus de la fenêtre, et seul le clavier répondait.
- Envoi d'une photo sans réponse lisible du serveur : un message l'annonce, au lieu d'une erreur muette.
- Scripts de l'administration et de la modération réécrits : catégories, champs supplémentaires, avis, publicités, tags, mots-clés, tâches de fond, file d'attente.
- File d'attente : l'arrivée d'une nouvelle fiche ne fait plus perdre la raison ou l'e-mail en cours de frappe, et les boutons de la fiche ajoutée fonctionnent. L'ancien script réécrivait toute la liste.
- Modifier une catégorie : la case « dans le moteur de recherche » d'un champ affiche et masque son cadre. Le script s'arrêtait sur une erreur à l'ouverture de la page.
- Infobulles des champs (le petit « i ») : elles s'affichent. Leur mise en service n'était appelée nulle part.
- Tâche de fond qui ne peut pas démarrer : un message le dit, au lieu d'une attente sans fin.
- Tag enregistré : le message attend la réponse du serveur. Options d'un champ ajoutées en lot : une ligne vide ne crée plus d'option vide.
- Connexion à l'administration et à la modération : le curseur se place dans le premier champ sans script.
- Sept scripts qui n'étaient plus appelés ou ne faisaient plus rien sont supprimés, ainsi que l'outil des catégories en cascade, qu'aucune page n'utilisait plus.

**Thème public réécrit**
- Pages de listes (catégorie, recherche, mot-clé, tag, classements, nouveautés, toutes les catégories), mots-clés par initiale et menus : gabarits réécrits autour d'un haut de page commun. L'apparence ne change pas.
- Clic vers un site : il est compté sur toutes les pages. La page d'un tag ne chargeait pas les réglages dont le script de comptage avait besoin.
- Titre d'une recherche par mots et par lieu : « pain, Paris » au lieu de « pain , Paris ».
- Formulaires et fenêtres (contact, lettre d'information, connexion et création de compte, changement de mot de passe, signalement d'une fiche, message au webmaster, mot de passe oublié, texte d'une photo), pages de confirmation, espace webmaster, choix de l'offre, paiement, conditions d'utilisation et pagination : gabarits réécrits autour de lignes de formulaire communes. L'apparence ne change pas.
- Pages Contact, Lettre d'information et Connexion : jQuery UI et sa feuille de style ne sont plus chargés, ces pages ne s'en servaient plus. Cela fait environ 280 Ko de moins à télécharger par page, avant compression.
- Libellés des formulaires reliés à leur champ : un clic sur le libellé place le curseur dans le champ, et un lecteur d'écran annonce le libellé.
- Fenêtres (contact, signalement, avis, photo, mot de passe oublié) : le serveur demande aux moteurs de recherche de ne pas les indexer par un en-tête. Avant, trois d'entre elles le demandaient par une balise dans leur propre code, et les deux autres ne demandaient rien.
- Pages Contact et Lettre d'information : une balise fermante en trop laissait une ligne vide d'un point au-dessus du pied de page.
- Message au webmaster : le script anti-robot n'est plus chargé deux fois.
- Encodage de la page déclaré dès la première ligne de l'en-tête.
- Réglages servis aux scripts de toutes les pages : ils partent avec le type d'un script. Avant, ils partaient comme une page HTML, ce qu'un navigateur refuse d'exécuter quand le serveur lui interdit de deviner le type d'un fichier (en-tête nosniff). Leurs valeurs passent par JSON : un guillemet dans une traduction ne casse plus les scripts. Douze textes qu'aucun script n'utilisait plus et une table de réécriture d'adresses jamais remplie sont retirés.
- Fiche d'un site : haut de page et affichage des champs supplémentaires réécrits. jQuery UI, sa feuille de style et un module de 2007 ne sont plus chargés : environ 280 Ko de moins par fiche, avant compression.
- Champs supplémentaires d'une catégorie, dans le formulaire d'inscription et dans la recherche avancée : gabarits réécrits.
- Clic vers un site depuis sa fiche : l'adresse de comptage est écrite dans la page, comme sur les listes.
- Formulaire d'inscription d'un site, qui sert aussi au webmaster pour modifier sa fiche : gabarit réécrit avec les lignes de formulaire communes. L'apparence ne change pas. jQuery UI et sa feuille de style n'y sont plus chargés : environ 280 Ko de moins, avant compression.
- Feuilles de style du thème : 60 règles et 11 déclarations qu'aucun élément ne pouvait plus recevoir sont retirées, soit environ 500 lignes et 9 Ko. L'affichage ne change pas.
- Textes de l'annuaire, de l'administration et de la modération : 252 textes qu'aucune page n'affichait plus sont retirés, en français et en anglais (anciens codes de sécurité à recopier, contrôle du contenu dupliqué, anciennes pages de paiement).
- Textes du thème public réécrits, en français et en anglais : titres et descriptions des pages, messages, libellés des formulaires. La description d'une page ne répète plus son titre.
- Vingt textes qui s'affichaient en anglais sur un annuaire en français sont traduits : boutons des fenêtres de l'administration (OK, Oui, Annuler), messages d'enregistrement, message du mot de passe oublié et objet de son e-mail.
- Textes de la modération réécrits, en français et en anglais. Le jargon est remplacé : « thumbs » devient « capture du site », et « ascreen » est dit en clair, c'est l'image ascreen.jpg que le site fournit lui-même. Le titre de la page de connexion ne dit plus « Arfooo Annuaire ».
- Textes de l'administration réécrits, en français et en anglais : réglages, catégories, fiches, publicité, offres payantes, sauvegardes, comptes. Les explications disent ce que fait chaque réglage, et le vocabulaire est le même partout : fiche, capture, référents, offre, thème. Ce que l'ancien texte appelait « critère » dans les offres payantes s'appelle maintenant « offre ».
- Assistant d'installation : un annuaire neuf reçoit ses messages de départ dans sa langue. Avant, un annuaire français partait avec 14 e-mails en anglais, et ses conditions d'utilisation contenaient un texte d'essai (« dddd »). Le texte d'accueil et les conditions de départ disent où les remplacer dans l'administration. Les annuaires déjà installés gardent leurs textes.
- La documentation d'Arfooo 2.0.3, qui datait de 2010 et ne décrivait plus le script, est retirée du dépôt.
- Deux fichiers qui ne servaient à rien sont retirés : une note sur un système de traduction qui n'existe pas dans le code, et un gabarit d'erreur qu'aucune page n'appelait.
- Licences des composants tiers : le tableau de LICENSE.md est complété (jQuery Form, Live Query, TableDnD, AjaxUpload, charCounter, thème de jQuery UI) et ses versions sont celles que chaque bibliothèque déclare dans ses fichiers.

**Lecture des sites par l'annuaire (titre et description, lien retour, réponse du site, flux RSS)**
- Seuls les serveurs publics sont lus. Chaque nom est résolu et refusé s'il désigne le réseau interne du serveur (127.0.0.1, 10.x, 192.168.x, 169.254.169.254...), puis la connexion part vers l'adresse contrôlée, redirection par redirection. Avant, la recherche du titre d'un site, ouverte aux visiteurs sans compte, lisait une adresse interne pour peu qu'elle soit écrite autrement (http://localhost./, http://2130706433/) ou atteinte par une redirection.
- Flux RSS affiché sur la fiche : même protection.
- Lien retour trouvé sur une page en http (l'ancien contrôle exigeait https sans le dire), après une redirection, et écrit en http, en https ou en //, avec ou sans www. Une page en nofollow se reconnaît à sa balise robots : n'importe quelle balise meta qui contenait le mot comptait.
- Contrôle « le site doit répondre » : code final après les redirections, HTTP/2 accepté. La plupart des sites en HTTPS étaient refusés.
- Pages lues jusqu'à 5 Mo, pas au-delà.

**Images en WebP**
- Photos envoyées en JPEG ou en PNG converties en WebP, transparence gardée ; les GIF restent tels quels. Sur l'essai, une photo de 30 Ko est passée à 4,7 Ko.
- Migration 033 : les images déjà en ligne sont converties (photos et leurs réductions, images des catégories). Elle supprime les originaux JPEG et PNG après conversion : sauvegardez le dossier uploads/ avant de la lancer.

**Cases d'ouverture de la fiche**
- « Ouvert aux partenariats » (l'ancienne case « Je suis à la recherche de partenaires »), « Ouvert aux articles invités » et « Site internet bientôt à vendre », dans le formulaire du webmaster, l'administration et la modération (migration 032).
- La fiche affiche les cases cochées et retrouve son lien « Contacter le webmaster », perdu pendant la modernisation. Le formulaire de contact ne sert qu'aux fiches publiées qui cochent au moins une case.
- Sur une fiche publiée, les cases s'enregistrent tout de suite au lieu d'attendre la modération.

## 1.0.0-beta (17 novembre 2026)

Première version publique de Super Arfooo, construite sur la remise à niveau de février 2026.

**Webmasters et modération**
- Comptes webmasters : suivi des fiches, modifications à vie, chaque modification repasse par la modération.
- Demande de correction au lieu du refus, avec la raison et un lien pour modifier. Refus définitif motivé, qui bloque le domaine.
- Validation automatique par offre et par créneau horaire, avec une file « à relire » dans l'administration.
- Contrôle de la description pour le modérateur : longueur, texte copié ailleurs.

**Installation et mises à jour**
- Installateur en un seul fichier (`installer.php`) : code de propriété écrit à côté de lui, vérification de l'hébergement, téléchargement, signature contrôlée, puis assistant habituel. Il s'efface ensuite. Le zip complet reste disponible.
- Mise à jour en un clic dans Système : sauvegarde de la base et des fichiers remplacés, paquet signé (Ed25519) et contrôlé, retour aux fichiers d'origine si la copie échoue, migrations appliquées.
- `php bin/build-release.php` fabrique le zip, le fichier de version signé et l'installateur.
- Liaison facultative à un compte Super Webmaster (assistant ou Système > Compte Super Webmaster) : PageRank des fiches, liste publique des annuaires, thèmes et plugins. Le PageRank n'est plus demandé sans compte relié.
- Titre et description d'un annuaire neuf dans la langue choisie, au lieu de « Arfooo directory title ». Bandeau de nouvelle version qui renvoie vers la page Version, et non plus vers l'ancien site d'Arfooo.

**Catégories**
- 2 215 catégories de départ sur trois niveaux (30 familles, 265 sous-catégories, 1 920 activités), en français et en anglais, avec mots de détection et codes NAF 2025. Case à cocher dans l'installateur, page « Catégories de départ » dans l'administration pour un annuaire existant (rien n'est supprimé ni renommé), et `php bin/import-categories.php` en ligne de commande.
- Catégorie trouvée d'après l'adresse du site, en tête du formulaire d'inscription : la meilleure est choisie dans les listes, deux ou trois autres sont proposées. Le SIRET (code NAF, ancienne nomenclature convertie en NAF 2025) confirme ou corrige ce choix.
- Mots de détection et codes NAF modifiables dans chaque catégorie. Test de la détection sur n'importe quel site depuis l'administration.
- Les pages de blocage anti-robots et les pages d'erreur ne sont plus prises pour l'accueil du site (titre « Just a moment... » recopié dans la fiche).
- La page « Toutes les catégories » montre les familles et sous-catégories, et les activités seulement quand elles ont des fiches.
- Titre, H1 et description propres à chaque catégorie, tirés de modèles traduits (« Plombiers & dépannage plomberie : annuaire de référencement SEO ») quand l'administrateur n'a rien saisi. Une catégorie sans fiche affiche une invitation à s'inscrire, reste hors de Google et hors du plan du site. La description d'une catégorie n'est plus copiée de la première fiche qu'elle contient.

**Fiches**
- Logo, capture d'écran du site (Chrome ou Chromium sur le serveur), SIRET vérifié sur l'annuaire officiel des entreprises, horaires d'ouverture, fondateur.
- Jusqu'à trois liens vers des pages intérieures selon la longueur de la description. Liens suivis pour tout le monde.
- Score de qualité sur des critères affichés, données structurées, adresse canonique et Open Graph.
- PageRank sur 10 calculé par Super Webmaster (graphe des liens de Common Crawl), mis à jour une fois par mois, désactivable.
- Statistiques de chaque fiche, badge et avis vérifiés.

**Référencement**
- Plan du site construit à la demande (`/sitemap.xml`, index et fichiers de 40 000 fiches au plus), avec la date de dernière modification de chaque fiche. Plus de génération à la main.
- Catégories vides retirées du plan et marquées « noindex ».
- `robots.txt` automatique, avec l'adresse du plan et le bon chemin quand l'annuaire est dans un sous-dossier.
- IndexNow (Bing, Yandex, Seznam, Naver), coupé par défaut, jamais déclenché depuis une adresse locale.

**Offres et paiement**
- Offres Privilège, VIP et Pro, aux prix choisis dans l'administration. Elles achètent la rapidité et la mise en avant, jamais le lien.
- Paiement par PayPal et par carte avec Stripe, en mode test par défaut. Accord de non-remboursement obligatoire avant paiement, remboursement possible depuis l'administration.
- Conditions d'utilisation qui décrivent l'examen des fiches et les offres payantes.

**Apparence**
- Nouveau site public : en-tête, accueil, listes, thème clair et thème sombre.
- Page Apparence : six thèmes prêts à l'emploi avec aperçu (Classique, Maître Fou, Ardoise, Atelier, Lagon, Nuit), puis retouches : couleur, police, arrondis, style d'en-tête (clair, bande sombre, couleur d'accent), mode par défaut (clair, sombre ou celui de l'appareil), logo, illustrations, styles personnalisés.
- Thèmes enfants : un thème peut ne remplacer qu'un gabarit et hériter du reste.
- Administration et modération redessinées dans la famille du site : papier chaud, encre, un accent, panneaux à un filet, menu de section repliable sur téléphone. En-tête au nom de Super Arfooo, avec la version installée.

**Installation et mises à jour**
- Installation neuve complète, vérifiée sur une copie propre. L'assistant exige PHP 8.2 et les extensions mysqli, mbstring et GD.
- Mise à jour de la base d'un clic (Système > Mise à jour de la base), avec sauvegarde automatique avant. En ligne de commande : `php bin/migrate.php`.
- Annonce des nouvelles versions dans l'administration, désactivable.
- Avis d'installation facultatif à Super Webmaster (adresse, version et date seulement). Plus aucun appel vers les anciens serveurs d'Arfooo.

**Compatibilité et sécurité**
- Testé sous PHP 8.2.12 et 8.5.12.
- HTML Purifier 4.19.1 : l'ancienne version (2010) plantait sous PHP 8 dès qu'une description était en HTML.
- Sauvegarde et restauration de la base réparées (apostrophes, accents, ordre des tables).
- Mots de passe hachés de façon sûre, jeton sur les formulaires sensibles de l'administration.
- Dossiers sensibles fermés au navigateur, aucun script exécutable dans `uploads/`.
- Retirés : Allopass (le service a fermé), MagpieRSS (remplacé), le PageRank de Google (arrêté en 2016), la lecture des résultats de recherche Google, le détecteur de copie par Google (service fermé), les interrupteurs de l'administration qui ne commandaient plus rien, les scripts de test à la racine.

## 3.0.0-beta (10 février 2026), sous le nom Arfooo Legacy

Première remise à niveau, restée interne.
- Compatibilité PHP 8.2, fonctions retirées de PHP remplacées.
- Installation en français ou en anglais selon le navigateur, boutons Retour à chaque étape.
- Images au format WebP.
- jQuery 1.4.3 remplacé par jQuery 3.7.1, jQuery UI par la 1.13.3 (mars 2026).

## 2.0.3 (2010)

Dernière version d'Arfooo, par Guillaume Hocine et Adrian Galewski.
