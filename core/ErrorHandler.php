<?php
/**
 * Super Arfooo - erreurs PHP : journal save/error.html, message neutre au visiteur
 *
 * Réécrit en novembre 2026.
 *  - avertissement, erreur ou exception non interceptée : noté dans le journal, page arrêtée avec un message
 *    neutre et le code 500 (détail affiché seulement si l'administrateur l'a activé pour un dépannage,
 *    Configurations > Cache & optimisation) ;
 *  - avertissement né dans un gabarit (une valeur absente au moment de l'affichage) : noté une fois, la page
 *    continue. Une case vide vaut mieux qu'une page entière remplacée par « Une erreur est survenue ».
 *    Dans le code qui décide et qui enregistre (contrôleurs, modèles, composants), un avertissement arrête
 *    toujours la page : y continuer avec une valeur fausse pourrait enregistrer n'importe quoi ;
 *  - simple remarque ou annonce de fonction obsolète (notice, deprecated) : notée une fois, la page continue.
 *    L'ancien code arrêtait la page pour ces annonces : une nouvelle version de PHP qui en ajoute une dans
 *    une bibliothèque faisait tomber des pages entières ;
 *  - erreur fatale (mémoire, fichier PHP abîmé) : notée aussi dans le journal, à la fin du script ;
 *  - erreur pendant que des mises à jour de la base attendent (fichiers remplacés à la main, vieil Arfooo
 *    repris) : le visiteur lit « annuaire en cours de mise à jour » avec le code 503, qui dit aux moteurs
 *    de recherche de repasser, et l'administrateur trouve le lien qui termine la mise à jour ;
 *  - journal limité à 2 Mo : au-delà il devient error.old.html et un nouveau commence ;
 *  - tout ce qui vient de la page (adresse, page d'origine, message) est échappé.
 */
class ErrorHandler
{
    private static $instance = null;

    protected $options = array(
        'saveToFile'   => true,
        'displayError' => false,
    );

    /** Remarques déjà notées pendant cette page (une seule fois chacune) */
    private $seen = array();

    const LOG_MAX_BYTES = 2097152;

    /** @return ErrorHandler */
    public static function getInstance()
    {
        return self::$instance ?? (self::$instance = new self());
    }

    public function __construct()
    {
        set_error_handler(array($this, "handler"));
        set_exception_handler(array($this, "exceptionHandler"));
        register_shutdown_function(array($this, "shutdownHandler"));
    }

    public function setOption($key, $value)
    {
        $this->options[$key] = $value;
        if ($key === 'displayError') {
            ini_set('display_errors', $value ? '1' : '0');
        }
    }

    /**
     * Erreur PHP (set_error_handler)
     * @return bool true : PHP n'affiche rien de plus
     */
    public function handler($errno, $errstr, $errfile, $errline, $context = array())
    {
        if (!(error_reporting() & $errno)) {
            return true; // erreur masquée par @
        }
        if (self::isMinor($errno) || (($errno === E_WARNING || $errno === E_USER_WARNING) && self::inTemplate($errfile))) {
            $key = $errno . '|' . $errfile . '|' . $errline . '|' . $errstr;
            if (!isset($this->seen[$key])) {
                $this->seen[$key] = true;
                $this->writeLog($this->block(self::levelName($errno), $errstr, $errfile, $errline, ''));
            }
            return true;
        }
        $this->report(self::levelName($errno), $errstr, $errfile, $errline, $this->trace(debug_backtrace(), 1));
        return true;
    }

    /** Exception non interceptée (par exemple une requête refusée par MySQL) */
    public function exceptionHandler($e)
    {
        $this->report(get_class($e), $e->getMessage(), $e->getFile(), $e->getLine(), $this->trace($e->getTrace(), 0));
    }

    /** Fin du script : erreur fatale que set_error_handler ne reçoit pas */
    public function shutdownHandler()
    {
        $e = error_get_last();
        $fatal = E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR;
        if (!$e || !($e['type'] & $fatal)) {
            return;
        }
        $this->writeLog($this->block(self::levelName($e['type']), $e['message'], $e['file'], $e['line'], ''));
        $updating = $this->updatePending();
        if ($updating && !headers_sent()) {
            http_response_code(503);
            header('Retry-After: 600');
        }
        if ($updating || empty($this->options['displayError'])) {
            $this->neutralMessage($updating);
        }
    }

