<?php
/**
 * Super Arfooo - administration : partenaires (Annuaire > Partenaires)
 *
 * Écrit en novembre 2026. Les annuairistes inscrivent leur annuaire chez d'autres, qui demandent souvent un lien
 * retour : ils les rangent ici, avec les sites amis. La page publique /partenaires.html et le lien du pied de page
 * n'apparaissent qu'avec au moins un partenaire visible (controllers/PartnerController.php).
 * Les envois passent par un formulaire avec le jeton de l'administration (validAdminPost).
 * Texte du lien, adresse et présentation sont facultatifs (1.2.0) : il faut seulement un texte ou une image.
 */

class Admin_PartnerController extends AppController
{
    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Liste, avec le formulaire d'ajout */
    function indexAction()
    {
        $this->set("partners", $this->partner->getAllForAdmin());
        $this->set("token", $this->adminFormToken());
        $this->set("notice", (string) ($_GET['notice'] ?? ''));
        $this->set("partnersDisplay", PartnerModel::display());
        $this->set("form", array('name' => '', 'url' => '', 'description' => '', 'imageSrc' => '', 'nofollow' => 0,
            'active' => 1, 'position' => $this->nextPosition()));
    }

    function editAction($partnerId)
    {
        $partner = $this->partner->findByPk((int) $partnerId);
        if (empty($partner)) {
            return $this->return404();
        }
        $this->set("form", $partner->toArray());
        $this->set("partnerId", (int) $partnerId);
        $this->set("token", $this->adminFormToken());
        $this->set("notice", (string) ($_GET['notice'] ?? ''));
    }

    /** Emplacement des partenaires sur le site public : page dédiée, accueil, ou les deux */
    function saveDisplayAction()
    {
        $value = (string) $this->request->partnersDisplay;
        if (!$this->validAdminPost() || !in_array($value, array("page", "home", "both"), true)) {
            $this->redirect($this->moduleLink() . "?notice=token");
        }
        $this->setting->set("partnersDisplay", $value);
        Cacher::getInstance()->clean("tag", array("setting"));
        $this->redirect($this->moduleLink() . "?notice=display_saved");
    }

    function saveNewAction()
    {
        if (!$this->validAdminPost()) {
            $this->redirect($this->moduleLink() . "?notice=token");
        }
        $data = $this->readForm();
        if (is_string($data)) {
            $this->redirect($this->moduleLink() . "?notice=" . $data);
        }
        $data['createDate'] = date("Y-m-d H:i:s");
        $this->partner->insert($data);
        $this->redirect($this->moduleLink() . "?notice=added");
    }

    function saveEditAction($partnerId)
    {
        $partnerId = (int) $partnerId;
        if (!$this->validAdminPost() || !$this->partner->findByPk($partnerId)) {
            $this->redirect($this->moduleLink() . "?notice=token");
        }
        $data = $this->readForm();
        if (is_string($data)) {
            $this->redirect($this->moduleLink("edit/" . $partnerId) . "?notice=" . $data);
        }
        $this->partner->updateByPk($data, $partnerId);
        $this->redirect($this->moduleLink() . "?notice=saved");
    }

    function deleteAction($partnerId)
    {
        if ($this->validAdminPost()) {
            $this->partner->delByPk((int) $partnerId);
            $this->redirect($this->moduleLink() . "?notice=deleted");
        }
        $this->redirect($this->moduleLink() . "?notice=token");
    }

    /** Afficher ou masquer d'un clic, depuis la liste */
    function toggleAction($partnerId)
    {
        $partner = $this->validAdminPost() ? $this->partner->findByPk((int) $partnerId) : false;
        if ($partner) {
            $this->partner->updateByPk(array("active" => $partner->active ? 0 : 1), (int) $partnerId);
        }
        $this->redirect($this->moduleLink());
    }

    /**
     * Champs du formulaire, vérifiés ; une chaîne en cas d'erreur (clé de l'avis à afficher)
     * @return array|string
     */
    private function readForm()
    {
        // Texte, adresse et présentation sont facultatifs : une bannière seule s'affiche seule, sans lien si l'adresse
        // manque. Il faut seulement un texte ou une image, sinon le partenaire n'aurait rien à montrer.
        $name = trim(preg_replace('/\s+/u', ' ', (string) $this->request->name));
        $rawUrl = trim((string) $this->request->url);
        $url = self::normalizeUrl($rawUrl);
        $image = trim((string) $this->request->imageSrc);
        if (mb_strlen($name) > 100) {
            return "name";
        }
        if ($rawUrl !== '' && $url === '') {
            return "url";
        }
        if ($image !== '' && !self::isLocalPath($image)) {
            $image = self::normalizeUrl($image);
            if ($image === '') {
                return "image";
            }
        }
        // Bannière envoyée depuis l'ordinateur : elle remplace l'adresse saisie (fichier gardé tel quel, GIF animé compris)
        $uploaded = AdminImageUpload::save("imageFile", "partenaires", false);
        if ($uploaded === false) {
            return "image_file";
        }
        if ($uploaded !== '') {
            $image = $uploaded;
        }
        if ($name === '' && $image === '') {
            return "empty";
        }
        $description = trim(preg_replace('/\s+/u', ' ', (string) $this->request->description));
        return array(
            "name" => $name,
            "url" => $url,
            "description" => mb_substr($description, 0, 300),
            "imageSrc" => $image,
            "nofollow" => $this->request->nofollow ? 1 : 0,
            "active" => $this->request->active ? 1 : 0,
            "position" => max(0, min(65535, (int) $this->request->position)),
        );
    }

    /** Chemin d'un fichier de l'annuaire (/uploads/...), sans espace ni guillemet */
    private static function isLocalPath($path)
    {
        return strlen($path) <= 255 && $path[0] === '/' && substr($path, 0, 2) !== '//' && !preg_match('/[\s"<>]/', $path);
    }

    /** Adresse http(s) complète, « https:// » ajouté s'il manque ; chaîne vide si elle n'est pas valable */
    private static function normalizeUrl($url)
    {
        $url = trim($url);
        if ($url === '') {
            return '';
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

    /** Place proposée pour un nouveau partenaire : après le dernier */
    private function nextPosition()
    {
        $max = 0;
        foreach ($this->partner->getAllForAdmin() as $p) {
            $max = max($max, (int) $p['position']);
        }
        return $max + 10;
    }
}
