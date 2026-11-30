<?php
/**
 * Super Arfooo - cache sur disque (dossier cache/) : valeurs ou morceaux de page, avec des étiquettes
 * pour tout effacer d'un coup (« site12 », « setting »...)
 *
 * Réécrit en novembre 2026.
 *  - écriture en deux temps (fichier temporaire puis renommage) : un visiteur ne lit jamais un fichier à
 *    moitié écrit par un autre ;
 *  - identifiant limité aux lettres, chiffres, « _ », « - » et « . » (sinon remplacé par son empreinte) :
 *    jamais de chemin vers un autre dossier ;
 *  - un fichier illisible compte comme absent.
 * Fichiers : arfooo_cache_<id> (valeur) et arfooo_cache_info_<id> (étiquettes), comme avant.
 */
class Cacher extends DataAggregator
{
    private static $instance = null;
    private $cacheDir;
    private $prefix = "arfooo_cache_";
    /** Dernier load() : save() sans identifiant reprend le même */
    private $lastId;
    private $lastSerialized;

    /** @return Cacher */
    public static function getInstance()
    {
        return self::$instance ?? (self::$instance = new self());
    }

    public function __construct()
    {
        $this->cacheDir = CODE_ROOT_DIR . "cache/";
    }

    /**
     * Valeur en cache, ou null si absente ou plus vieille que $lifeTime secondes
     * @param bool $serialized valeur PHP (true) ou texte brut (false)
     */
    public function load($id, $serialized = true, $lifeTime = null)
    {
        $this->lastId = $id;
        $this->lastSerialized = $serialized;

        $file = $this->dataFile($id);
        clearstatcache(true, $file);
        if (!is_file($file) || ($lifeTime && filemtime($file) <= time() - $lifeTime)) {
            return null;
        }
        $content = @file_get_contents($file);
        if ($content === false) {
            return null;
        }
        if (!$serialized) {
            return $content;
        }
        $value = @unserialize($content);
        if ($value === false && $content !== serialize(false)) {
            return null; // fichier abîmé : on reconstruit la valeur
        }
        return $value;
    }

    /**
     * Met $buff en cache sous $id (dernier identifiant lu par load() si null), avec ses étiquettes
     */
    public function save($buff, $id = null, $serialized = null, $tags = array())
    {
        if ($id === null || $id === "") {
            $id = $this->lastId;
        }
        if ($serialized === null) {
            $serialized = $this->lastSerialized;
        }
        $this->writeFile($this->dataFile($id), $serialized ? serialize($buff) : (string) $buff);
        $this->writeFile($this->infoFile($id), serialize(array("tags" => array_values((array) $tags))));
    }

    /**
     * Efface tout le cache ($mode « all ») ou les valeurs qui portent l'une des étiquettes ($mode « tag »)
     */
    public function clean($mode = "all", $tags = array())
    {
        if ($mode !== "all" && $mode !== "tag") {
            throw new Exception("Tag clean unsupported mode");
        }
        $tags = (array) $tags;
        foreach (new DirectoryIterator($this->cacheDir) as $file) {
            $name = $file->getFilename();
            if ($file->isDot() || strncmp($name, $this->prefix, strlen($this->prefix)) !== 0) {
                continue;
            }
            $id = substr($name, strlen($this->prefix));
            if (strncmp($id, "info_", 5) === 0 || substr($name, -4) === ".tmp") {
                continue;
            }
            if ($mode === "all" || array_intersect($tags, $this->tagsOf($id))) {
                $this->delete($id);
            }
        }
    }

    /** Efface une valeur et ses étiquettes */
    public function delete($id)
    {
        foreach (array($this->dataFile($id), $this->infoFile($id)) as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
    }

    private function tagsOf($id)
    {
        $content = @file_get_contents($this->infoFile($id));
        $info = $content !== false ? @unserialize($content) : false;
        return (is_array($info) && isset($info['tags'])) ? (array) $info['tags'] : array();
    }

    private static function safeId($id)
    {
        $id = (string) $id;
        return preg_match('/^[A-Za-z0-9_.\-]{1,150}$/', $id) && strpos($id, '..') === false ? $id : 'h' . md5($id);
    }

    private function dataFile($id)
    {
        return $this->cacheDir . $this->prefix . self::safeId($id);
    }

    private function infoFile($id)
    {
        return $this->cacheDir . $this->prefix . "info_" . self::safeId($id);
    }

    /** Écrit dans un fichier temporaire puis le renomme : remplacement d'un seul coup */
    private function writeFile($file, $content)
    {
        $tmp = $file . "." . getmypid() . "." . mt_rand() . ".tmp";
        if (@file_put_contents($tmp, $content) === false) {
            return false;
        }
        if (!@rename($tmp, $file)) {
            // Windows refuse de remplacer un fichier ouvert : écriture directe en dernier recours
            @unlink($tmp);
            return @file_put_contents($file, $content) !== false;
        }
        return true;
    }
}
