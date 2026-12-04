<?php
/**
 * Super Arfooo - administration : Traductions (1.7.0)
 *
 * Écrit en décembre 2026. Une langue et une partie à la fois : textes du site public, de l'administration, de la
 * modération (clé, texte de référence, traduction, état), puis les contenus de l'annuaire (catégories, pages et
 * e-mails, réglages, partenaires). Recherche, filtre « non traduites », pourcentage traduit, modification en ligne
 * par pages de 50 lignes. Ajout d'une langue (code ISO 639-1, sans l'activer : elle s'active dans Réglages),
 * export d'un pack de langue (JSON) et import avec aperçu.
 * Textes de l'interface : components/PhraseTranslation.php ; contenus : components/ContentTranslation.php ;
 * packs : components/LanguagePack.php. Envois protégés par le jeton de l'administration (validAdminPost).
 */

class Admin_TranslationController extends AppController
{
    const PER_PAGE = 50;

    /** Parties : textes de l'interface, puis contenus */
    const PARTS = array('site', 'admin', 'moderation', 'category', 'custommessage', 'setting', 'partner');

    /** Clé de session du pack envoyé, en attente de confirmation */
    const PACK_SESSION = 'translationPack';

    function init()
    {
        $this->requireRole("administrator", "/admin/main/login");
    }

    /** Liste des textes d'une langue et d'une partie, avec les formulaires de la page */
    function indexAction()
    {
        $installed = Lang::installed();
        $lang = $this->chosenLanguage(isset($_GET['lang']) ? (string) $_GET['lang'] : '');
        $part = isset($_GET['part']) && in_array($_GET['part'], self::PARTS, true) ? (string) $_GET['part'] : 'site';
        $query = isset($_GET['q']) ? mb_substr(trim((string) $_GET['q']), 0, 100) : '';
        $onlyMissing = !empty($_GET['missing']);
        $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;

        $contentPart = !isset(PhraseTranslation::AREAS[$part]);
        $rows = ($contentPart && $lang === Lang::default()) ? array() : $this->rows($part, $lang);

        // Pourcentage traduit de chaque partie et de l'ensemble (compté une fois, puis gardé en cache)
        $stats = array();
        $done = $total = 0;
        foreach ($this->counts($lang, $part, $rows) as $p => $c) {
            $stats[$p] = array('done' => $c['done'], 'total' => $c['total'],
                'percent' => $c['total'] ? (int) floor($c['done'] * 100 / $c['total']) : 100,
                'label' => _t('translation_part_' . $p), 'url' => $this->listUrl($lang, $p));
            $done += $c['done'];
            $total += $c['total'];
        }

        // Filtres : non traduites, recherche dans la clé, la référence et la traduction
        if ($onlyMissing) {
            $rows = array_values(array_filter($rows, function ($r) {
                return $r['status'] === 'missing';
            }));
        }
        if ($query !== '') {
            $rows = array_values(array_filter($rows, function ($r) use ($query) {
                return mb_stripos($r['label'], $query) !== false || mb_stripos($r['reference'], $query) !== false
                    || mb_stripos($r['value'], $query) !== false;
            }));
        }
        $count = count($rows);
        $pages = max(1, (int) ceil($count / self::PER_PAGE));
        $page = min($page, $pages);
        $rows = array_slice($rows, ($page - 1) * self::PER_PAGE, self::PER_PAGE);
        foreach ($rows as &$row) {
            $row['hash'] = md5(self::normalize($row['value']));
            $row['statusLabel'] = _t('translation_status_' . $row['status']);
            $row['long'] = mb_strlen($row['reference']) > 90 || mb_strlen($row['value']) > 90
                || strpos($row['reference'], "\n") !== false || strpos($row['value'], "\n") !== false;
        }
        unset($row);

        $pageLinks = array();
        for ($n = 1; $n <= $pages; $n++) {
            if ($pages <= 15 || $n === 1 || $n === $pages || abs($n - $page) <= 3) {
                $pageLinks[] = array('n' => $n, 'url' => $this->listUrl($lang, $part, $query, $onlyMissing, $n), 'current' => $n === $page);
            } elseif (end($pageLinks)['n'] !== 0) {
                $pageLinks[] = array('n' => 0, 'url' => '', 'current' => false);
            }
        }

        $languages = array();
        foreach ($installed as $code => $name) {
            $languages[] = array('code' => $code, 'name' => $name, 'active' => Lang::isActive($code),
                'default' => $code === Lang::default(), 'declared' => !is_file(CODE_ROOT_DIR . 'languages/' . $code . '.php'));
        }
        $addable = array();
        foreach (LanguageCodes::NAMES as $code => $name) {
            if (!is_file(CODE_ROOT_DIR . 'languages/' . $code . '.php')) {
                $addable[$code] = $name . ' (' . $code . ')';
            }
        }

        $this->set("languages", $languages);
        $this->set("addableLanguages", $addable);
        $this->set("lang", $lang);
        $this->set("langName", Lang::name($lang));
        $this->set("langIsDefault", $lang === Lang::default());
        $this->set("langIsActive", Lang::isActive($lang));
        $this->set("langDeclared", isset(Lang::declared()[$lang]));
        $this->set("part", $part);
        $this->set("partLabel", _t('translation_part_' . $part));
        $this->set("contentPart", $contentPart);
        $this->set("query", $query);
        $this->set("onlyMissing", $onlyMissing);
        // (pas « page » : includes/pageTop.tpl reçoit déjà un paramètre de ce nom, qui l'écrasait)
        $this->set("listPage", $page);
        $this->set("rows", $rows);
        $this->set("rowCount", $count);
        $this->set("pageLinks", $pages > 1 ? $pageLinks : array());
        $this->set("stats", $stats);
        $this->set("overall", $total ? (int) floor($done * 100 / $total) : 100);
        $this->set("referenceLang", Lang::name($lang === Lang::default() ? 'en' : Lang::default()));
        $this->set("token", $this->adminFormToken());
        $notice = isset($_GET['notice']) ? (string) $_GET['notice'] : '';
        $this->set("notice", preg_match('/^[a-z_]{1,40}$/', $notice) ? $notice : '');
        $this->set("noticeCount", isset($_GET['count']) ? (int) $_GET['count'] : 0);
        $this->set("exportUrl", AppRouter::getRewrittedUrl('/admin/translation/export') . '?lang=' . $lang);
        $this->set("settingsUrl", AppRouter::getRewrittedUrl('/admin/setting'));
        $this->set("formUrl", AppRouter::getRewrittedUrl('/admin/translation'));

        // Pack envoyé, en attente de confirmation : ce que l'import ferait, partie par partie
        $preview = null;
        $pack = $this->pendingPack();
        if ($pack) {
            $preview = array();
            foreach (LanguagePack::import($pack, false, false) as $p => $r) {
                $preview[] = array('label' => _t('translation_part_' . $p)) + $r;
            }
            $this->set("previewCode", $pack['code']);
            $this->set("previewName", $pack['name'] !== '' ? $pack['name'] : LanguageCodes::name($pack['code']));
        }
        $this->set("preview", $preview);
    }

