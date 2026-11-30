<?php
/**
 * Super Arfooo - fichier envoyé par un formulaire : contrôles (extension, poids) et enregistrement
 *
 * Réécrit en novembre 2026. Les noms des méthodes et les messages d'erreur ne changent pas.
 * Extension : lettres et chiffres seulement, et tout ce qu'un serveur peut exécuter est refusé (l'ancienne
 * liste s'arrêtait à php, php4 et php5 : un .phtml ou un .phar passait quand la page n'imposait pas ses
 * extensions). Nom tiré au hasard par random_bytes ; sous-dossiers créés en 0755 (0777 avant).
 */
class UploadedFile
{
    /** Extensions jamais acceptées, quelle que soit la page */
    private static $forbidden = array("php", "phtml", "pht", "phar", "phps", "htaccess", "htpasswd", "cgi", "pl", "py",
                                      "sh", "asp", "aspx", "jsp", "shtml", "exe", "bat", "cmd", "com");

    private $formFieldName;
    public $fileName;
    public $fileExtension;
    private $filters = array();
    private $savePath;
    private $autoCreateDirs = false;

    function __construct($formFieldName)
    {
        $this->formFieldName = $formFieldName;
    }

    /** Fichier du formulaire tel que PHP le décrit, ou null */
    private function file()
    {
        return isset($_FILES[$this->formFieldName]) && is_array($_FILES[$this->formFieldName]) ? $_FILES[$this->formFieldName] : null;
    }

    /**
     * Condition d'acceptation : « extension » (une ou plusieurs, écrites jpg, .jpg ou *.jpg)
     * ou « maxSize » (poids maximal en octets)
     */
    function addFilter($type, $value)
    {
        if ($type == 'extension') {
            $extensions = array();
            foreach ((array) $value as $extension) {
                $extensions[] = strtolower(preg_replace('/^\*?\.?/', '', trim((string) $extension)));
            }
            $value = $extensions;
        }
        $this->filters[$type] = $value;
    }

    function wasUploaded()
    {
        $file = $this->file();
        return $file !== null && isset($file['error']) && $file['error'] === UPLOAD_ERR_OK;
    }

    /** Lève une exception dont le message dit pourquoi le fichier est refusé */
    function validate()
    {
        $file = $this->file();
        if ($file === null) {
            throw new Exception("Uploaded file dosn't exists");
        }
        if (empty($file['size']) || !isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Transmission error or file have 0 bytes");
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new Exception("This isn't uploaded file");
        }

        $name = (string) $file['name'];
        $dot = strrpos($name, ".");
        $this->fileExtension = $dot === false ? "" : strtolower(substr($name, $dot + 1));

        if (preg_match('/^php\d*$/', $this->fileExtension) || in_array($this->fileExtension, self::$forbidden, true)) {
            throw new Exception("PHP files can NOT be uploaded");
        }
        $allowed = !empty($this->filters['extension']) ? $this->filters['extension'] : array();
        if (($allowed && !in_array($this->fileExtension, $allowed, true))
            || ($this->fileExtension !== "" && !preg_match('/^[a-z0-9]{1,10}$/', $this->fileExtension))) {
            throw new Exception("Wrong file format. We accept only (" . implode(", ", $allowed) . ")");
        }
        if (!empty($this->filters['maxSize']) && $file['size'] > $this->filters['maxSize']) {
            throw new Exception("Maximum allowable file size is " . NameTool::formatByteSize($this->filters['maxSize'])
                              . " and your file have " . NameTool::formatByteSize($file['size']));
        }
    }

    function getTempName()
    {
        return $_FILES[$this->formFieldName]['tmp_name'];
    }

    function getOriginalName()
    {
        return $_FILES[$this->formFieldName]['name'];
    }

    /** Sous-dossier d'un fichier, d'après les deux premiers caractères de son nom : « ab/ » */
    public static function fileNameToPath($fileName)
    {
        return substr($fileName, 0, 2) . "/";
    }

    /** Crée le sous-dossier du fichier dans $path s'il manque ; rend le chemin complet du sous-dossier */
    public static function createDirsToFile($path, $fileName)
    {
        $dir = $path . self::fileNameToPath($fileName);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir;
    }

    /**
     * Contrôle puis enregistre le fichier dans le dossier choisi, sous le nom donné par setFileName()
     * ou sous un nom libre tiré au hasard (8 caractères et l'extension d'origine).
     * @return bool
     * @throws Exception fichier refusé (voir validate)
     */
    function save()
    {
        $this->validate();
        if (!$this->fileName) {
            do {
                $name = bin2hex(random_bytes(4)) . "." . $this->fileExtension;
            } while (file_exists($this->savePath . $name));
            $this->fileName = $name;
        }
        if ($this->autoCreateDirs) {
            $this->savePath = self::createDirsToFile($this->savePath, $this->fileName);
        }
        return move_uploaded_file($_FILES[$this->formFieldName]['tmp_name'], $this->savePath . $this->fileName);
    }

    public function setSavePath($savePath)
    {
        $this->savePath = $savePath;
    }

    public function setFileName($fileName)
    {
        $this->fileName = $fileName;
    }

    public function getSavePath()
    {
        return $this->savePath;
    }

    public function getSavedFileName()
    {
        return $this->fileName;
    }

    public function setAutoCreateDirs($value)
    {
        $this->autoCreateDirs = $value;
    }

    public function getFileExtension()
    {
        return $this->fileExtension;
    }
}