    /** Note l'erreur, l'affiche en détail ou montre le message neutre, puis arrête le script */
    private function report($type, $message, $file, $line, $trace)
    {
        $block = $this->block($type, $message, $file, $line, $trace);
        // Mises à jour en attente : page d'attente, même si l'affichage du détail est activé. Sur un annuaire
        // repris d'Arfooo il l'est d'office (réglage d'origine, coupé ensuite par la mise à jour 029), et le
        // visiteur lirait le nom des colonnes de la base. Le détail reste dans le journal.
        $updating = $this->updatePending();
        if (PHP_SAPI !== 'cli' && !headers_sent()) {
            http_response_code($updating ? 503 : 500);
            header('Content-Type: text/html; charset=utf-8');
            if ($updating) {
                header('Retry-After: 600');
            }
        }
        if (!$updating && !empty($this->options['displayError'])) {
            echo $block;
        } else {
            $this->neutralMessage($updating);
        }
        $this->writeLog($block);
        exit(1); // code de sortie non nul pour la tâche planifiée
    }

    /** Bloc HTML d'une erreur, pour le journal et l'affichage de dépannage */
    private function block($type, $message, $file, $line, $trace)
    {
        $e = function ($s) {
            return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };
        $html = "<div style=\"margin:0 0 14px;font:13px/1.45 Consolas,monospace\">\n";
        $html .= "<b>" . $e(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : 'CLI') . "</b>";
        if (!empty($_SERVER['HTTP_REFERER'])) {
            $html .= " &larr; " . $e($_SERVER['HTTP_REFERER']);
        }
        $html .= "<br>\n<span style=\"background:#fcc\">" . date("j-n-y G:i:s") . " &nbsp; (" . $e($type) . ") "
               . $e($message) . " &nbsp; " . $e(basename((string) $file)) . " ligne " . (int) $line . "</span>\n";
        if ($trace !== '') {
            $html .= "<pre style=\"margin:4px 0 0;padding:8px;background:#111;color:#ddd;white-space:pre-wrap\">" . $e($trace) . "</pre>\n";
        }
        return $html . "</div>\n";
    }

    /** Pile d'appels lisible : fonction(arguments résumés) fichier:ligne */
    private function trace(array $frames, $skip)
    {
        $lines = array();
        foreach (array_slice($frames, $skip) as $i => $f) {
            $args = array();
            foreach (isset($f['args']) ? $f['args'] : array() as $a) {
                $args[] = self::argText($a);
            }
            $func = (isset($f['class']) ? $f['class'] . (isset($f['type']) ? $f['type'] : '->') : '') . $f['function'];
            $where = isset($f['file']) ? basename($f['file']) . ':' . (isset($f['line']) ? $f['line'] : '?') : '';
            $lines[] = '#' . $i . ' ' . $func . '(' . implode(', ', $args) . ')' . ($where ? '  ' . $where : '');
        }
        return implode("\n", $lines);
    }

    private static function argText($a)
    {
        if ($a === null) {
            return 'null';
        }
        if (is_bool($a)) {
            return $a ? 'true' : 'false';
        }
        if (is_array($a)) {
            return 'Array[' . count($a) . ']';
        }
        if (is_object($a)) {
            return 'Object:' . get_class($a);
        }
        $s = (string) $a;
        return '"' . (strlen($s) > 64 ? substr($s, 0, 64) . '...' : $s) . '"';
    }

    /**
     * Des mises à jour de la base attendent-elles d'être appliquées ? C'est le cas d'un annuaire dont les
     * fichiers viennent d'être remplacés (mise à jour à la main, reprise d'un vieil Arfooo) : ses pages
     * échouent tant que l'administrateur n'a pas ouvert Système > Mise à jour de la base.
     * Regardé seulement quand une erreur arrête la page, donc sans rien coûter en temps normal, et avec une
     * connexion à part : celle de la page est peut-être restée au milieu d'une requête.
     */
    private function updatePending()
    {
        static $answer = null;
        if ($answer !== null) {
            return $answer;
        }
        $answer = false;
        if (PHP_SAPI === 'cli' || !defined('CODE_ROOT_DIR') || !class_exists('Config', false)
            || !is_dir(CODE_ROOT_DIR . 'database/migrations') || !Config::get('DB_NAME')) {
            return false;
        }
        try {
            require_once CODE_ROOT_DIR . 'components/Migrator.php';
            mysqli_report(MYSQLI_REPORT_OFF);
            $link = @mysqli_connect((string) Config::get('DB_HOST'), (string) Config::get('DB_USER'),
                                    (string) Config::get('DB_PASS'), (string) Config::get('DB_NAME'));
            if ($link) {
                $migrator = new Migrator($link, (string) Config::get('DB_PREFIX'), CODE_ROOT_DIR . 'database/migrations/');
                $answer = $migrator->hasPending();
                mysqli_close($link);
            }
        } catch (Throwable $e) {
            $answer = false;
        }
        return $answer;
    }