    /** Traductions modifiées sur la page affichée (seules les lignes changées sont écrites) */
    function saveAction()
    {
        $lang = $this->chosenLanguage(isset($_POST['lang']) ? (string) $_POST['lang'] : '');
        $part = isset($_POST['part']) && in_array($_POST['part'], self::PARTS, true) ? (string) $_POST['part'] : 'site';
        $back = $this->listUrl($lang, $part, isset($_POST['q']) ? (string) $_POST['q'] : '', !empty($_POST['missing']),
            isset($_POST['page']) ? (int) $_POST['page'] : 1);
        if (!$this->validAdminPost() || $lang !== (string) ($_POST['lang'] ?? '')) {
            $this->redirect($back . '&notice=token');
        }
        $changed = array();
        foreach (isset($_POST['rows']) && is_array($_POST['rows']) ? $_POST['rows'] : array() as $row) {
            if (!is_array($row) || !isset($row['id'], $row['v'], $row['h']) || !is_string($row['id']) || !is_string($row['v'])) {
                continue;
            }
            if (md5(self::normalize($row['v'])) !== (string) $row['h']) {
                $changed[$row['id']] = $row['v'];
            }
        }
        $count = 0;
        if (isset(PhraseTranslation::AREAS[$part])) {
            $count = PhraseTranslation::save($part, $lang, $changed);
        } elseif ($lang !== Lang::default()) {
            foreach ($changed as $id => $value) {
                $cut = strrpos($id, '|');
                if ($cut === false) {
                    continue;
                }
                $objectId = substr($id, 0, $cut);
                $field = substr($id, $cut + 1);
                if (!isset($this->originals($part)[$objectId]['fields'][$field])) {
                    continue;
                }
                $value = trim($value) === '' ? '' : $value;
                if ($part === 'category' && $field === 'urlName' && $value !== '') {
                    $value = ContentTranslation::freeCategoryUrlName($objectId, $value, $lang);
                }
                if (ContentTranslation::set($part, $objectId, $field, $lang, $value)) {
                    $count++;
                }
            }
            if ($count) {
                ContentTranslation::clearCaches($part);
            }
        }
        $this->redirect($back . '&notice=saved&count=' . $count);
    }

