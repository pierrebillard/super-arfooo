# Licence de Super Arfooo

Super Arfooo est diffusé sous la licence **Creative Commons Attribution 4.0 International** (CC BY 4.0).

Texte du contrat : https://creativecommons.org/licenses/by/4.0/legalcode.fr

## D'où vient le code

Super Arfooo est tiré d'**Arfooo 2.0.3**, le script d'annuaire écrit de 2007 à 2010 par Guillaume Hocine et Adrian Galewski, diffusé sous la licence Creative Commons Paternité 2.0 France (CC BY 2.0 FR).

En 2026, Super Webmaster a réécrit ce qui porte une logique : le cœur, les modèles, les contrôleurs, les gabarits, les scripts, les phrases des textes. Il reste d'Arfooo les noms (méthodes, réglages, colonnes de la base, classes CSS) avec les lignes qu'ils imposent, des libellés d'un à cinq mots, des déclarations dans les feuilles de style et le fichier `config/main.php`. Les noms sont gardés exprès : un annuaire Arfooo existant passe à Super Arfooo sans perdre ses données.

Ces éléments restent sous la licence d'Arfooo.

Texte du contrat : https://creativecommons.org/licenses/by/2.0/fr/legalcode
Copie intégrale en français : [licence/licence-fr.txt](licence/licence-fr.txt)

## Les auteurs

- **Super Arfooo** (depuis 2026) : Super Webmaster, https://super-webmaster.com/. Les changements sont décrits dans [CHANGELOG.md](CHANGELOG.md).
- **Arfooo 2.0.3** (2007 à 2010) : Guillaume Hocine et Adrian Galewski.

## Ce que la licence permet

Vous pouvez utiliser Super Arfooo, y compris pour un annuaire commercial, le copier, le modifier et redistribuer votre version, gratuitement ou non.

En échange, deux obligations :

1. **Citer les auteurs.** Indiquez que votre version est tirée de Super Arfooo, de Super Webmaster, et qu'il est lui-même tiré d'Arfooo, de Guillaume Hocine et Adrian Galewski. Dites aussi si vous avez modifié le script. Le pied de page du site cite déjà les auteurs : « Propulsé par Super Arfooo, script sous licence Creative Commons BY 4.0, de Super Webmaster. Basé sur Arfooo, de Guillaume Hocine et Adrian Galewski. » Si vous le changez, gardez ces deux informations ailleurs, aussi visibles.
2. **Citer la licence.** Toute copie que vous diffusez doit inclure ce fichier, ou les adresses des deux contrats ci-dessus, sans y ajouter de condition qui restreigne les droits qu'ils donnent.

Le logiciel est fourni tel quel, sans garantie (article 5 de la CC BY 4.0, articles 5 et 6 de la CC BY 2.0 France).

## Les noms

La licence couvre le code, pas les noms. « Super Webmaster » est une marque déposée. Vous pouvez dire que votre annuaire fonctionne avec Super Arfooo ; ne présentez pas votre version modifiée comme une version officielle de Super Webmaster.

## Composants tiers

Ces composants sont livrés avec Super Arfooo et gardent leur propre licence. Elle est rappelée dans leur dossier, ou en tête de leur fichier quand ils tiennent en un seul.