    /**
     * Message montré au visiteur quand le détail des erreurs est masqué
     * ($updating : des mises à jour de la base attendent, voir updatePending)
     */
    private function neutralMessage($updating = false)
    {
        if (PHP_SAPI === 'cli') {
            fwrite(STDERR, "Erreur : le détail est dans save/error.html\n");
            return;
        }
        $en = class_exists('Config', false) && Config::get('language') === 'en';
        $style = 'font:16px/1.5 system-ui,sans-serif;margin:2em auto;max-width:36em;padding:0 16px;';
        if ($updating) {
            $link = htmlspecialchars(rtrim((string) Config::get('siteRootUrl'), '/') . '/admin/system/databaseUpdate', ENT_QUOTES, 'UTF-8');
            echo '<div style="' . $style . '"><p>' . ($en ? 'This directory is being updated. Please come back in a few minutes.'
                : 'L\'annuaire est en cours de mise à jour. Merci de revenir dans quelques minutes.') . '</p>';
            echo '<p style="font-size:14px;">' . ($en
                ? 'Are you the administrator? <a href="' . $link . '">Finish the database update</a>.'
                : 'Vous êtes l\'administrateur ? <a href="' . $link . '">Terminez la mise à jour de la base</a>.') . '</p></div>';
            return;
        }
        $text = $en ? 'An error occurred. Please try again in a few moments.'
                    : 'Une erreur est survenue. Merci de réessayer dans quelques instants.';
        echo '<p style="' . $style . '">' . $text . '</p>';
    }

    /** Ajoute au journal (2 Mo au plus, l'ancien gardé en error.old.html) */
    private function writeLog($html)
    {
        if (empty($this->options['saveToFile']) || !defined('CODE_ROOT_DIR')) {
            return;
        }
        $file = CODE_ROOT_DIR . 'save/error.html';
        clearstatcache(true, $file);
        if (is_file($file) && filesize($file) > self::LOG_MAX_BYTES) {
            @rename($file, CODE_ROOT_DIR . 'save/error.old.html');
        }
        @file_put_contents($file, $html, FILE_APPEND | LOCK_EX);
    }

    /** Remarques et annonces d'obsolescence : notées, sans arrêter la page */
    private static function isMinor($errno)
    {
        return in_array($errno, array(E_NOTICE, E_USER_NOTICE, E_DEPRECATED, E_USER_DEPRECATED, 2048), true);
    }

    /** Le fichier est-il un gabarit compilé (dossier compiled/, ou gabarit évalué par Template Lite) ? */
    private static function inTemplate($file)
    {
        $file = str_replace('\\', '/', (string) $file);
        return strpos($file, '/compiled/') !== false
            || (strpos($file, 'class.template.php') !== false && strpos($file, "eval()'d code") !== false);
    }

    private static function levelName($errno)
    {
        $names = array(E_ERROR => 'E_ERROR', E_WARNING => 'E_WARNING', E_PARSE => 'E_PARSE', E_NOTICE => 'E_NOTICE',
            E_CORE_ERROR => 'E_CORE_ERROR', E_COMPILE_ERROR => 'E_COMPILE_ERROR', E_USER_ERROR => 'E_USER_ERROR',
            E_USER_WARNING => 'E_USER_WARNING', E_USER_NOTICE => 'E_USER_NOTICE', E_RECOVERABLE_ERROR => 'E_RECOVERABLE_ERROR',
            E_DEPRECATED => 'E_DEPRECATED', E_USER_DEPRECATED => 'E_USER_DEPRECATED', 2048 => 'E_STRICT');
        return isset($names[$errno]) ? $names[$errno] : (string) $errno;
    }
}