    /** Ajouter une langue (code ISO 639-1 et nom) : elle devient disponible, sans être activée */
    function addLanguageAction()
    {
        $back = AppRouter::getRewrittedUrl('/admin/translation');
        if (!$this->validAdminPost()) {
            $this->redirect($back . '?notice=token');
        }
        $code = Lang::clean((string) ($_POST['code'] ?? ''));
        $name = mb_substr(trim(preg_replace('/\s+/u', ' ', (string) ($_POST['name'] ?? ''))), 0, 50);
        $name = str_replace(array('<', '>', '"'), '', $name);
        if (!LanguageCodes::isValid($code)) {
            $this->redirect($back . '?notice=bad_code');
        }
        if (is_file(CODE_ROOT_DIR . 'languages/' . $code . '.php')) {
            $this->redirect($back . '?lang=' . $code . '&notice=shipped');
        }
        $names = Lang::declared();
        $existed = isset($names[$code]);
        $names[$code] = $name !== '' ? $name : LanguageCodes::name($code);
        $json = json_encode($names, JSON_UNESCAPED_UNICODE);
        $this->setting->set('languageNames', $json);
        Config::set('languageNames', $json);
        Cacher::getInstance()->clean('tag', array('setting'));
        Lang::reset();
        $this->redirect($back . '?lang=' . $code . '&notice=' . ($existed ? 'language_renamed' : 'language_added'));
    }

    /** Pack de la langue choisie, en fichier JSON à enregistrer */
    function exportAction()
    {
        $lang = Lang::clean(isset($_GET['lang']) ? (string) $_GET['lang'] : '');
        if (!isset(Lang::installed()[$lang])) {
            return $this->return404();
        }
        $json = json_encode(LanguagePack::build($lang), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/json; charset=UTF-8');
        header('Content-Disposition: attachment; filename="super-arfooo-language-' . $lang . '.json"');
        header('X-Content-Type-Options: nosniff');
        header('Content-Length: ' . strlen($json));
        echo $json;
        exit;
    }

    /**
     * Import d'un pack, en deux temps : envoi du fichier (vérifié, gardé de côté, aperçu sur la page), puis
     * confirmation (« apply »), avec ou sans remplacement des traductions déjà faites ; ou abandon (« cancel »)
     */
    function importAction()
    {
        $back = AppRouter::getRewrittedUrl('/admin/translation');
        if (!$this->validAdminPost()) {
            $this->redirect($back . '?notice=token');
        }
        $step = (string) ($_POST['step'] ?? 'upload');
        if ($step === 'apply' || $step === 'cancel') {
            $pack = $this->pendingPack();
            $this->dropPendingPack();
            if (!$pack) {
                $this->redirect($back . '?notice=pack_expired');
            }
            if ($step === 'cancel') {
                $this->redirect($back . '?lang=' . $pack['code'] . '&notice=pack_cancelled');
            }
            $written = 0;
            foreach (LanguagePack::import($pack, !empty($_POST['overwrite']), true) as $r) {
                $written += $r['written'];
            }
            $this->redirect($back . '?lang=' . $pack['code'] . '&notice=pack_imported&count=' . $written);
        }

        $file = isset($_FILES['pack']) && is_array($_FILES['pack']) ? $_FILES['pack'] : null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file((string) $file['tmp_name'])) {
            $this->redirect($back . '?notice=pack_error_upload');
        }
        if ((int) $file['size'] > LanguagePack::MAX_BYTES) {
            $this->redirect($back . '?notice=pack_error_size');
        }
        $pack = LanguagePack::parse((string) file_get_contents((string) $file['tmp_name']));
        if (is_string($pack)) {
            $this->redirect($back . '?notice=pack_error_' . $pack);
        }
        $this->dropPendingPack();
        // Packs envoyés puis laissés sans suite depuis plus d'une heure : effacés
        foreach (glob(CODE_ROOT_DIR . 'cache/translation-pack-*.json') ?: array() as $old) {
            if (filemtime($old) < time() - 3600) {
                @unlink($old);
            }
        }
        $id = bin2hex(random_bytes(16));
        file_put_contents(CODE_ROOT_DIR . 'cache/translation-pack-' . $id . '.json', json_encode($pack, JSON_UNESCAPED_UNICODE));
        $this->session->set(self::PACK_SESSION, array('id' => $id, 'time' => time()));
        $this->redirect($back . '?lang=' . (isset(Lang::installed()[$pack['code']]) ? $pack['code'] : '') . '&notice=pack_ready#import');
    }

