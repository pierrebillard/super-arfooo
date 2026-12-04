<?php
/**
 * Super Arfooo - administration : guides, blog et articles invités (Annuaire > Guides, Blog, Articles invités)
 *
 * Écrit en novembre 2026 pour les guides. Une page : titre, adresse (slug), chapô, description pour les moteurs,
 * texte mis en forme avec l'éditeur, image et auteur facultatifs. Elle naît en brouillon ; publiée, elle s'affiche
 * sur sa propre adresse, dans la liste de sa sorte, le pied de page et le plan du site (controllers/GuideController.php).
 * Version 1.6.0 : la sorte (kind) choisit l'adresse publique : /guides/<slug>.html, /blog/<slug>/ ou
 * /articles/<slug>/. Un article invité porte en plus le nom et le site du partenaire, et une note interne jamais
 * affichée (plateforme, numéro de commande, prix). Jusqu'à trois images envoyées avec le formulaire sont ajoutées à
 * la fin du texte, pour être placées ensuite avec l'éditeur.
 * Les envois passent par un formulaire avec le jeton de l'administration (validAdminPost). Un envoi refusé
 * réaffiche le formulaire avec ce qui a été tapé : un long texte n'est jamais perdu.
 */

class Admin_GuideController extends AppController
{
    /** Images envoyées avec le texte (champs contentImage1 à contentImage3) */
    const CONTENT_IMAGES = 3;

    /** Textes de l'administration propres à chaque sorte (admin/languages/fr.php) */
    const LABELS = array(
        'guide' => array('h1' => 'guideIndex_h1', 'desc' => 'guideIndex_desc', 'add' => 'guideIndex_add',
            'view' => 'guideIndex_view', 'empty' => 'guideIndex_empty', 'add_h1' => 'guideAdd_h1', 'edit_h1' => 'guideEdit_h1',
            'active_label' => 'guide_active_label', 'back' => 'guide_back', 'col' => 'guide_col_guide',
            'menu' => 'menuLeftIndex_manage_guides', 'button_add' => 'guide_button_add', 'view_published' => 'guide_view_published'),
        'blog' => array('h1' => 'blogAdmin_h1', 'desc' => 'blogAdmin_desc', 'add' => 'blogAdmin_add',
            'view' => 'blogAdmin_view', 'empty' => 'blogAdmin_empty', 'add_h1' => 'blogAdmin_add_h1', 'edit_h1' => 'blogAdmin_edit_h1',
            'active_label' => 'blogAdmin_active_label', 'back' => 'blogAdmin_back', 'col' => 'blogAdmin_col',
            'menu' => 'menuLeftIndex_manage_blog', 'button_add' => 'blogAdmin_button_add', 'view_published' => 'blogAdmin_view_published'),
        'article' => array('h1' => 'articleAdmin_h1', 'desc' => 'articleAdmin_desc', 'add' => 'articleAdmin_add',
            'view' => 'articleAdmin_view', 'empty' => 'articleAdmin_empty', 'add_h1' => 'articleAdmin_add_h1', 'edit_h1' => 'articleAdmin_edit_h1',
            'active_label' => 'articleAdmin_active_label', 'back' => 'articleAdmin_back', 'col' => 'articleAdmin_col',
            'menu' => 'menuLeftIndex_manage_articles', 'button_add' => 'articleAdmin_button_add', 'view_published' => 'articleAdmin_view_published'),
    );

    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Liste d'une sorte de pages, brouillons compris (/admin/guide, /admin/guide/index/blog, /admin/guide/index/article) */
    function indexAction($kind = 'guide')
    {
        $kind = GuideModel::kind($kind);
        $guides = array();
        foreach ($this->guide->getAllForAdmin($kind) as $g) {
            $g['publishDay'] = !empty($g['publishDate']) ? date("d/m/Y", strtotime($g['publishDate'])) : "";
            $g['updateDay'] = !empty($g['updateDate']) ? date("d/m/Y", strtotime($g['updateDate'])) : "";
            $g['language'] = GuideModel::languageOf($g);
            $g['url'] = GuideModel::pageUrl($kind, $g['slug'], $g['language']);
            $guides[] = $g;
        }
        $this->setKind($kind);
        $this->set("guides", $guides);
        $this->set("showLanguages", Lang::isMultilingual());
        $this->set("token", $this->adminFormToken());
        $this->set("notice", (string) ($_GET['notice'] ?? ''));
    }

