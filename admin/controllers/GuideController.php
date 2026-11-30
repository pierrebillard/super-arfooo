<?php
/**
 * Super Arfooo - administration : guides (Annuaire > Guides)
 *
 * Écrit en novembre 2026. Articles de l'annuaire : titre, adresse (slug), chapô, description pour les moteurs,
 * texte mis en forme avec l'éditeur, image et auteur facultatifs. Un guide naît en brouillon ; publié, il
 * s'affiche sur /guides/<slug>.html, dans la liste /guides.html, le pied de page et le plan du site
 * (controllers/GuideController.php).
 * Les envois passent par un formulaire avec le jeton de l'administration (validAdminPost). Un envoi refusé
 * réaffiche le formulaire avec ce qui a été tapé : un long texte n'est jamais perdu.
 */

class Admin_GuideController extends AppController
{
    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Liste des guides, brouillons compris */
    function indexAction()
    {
        $guides = array();
        foreach ($this->guide->getAllForAdmin() as $g) {
            $g['publishDay'] = !empty($g['publishDate']) ? date("d/m/Y", strtotime($g['publishDate'])) : "";
            $g['updateDay'] = !empty($g['updateDate']) ? date("d/m/Y", strtotime($g['updateDate'])) : "";
            $g['url'] = AppRouter::getRewrittedUrl("/guide/show/" . $g['slug']);
            $guides[] = $g;
        }
        $this->set("guides", $guides);
        $this->set("token", $this->adminFormToken());
        $this->set("notice", (string) ($_GET['notice'] ?? ''));
    }

    /** Formulaire d'un nouveau guide */
    function addAction()
    {
        $this->showForm(array('title' => '', 'slug' => '', 'metaDescription' => '', 'intro' => '', 'content' => '',
            'imageSrc' => '', 'authorName' => '', 'active' => 0, 'publishDay' => '', 'position' => 0), 0, '');
    }

    function editAction($guideId)
    {
        $guide = $this->guide->findByPk((int) $guideId);
        if (empty($guide)) {
            return $this->return404();
        }
        $form = $guide->toArray();
        $form['publishDay'] = !empty($form['publishDate']) ? substr($form['publishDate'], 0, 10) : '';
        $this->showForm($form, (int) $guideId, (string) ($_GET['notice'] ?? ''), $guide->slug);
    }

    function saveNewAction()
    {
        $data = $this->readForm(0);
        if (is_string($data)) {
            return $this->showForm($this->postedForm(), 0, $data);
        }
        $now = date("Y-m-d H:i:s");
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
        $data = $this->readForm($guideId, $guide->publishDate);
        if (is_string($data)) {
            return $this->showForm($this->postedForm(), $guideId, $data, $guide->slug);
        }
        $data['updateDate'] = date("Y-m-d H:i:s");
        $this->guide->updateByPk($data, $guideId);
        $this->redirect($this->moduleLink("edit/" . $guideId) . "?notice=saved");
    }

    function deleteAction($guideId)
    {
        if ($this->validAdminPost()) {
            $this->guide->delByPk((int) $guideId);
            $this->redirect($this->moduleLink() . "?notice=deleted");
        }
        $this->redirect($this->moduleLink() . "?notice=token");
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
        $this->redirect($this->moduleLink() . "?notice=" . ($guide->active ? "unpublished" : "published"));
    }

    /** Formulaire (ajout ou modification) avec ses valeurs, un nouveau jeton et l'avis éventuel ; $savedSlug : adresse enregistrée */
    private function showForm(array $form, $guideId, $notice, $savedSlug = '')
    {
        $this->viewFile = "edit";
        $this->set("form", $form);
        $this->set("guideId", (int) $guideId);
        $this->set("token", $this->adminFormToken());
        $this->set("notice", $notice);
        // Début et fin de l'adresse publique, affichés autour du champ (https://annuaire.fr/guides/ ... .html),
        // et adresse du guide enregistré pour le lien « Voir le guide »
        $parts = explode("slugxyz", $this->siteOrigin() . AppRouter::getRewrittedUrl("/guide/show/slugxyz"), 2);
        $this->set("slugPrefix", $parts[0]);
        $this->set("slugSuffix", $parts[1] ?? "");
        $this->set("guideUrl", $savedSlug !== '' ? AppRouter::getRewrittedUrl("/guide/show/" . $savedSlug) : "");
    }

    /** Champs tels qu'ils ont été envoyés, pour réafficher le formulaire après un refus */
    private function postedForm()
    {
        return array(
            'title' => (string) $this->request->title,
            'slug' => (string) $this->request->slug,
            'metaDescription' => (string) $this->request->metaDescription,
            'intro' => (string) $this->request->intro,
            'content' => (string) $this->request->content,
            'imageSrc' => (string) $this->request->imageSrc,
            'authorName' => (string) $this->request->authorName,
            'active' => $this->request->active ? 1 : 0,
            'publishDay' => (string) $this->request->publishDay,
            'position' => (int) $this->request->position,
        );
    }

    /**
     * Champs du formulaire, vérifiés ; une chaîne en cas d'erreur (clé de l'avis à afficher)
     * @param string|null $currentPublishDate date de publication enregistrée (modification)
     * @return array|string
     */
    private function readForm($guideId, $currentPublishDate = null)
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
        if (trim(strip_tags($content)) === '') {
            return "content";
        }
        $image = trim((string) $this->request->imageSrc);
        if ($image !== '') {
            $image = self::normalizeImage($image);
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
        return array(
            "title" => $title,
            "slug" => $slug,
            "metaDescription" => mb_substr($line($this->request->metaDescription), 0, 300),
            "intro" => mb_substr($line($this->request->intro), 0, 600),
            "content" => $content,
            "imageSrc" => $image,
            "authorName" => mb_substr($line($this->request->authorName), 0, 100),
            "active" => $active,
            "publishDate" => $publishDate,
            "position" => max(0, min(65535, (int) $this->request->position)),
        );
    }

    /**
     * Image : adresse http(s) complète (« https:// » ajouté s'il manque) ou chemin sur l'annuaire commençant par
     * « / » (/uploads/guides/photo.jpg) ; chaîne vide si elle n'est pas valable
     */
    private static function normalizeImage($url)
    {
        if (strlen($url) > 255 || preg_match('/[\s"<>]/', $url)) {
            return '';
        }
        if ($url[0] === '/' && substr($url, 0, 2) !== '//') {
            return $url;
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