| Composant | Version | Licence | Emplacement |
|---|---|---|---|
| HTML Purifier | 4.19.1 | LGPL 2.1 ou ultérieure | `components/htmlpurifier/` |
| Template Lite | 2.10 | LGPL 2.1 ou ultérieure | `components/template_lite/` |
| PHP UTF-8 | 0.3 | LGPL 2.1 | `components/phputf8/` |
| TinyMCE | 3.3rc1 | LGPL 2.1 | `javascript/tiny_mce/` |
| jQuery | 3.7.1 | MIT | `javascript/jquery/jquery.js` |
| jQuery UI | 1.13.3 | MIT | `javascript/jquery/jquery-ui.js` |
| Thème de jQuery UI (feuille de style) | 1.8.6 | MIT ou GPL 2 | `templates/arfooo/jquery/theme/ui.all.css` |
| jQuery Form | 4.3.0 | MIT ou LGPL 2.1 ou ultérieure | `javascript/jquery/jquery.form.js` |
| jQuery Validation | 1.7 | MIT ou GPL | `javascript/jquery/jquery-validate/` |
| jQuery Star Rating | 3.12 | MIT ou GPL | `javascript/jquery/jquery-rating/` |
| Colorbox | 1.3.14 | MIT | `javascript/jquery/colorbox/` |
| Live Query | 1.0.2 | MIT ou GPL | `javascript/jquery/jquery.livequery.js` |
| TableDnD | 0.5 | celle de jQuery à sa sortie (MIT ou GPL) | `javascript/jquery/jquery.tablednd.js` |
| AjaxUpload | | MIT | `javascript/jquery/jquery.ajaxUpload.js` |
| charCounter | | MIT | `javascript/jquery/jquery.charCounter.js` |

## Données des catégories de départ

Les catégories de départ (`database/taxonomy/categories.json`) sont une arborescence propre à Super Arfooo, écrite à partir de trois sources ouvertes, et diffusée sous la même licence que le script :

- **IAB Tech Lab Content Taxonomy 3.1**, sous licence Creative Commons Attribution 3.0 (https://creativecommons.org/licenses/by/3.0/) : https://iabtechlab.com/standards/content-taxonomy/
- **Nomenclature d'activités française NAF 2025** de l'INSEE, et sa table de correspondance avec la NAF rév. 2 (`database/taxonomy/naf-rev2-vers-2025.json`), sous Licence Ouverte Etalab 2.0 : https://www.insee.fr/
- **Répertoire opérationnel des métiers et des emplois (ROME 4.0)** de France Travail, sous Licence Ouverte Etalab 2.0 : https://www.francetravail.org/opendata/

Les noms, les regroupements et les mots de détection sont ceux de Super Arfooo ; les codes NAF viennent de l'INSEE.

## Carte de France

Les tracés de la carte (`database/geo/france-regions.json` et `database/geo/france-departments.json`) viennent des contours **Admin Express de l'IGN** (édition 2018), sous Licence Ouverte Etalab 2.0, convertis par le projet france-geojson : https://github.com/gregoiredavid/france-geojson

Super Arfooo les a simplifiés et mis en page, avec les régions d'outre-mer en encarts.

## Liste des adresses e-mail jetables

`database/disposable-email-domains.txt` reprend la liste du projet **disposable-email-domains**, versée au domaine public (CC0 1.0 Universal) : https://github.com/disposable-email-domains/disposable-email-domains

## In English

Super Arfooo is released under the Creative Commons Attribution 4.0 International licence (https://creativecommons.org/licenses/by/4.0/). It is based on Arfooo 2.0.3 by Guillaume Hocine and Adrian Galewski, released under the Creative Commons Attribution 2.0 France licence (https://creativecommons.org/licenses/by/2.0/fr/). Super Webmaster rewrote the logic in 2026; what remains of Arfooo (names of methods, settings, database columns and CSS classes with the lines they require, short labels, style sheet declarations and `config/main.php`) stays under the Arfooo licence. You may use, modify and redistribute Super Arfooo, commercially or not, as long as you credit Super Arfooo (Super Webmaster) and Arfooo (Guillaume Hocine and Adrian Galewski), say whether you changed it, and include this file or the addresses of both licences. Third-party components listed above keep their own licences. The starter categories are based on the IAB Tech Lab Content Taxonomy 3.1 (CC BY 3.0), the INSEE NAF 2025 classification and the France Travail ROME 4.0 (Licence Ouverte Etalab 2.0). The map of France is drawn from the IGN Admin Express outlines (Licence Ouverte Etalab 2.0), via the france-geojson project. The disposable email domain list comes from the disposable-email-domains project (CC0 1.0). "Super Webmaster" is a registered trademark; the licence does not grant rights to it.