    /** Formulaire d'une nouvelle page de la sorte demandée (/admin/guide/add, /admin/guide/add/blog...) */
    function addAction($kind = 'guide')
    {
        $this->showForm(array('kind' => GuideModel::kind($kind), 'title' => '', 'slug' => '', 'metaDescription' => '', 'intro' => '',
            'content' => '', 'imageSrc' => '', 'authorName' => '', 'partnerName' => '', 'partnerUrl' => '', 'internalNote' => '',
            'active' => 0, 'publishDay' => '', 'position' => 0, 'language' => Lang::default(), 'translationOf' => 0), 0, '');
    }

    function editAction($guideId)
    {
        $guide = $this->guide->findByPk((int) $guideId);
        if (empty($guide)) {
            return $this->return404();
        }
        $form = $guide->toArray();
        $form['kind'] = GuideModel::kind($form['kind'] ?? 'guide');
        $form['language'] = GuideModel::languageOf($form);
        $form['translationOf'] = (int) ($form['translationOf'] ?? 0);
        $form['publishDay'] = !empty($form['publishDate']) ? substr($form['publishDate'], 0, 10) : '';
        $this->showForm($form, (int) $guideId, (string) ($_GET['notice'] ?? ''), $guide->slug);
    }

    function saveNewAction()
    {
        $kind = GuideModel::kind($this->request->kind);
        $data = $this->readForm(0, $kind);
        if (is_string($data)) {
            return $this->showForm($this->postedForm($kind), 0, $data);
        }
        $now = date("Y-m-d H:i:s");
        $data['kind'] = $kind;
        $data['createDate'] = $now;
        $data['updateDate'] = $now;
        $this->guide->insert($data);
        $this->redirect($this->moduleLink("edit/" . (int) $this->guide->getLastInsertId()) . "?notice=added");
    }

    function saveEditAction($guideId)
    {
        $guideId = (int) $guideId;
        $guide = $this->guide->findByPk($guideId);
        if (empty($guide)) {
            return $this->return404();
        }
        $kind = GuideModel::kind($guide->kind);
        $data = $this->readForm($guideId, $kind, $guide->publishDate);
        if (is_string($data)) {
            return $this->showForm($this->postedForm($kind), $guideId, $data, $guide->slug);
        }
        $data['updateDate'] = date("Y-m-d H:i:s");
        $this->guide->updateByPk($data, $guideId);
        $this->redirect($this->moduleLink("edit/" . $guideId) . "?notice=saved");
    }

    function deleteAction($guideId)
    {
        $guide = $this->guide->findByPk((int) $guideId);
        $kind = $guide ? GuideModel::kind($guide->kind) : 'guide';
        if ($guide && $this->validAdminPost()) {
            $this->guide->delByPk((int) $guideId);
            // Ses traductions deviennent des pages d'origine (plus de hreflang vers une page disparue)
            if ($this->guide->hasLanguageColumn()) {
                $this->guide->update(array("translationOf" => null), (new Criteria())->add("translationOf", (int) $guideId));
            }
            $this->redirect($this->listLink($kind) . "?notice=deleted");
        }
        $this->redirect($this->listLink($kind) . "?notice=token");
    }