    /** Pack envoyé et vérifié, en attente de confirmation (une heure au plus), ou null */
    private function pendingPack()
    {
        $pending = $this->session->get(self::PACK_SESSION);
        if (!is_array($pending) || !preg_match('/^[a-f0-9]{32}$/', (string) ($pending['id'] ?? '')) || time() - (int) ($pending['time'] ?? 0) > 3600) {
            return null;
        }
        $file = CODE_ROOT_DIR . 'cache/translation-pack-' . $pending['id'] . '.json';
        $pack = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
        return is_array($pack) && isset($pack['code'], $pack['phrases'], $pack['content']) ? $pack : null;
    }

    private function dropPendingPack()
    {
        $pending = $this->session->get(self::PACK_SESSION);
        if (is_array($pending) && preg_match('/^[a-f0-9]{32}$/', (string) ($pending['id'] ?? ''))) {
            @unlink(CODE_ROOT_DIR . 'cache/translation-pack-' . $pending['id'] . '.json');
        }
        $this->session->del(self::PACK_SESSION);
    }

    /** Langue demandée si elle est disponible ; sinon la première langue active autre que celle par défaut */
    private function chosenLanguage($wanted)
    {
        $installed = Lang::installed();
        $wanted = Lang::clean($wanted);
        if ($wanted !== '' && isset($installed[$wanted])) {
            return $wanted;
        }
        foreach (array_merge(Lang::active(), array_keys($installed)) as $code) {
            if ($code !== Lang::default()) {
                return $code;
            }
        }
        return Lang::default();
    }

    /** Adresse de la liste avec ses filtres */
    private function listUrl($lang, $part, $query = '', $onlyMissing = false, $page = 1)
    {
        $params = array('lang' => $lang, 'part' => $part);
        if ($query !== '') {
            $params['q'] = $query;
        }
        if ($onlyMissing) {
            $params['missing'] = 1;
        }
        if ($page > 1) {
            $params['page'] = (int) $page;
        }
        return AppRouter::getRewrittedUrl('/admin/translation') . '?' . http_build_query($params);
    }

    /**
     * Lignes traduites et lignes en tout, partie par partie, pour une langue. Le compte passe par les quelque
     * 6 600 champs des catégories : il est gardé en cache (étiquette « translation », vidée à chaque traduction
     * enregistrée ou importée ; étiquettes des contenus, vidées quand une catégorie, une page, un réglage ou un
     * partenaire change). $rows : lignes déjà lues de la partie affichée.
     */
    private function counts($lang, $part, array $rows)
    {
        $cache = Cacher::getInstance();
        $id = 'translationStats_' . $lang . '_' . Lang::default();
        $counts = $cache->load($id);
        if (is_array($counts) && count($counts) === count(self::PARTS)) {
            return $counts;
        }
        $counts = array();
        foreach (self::PARTS as $p) {
            $list = $p === $part ? $rows : ((!isset(PhraseTranslation::AREAS[$p]) && $lang === Lang::default()) ? array() : $this->rows($p, $lang));
            $counts[$p] = array('total' => count($list), 'done' => count(array_filter($list, function ($r) {
                return $r['status'] !== 'missing';
            })));
        }
        $cache->save($counts, $id, true, array('translation', 'category', 'custommessage', 'setting', 'partner'));
        return $counts;
    }