    /** Publier ou repasser en brouillon d'un clic, depuis la liste ; la date de publication est posée la première fois */
    function toggleAction($guideId)
    {
        $guide = $this->validAdminPost() ? $this->guide->findByPk((int) $guideId) : false;
        if (!$guide) {
            $this->redirect($this->moduleLink() . "?notice=token");
        }
        $data = array("active" => $guide->active ? 0 : 1);
        if (!$guide->active && empty($guide->publishDate)) {
            $data["publishDate"] = date("Y-m-d H:i:s");
        }
        $this->guide->updateByPk($data, (int) $guideId);
        $this->redirect($this->listLink(GuideModel::kind($guide->kind)) . "?notice=" . ($guide->active ? "unpublished" : "published"));
    }

    /** Adresse de la liste d'une sorte dans l'administration */
    private function listLink($kind)
    {
        return $kind === 'guide' ? $this->moduleLink() : $this->moduleLink("index/" . $kind);
    }

    /** Sorte affichée, ses textes et ses adresses, pour les gabarits */
    private function setKind($kind)
    {
        $labels = array();
        foreach (self::LABELS[$kind] as $name => $key) {
            $labels[$name] = _t($key);
        }
        $this->set("kind", $kind);
        $this->set("labels", $labels);
        $this->set("listUrl", $this->listLink($kind));
        $this->set("addUrl", $kind === 'guide' ? $this->moduleLink("add") : $this->moduleLink("add/" . $kind));
        $this->set("sectionUrl", GuideModel::listUrl($kind));
    }

    /** Formulaire (ajout ou modification) avec ses valeurs, un nouveau jeton et l'avis éventuel ; $savedSlug : adresse enregistrée */
    private function showForm(array $form, $guideId, $notice, $savedSlug = '')
    {
        $kind = GuideModel::kind($form['kind'] ?? 'guide');
        $this->viewFile = "edit";
        $this->setKind($kind);
        $this->set("form", $form);
        $this->set("guideId", (int) $guideId);
        $this->set("token", $this->adminFormToken());
        $this->set("notice", $notice);
        // Début et fin de l'adresse publique, affichés autour du champ (https://annuaire.fr/blog/ ... /),
        // et adresse de la page enregistrée pour le lien « Voir en ligne » (sous le préfixe de la langue de la page)
        $lang =Lang::isActive((string) ($form['language'] ?? '')) ? (string) $form['language'] : Lang::default();
        $parts = explode("slugxyz", $this->siteOrigin() . GuideModel::pageUrl($kind, "slugxyz", $lang), 2);
        $this->set("slugPrefix", $parts[0]);
        $this->set("slugSuffix", $parts[1] ?? "");
        $this->set("guideUrl", $savedSlug !== '' ? GuideModel::pageUrl($kind, $savedSlug, $lang) : "");
        $this->set("contentImages", range(1, self::CONTENT_IMAGES));
        // Langue de la page et page dont elle est la traduction (1.7.0) : pages d'origine de la même sorte
        $languages = array();
        foreach (Lang::active() as $code) {
            $languages[$code] = Lang::name($code);
        }
        $this->set("guideLanguages", $languages);
        $this->set("showLanguages", Lang::isMultilingual() && $this->guide->hasLanguageColumn());
        $this->set("translationChoices", $this->translationChoices($kind, (int) $guideId));
    }

    /** Pages d'origine de la même sorte (elles-mêmes pas des traductions) qu'une page peut traduire : id => « titre (fr) » */
    private function translationChoices($kind, $guideId)
    {
        $choices = array();
        if (!$this->guide->hasLanguageColumn()) {
            return $choices;
        }
        foreach ($this->guide->getAllForAdmin($kind) as $g) {
            if ((int) $g['guideId'] !== $guideId && empty($g['translationOf'])) {
                $choices[(int) $g['guideId']] = $g['title'] . ' (' . GuideModel::languageOf($g) . ')';
            }
        }
        return $choices;
    }

    /** Champs tels qu'ils ont été envoyés, pour réafficher le formulaire après un refus */
    private function postedForm($kind)
    {
        return array(
            'kind' => $kind,
            'title' => (string) $this->request->title,
            'slug' => (string) $this->request->slug,
            'metaDescription' => (string) $this->request->metaDescription,
            'intro' => (string) $this->request->intro,
            'content' => (string) $this->request->content,
            'imageSrc' => (string) $this->request->imageSrc,
            'authorName' => (string) $this->request->authorName,
            'partnerName' => (string) $this->request->partnerName,
            'partnerUrl' => (string) $this->request->partnerUrl,
            'internalNote' => (string) $this->request->internalNote,
            'active' => $this->request->active ? 1 : 0,
            'publishDay' => (string) $this->request->publishDay,
            'position' => (int) $this->request->position,
            'language' => Lang::clean((string) $this->request->language),
            'translationOf' => (int) $this->request->translationOf,
        );
    }

    /**
     * Champs du formulaire, vérifiés ; une chaîne en cas d'erreur (clé de l'avis à afficher)
     * @param string|null $currentPublishDate date de publication enregistrée (modification)
     * @return array|string
     */
    private function readForm($guideId, $kind, $currentPublishDate = null)
    {
        if (!$this->validAdminPost()) {
            return "token";
        }
        $line = function ($value) {
            return trim(preg_replace('/\s+/u', ' ', (string) $value));
        };
        $title = $line($this->request->title);
        if ($title === '' || mb_strlen($title) > 160) {
            return "title";
        }
        // Adresse : celle tapée, sinon le titre, ramenés tous deux à des minuscules sans accents et des tirets
        $slug = trim((string) $this->request->slug);
        $slug = trim(NameTool::strToAscii($slug !== '' ? $slug : $title), "-");
        if ($slug === '' || !preg_match(GuideModel::SLUG_PATTERN, $slug)) {
            return "slug";
        }
        if ($this->guide->slugTaken($slug, $guideId)) {
            return "slug_taken";
        }
        $content = HtmlFilter::getArticleHtml((string) $this->request->content);
        // Images envoyées pour le texte : rangées avec les images des guides (JPEG et PNG convertis en WebP),
        // puis ajoutées à la fin du texte, dans l'ordre des champs
        $added = '';
        for ($i = 1; $i <= self::CONTENT_IMAGES; $i++) {
            $src = AdminImageUpload::save("contentImage" . $i, "guides", true);
            if ($src === false) {
                return "image_file";
            }
            if ($src !== '') {
                $size = self::localImageSize($src);
                $added .= '<p><img src="' . htmlspecialchars($src, ENT_QUOTES) . '" alt=""'
                    . ($size ? ' width="' . $size[0] . '" height="' . $size[1] . '"' : '') . ' /></p>';
            }
        }
        if ($added !== '') {
            $content = HtmlFilter::getArticleHtml($content . $added);
        }
        if (trim(strip_tags($content, '<img>')) === '') {
            return "content";
        }
        $image = trim((string) $this->request->imageSrc);
        if ($image !== '') {
            $image = self::normalizeUrl($image, true);
            if ($image === '') {
                return "image";
            }
        }
        // Image envoyée depuis l'ordinateur : elle remplace l'adresse saisie (JPEG et PNG convertis en WebP)
        $uploaded = AdminImageUpload::save("imageFile", "guides", true);
        if ($uploaded === false) {
            return "image_file";
        }
        if ($uploaded !== '') {
            $image = $uploaded;
        }
        // Article invité : le nom et le site du partenaire sont obligatoires ; la note reste interne
        $partnerName = $partnerUrl = $internalNote = '';
        if ($kind === 'article') {
            $partnerName = mb_substr($line($this->request->partnerName), 0, 100);
            if ($partnerName === '') {
                return "partner_name";
            }
            $partnerUrl = self::normalizeUrl(trim((string) $this->request->partnerUrl), false);
            if ($partnerUrl === '') {
                return "partner_url";
            }
            $internalNote = mb_substr($line($this->request->internalNote), 0, 255);
        }
        $active = $this->request->active ? 1 : 0;
        // Date de publication : celle choisie (l'heure enregistrée est gardée si le jour ne change pas), sinon
        // celle déjà posée, sinon maintenant au moment de publier
        $publishDate = !empty($currentPublishDate) ? $currentPublishDate : null;
        $day = trim((string) $this->request->publishDay);
        if ($day !== '') {
            $parsed = DateTime::createFromFormat('!Y-m-d', $day);
            if (!$parsed || $parsed->format('Y-m-d') !== $day) {
                return "date";
            }
            if ($publishDate === null || substr($publishDate, 0, 10) !== $day) {
                $publishDate = $day . ($day === date('Y-m-d') ? date(' H:i:s') : ' 08:00:00');
            }
        } elseif ($active) {
            $publishDate = $publishDate ?: date("Y-m-d H:i:s");
        }
        // Langue de la page (une langue active) et page d'origine dont elle est la traduction (1.7.0) : une page
        // d'origine de la même sorte, dans une autre langue ; la traduction d'une traduction renvoie à son origine
        $language = array();
        if ($this->guide->hasLanguageColumn()) {
            $lang = Lang::clean((string) $this->request->language);
            $lang = Lang::isActive($lang) ? $lang : Lang::default();
            $origin = (int) $this->request->translationOf;
            if ($origin > 0) {
                $source = $this->guide->findByPk($origin);
                if ($source && !empty($source->translationOf)) {
                    $source = $this->guide->findByPk((int) $source->translationOf);
                }
                if (!$source || (int) $source->guideId === (int) $guideId || GuideModel::kind($source->kind) !== $kind) {
                    return "translation";
                }
                if (GuideModel::languageOf($source) === $lang) {
                    return "translation_language";
                }
                $origin = (int) $source->guideId;
            }
            $language = array("language" => $lang, "translationOf" => $origin > 0 ? $origin : null);
        }
        return $language + array(
            "title" => $title,
            "slug" => $slug,
            "metaDescription" => mb_substr($line($this->request->metaDescription), 0, 300),
            "intro" => mb_substr($line($this->request->intro), 0, 600),
            "content" => $content,
            "imageSrc" => $image,
            "authorName" => mb_substr($line($this->request->authorName), 0, 100),
            "partnerName" => $partnerName,
            "partnerUrl" => $partnerUrl,
            "internalNote" => $internalNote,
            "active" => $active,
            "publishDate" => $publishDate,
            "position" => max(0, min(65535, (int) $this->request->position)),
        );
    }