    /** Retours à la ligne d'un champ de formulaire ramenés à « \n » (comparaison avec le texte affiché) */
    private static function normalize($text)
    {
        return str_replace("\r\n", "\n", (string) $text);
    }

    /**
     * Lignes d'une partie : id (clé, ou « objet|champ »), label, reference (texte de la langue par défaut, ou de
     * l'anglais pour traduire la langue par défaut), value (traduction), status : db (enregistrée dans
     * l'administration), file (fichier de la langue), missing (à traduire)
     */
    private function rows($part, $lang)
    {
        static $memo = array();
        if (isset($memo[$part . '|' . $lang])) {
            return $memo[$part . '|' . $lang];
        }
        $rows = array();
        if (isset(PhraseTranslation::AREAS[$part])) {
            $english = PhraseTranslation::fileTexts($part, 'en');
            $reference = $lang === Lang::default() ? $english : PhraseTranslation::fileTexts($part, Lang::default()) + $english;
            $file = PhraseTranslation::fileTexts($part, $lang);
            $stored = PhraseTranslation::stored($part, $lang);
            foreach ($reference as $key => $text) {
                $key = (string) $key;
                if (isset($stored[$key])) {
                    $value = $stored[$key];
                    $status = 'db';
                } elseif (isset($file[$key]) && is_string($file[$key])) {
                    $value = $file[$key];
                    $status = 'file';
                } else {
                    $value = '';
                    $status = 'missing';
                }
                if ($value === '' || $value === $key) {
                    $status = 'missing';
                }
                $rows[] = array('id' => $key, 'label' => $key, 'reference' => is_string($text) ? $text : '', 'value' => $value, 'status' => $status);
            }
        } else {
            $translated = ContentTranslation::forLanguage($part, $lang);
            foreach ($this->originals($part) as $id => $item) {
                foreach ($item['fields'] as $field => $original) {
                    if (trim((string) $original) === '') {
                        continue;
                    }
                    $value = isset($translated[(string) $id][$field]) ? $translated[(string) $id][$field] : '';
                    $rows[] = array('id' => $id . '|' . $field, 'label' => $item['label'] . Lang::colon() . _t('translation_field_' . $field),
                        'reference' => (string) $original, 'value' => $value, 'status' => $value !== '' ? 'db' : 'missing');
                }
            }
        }
        return $memo[$part . '|' . $lang] = $rows;
    }

    /** Textes d'origine des contenus d'une partie : identifiant => array(label, fields => champ => texte) */
    private function originals($type)
    {
        static $memo = array();
        if (isset($memo[$type])) {
            return $memo[$type];
        }
        $out = array();
        $fields = ContentTranslation::FIELDS[$type];
        switch ($type) {
            case 'category':
                $c = (new Criteria())->addOrder("categoryId");
                foreach ($this->category->findAll($c, "categoryId, " . implode(", ", $fields)) as $row) {
                    $out[(string) $row['categoryId']] = array('label' => $row['name'] . ' (n° ' . $row['categoryId'] . ')',
                        'fields' => array_intersect_key($row, array_flip($fields)));
                }
                break;
            case 'custommessage':
                foreach ($this->customMessage->findAll((new Criteria())->addOrder("type")->addOrder("messageId"), "messageId, title, description, userText") as $row) {
                    $out[(string) $row['messageId']] = array('label' => $row['messageId'],
                        'fields' => array_intersect_key($row, array_flip($fields)));
                }
                break;
            case 'setting':
                $values = $this->setting->getArray(null, "value");
                foreach (ContentTranslation::SETTINGS as $key) {
                    $out[$key] = array('label' => _t('translation_setting_' . $key), 'fields' => array('value' => isset($values[$key]) ? (string) $values[$key] : ''));
                }
                break;
            case 'partner':
                foreach ($this->partner->getAllForAdmin() as $row) {
                    $label = trim((string) $row['name']) !== '' ? $row['name'] : $row['url'];
                    $out[(string) $row['partnerId']] = array('label' => $label . ' (n° ' . $row['partnerId'] . ')',
                        'fields' => array('description' => (string) $row['description']));
                }
                break;
        }
        return $memo[$type] = $out;
    }
}