    /** Largeur et hauteur d'une image rangée dans l'annuaire, d'après son adresse ; false si illisible */
    private static function localImageSize($src)
    {
        $path = (string) parse_url($src, PHP_URL_PATH);
        $root = (string) parse_url((string) Config::get("siteRootUrl"), PHP_URL_PATH);
        if ($root !== '' && $root !== '/' && strpos($path, rtrim($root, '/') . '/') === 0) {
            $path = substr($path, strlen(rtrim($root, '/')));
        }
        $file = CODE_ROOT_DIR . ltrim($path, '/');
        $size = (strpos($path, '..') === false && is_file($file)) ? @getimagesize($file) : false;
        return $size ? array((int) $size[0], (int) $size[1]) : false;
    }

    /**
     * Adresse : http(s) complète (« https:// » ajouté s'il manque) ; avec $localPath, aussi un chemin sur
     * l'annuaire commençant par « / » (/uploads/guides/photo.jpg). Chaîne vide si elle n'est pas valable.
     */
    private static function normalizeUrl($url, $localPath)
    {
        if ($url === '' || strlen($url) > 255 || preg_match('/[\s"<>]/', $url)) {
            return '';
        }
        if ($url[0] === '/' && substr($url, 0, 2) !== '//') {
            return $localPath ? $url : '';
        }
        if (!preg_match('#^https?://#i', $url)) {
            $url = "https://" . ltrim($url, "/");
        }
        $host = parse_url($url, PHP_URL_HOST);
        if (!filter_var($url, FILTER_VALIDATE_URL) || !$host || strpos($host, ".") === false || strlen($url) > 255) {
            return '';
        }
        return $url;
    }
}
