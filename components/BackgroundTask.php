<?php
/**
 * Super Arfooo - tâche de fond de l'administration (lettre d'information, vignettes, liens retour, réponse
 * des sites) : une liste d'éléments traités un par un, hors de la page, avec pause, reprise et arrêt
 *
 * Réécrit en novembre 2026. Les noms des méthodes ne changent pas.
 * Déroulement : init() note la tâche (table tasks) puis fork() appelle l'annuaire lui-même, qui lance start()
 * dans une requête à part. Au bout d'une minute, la suite repart dans une nouvelle requête (nextStart).
 * Ce qui change par rapport à l'ancien code :
 * - l'appel de l'annuaire suit son adresse réelle (HTTPS et port compris) ; il partait toujours en http sur
 *   le port 80, et aucune tâche ne démarrait sur un annuaire en HTTPS ;
 * - cet appel porte un jeton tiré au hasard : sans lui, n'importe qui pouvait lancer /admin/task/start ;
 * - la liste et la position sont gardées dans la table, en JSON (elles étaient dans le cache, qu'un clic sur
 *   « vider le cache » effaçait en pleine tâche) ;
 * - en pause, l'état est relu toutes les deux secondes (l'intervalle n'était pas défini : boucle sans repos) ;
 * - une tâche arrêtée ou relancée entre-temps ne déclenche plus les actions de fin (e-mail « terminé »).
 */
abstract class BackgroundTask extends Model
{
    protected $taskId;
    protected $items = array();
    protected $data;
    protected $parsedItems = 0;
    protected $totalItems = 0;
    /** Secondes entre deux lectures de l'état pendant une pause */
    protected $pauseUpdateStatusInterval = 2;
    protected $request;
    /** Durée d'une tranche de travail, en secondes ; au-delà, la suite part dans une nouvelle requête */
    protected $scriptMaxExecutionTime = 60;
    protected $nextStart = false;
    /** La tâche a-t-elle été arrêtée avant la fin ? (lu par afterParsing) */
    protected $stopped = false;
    private $token = "";

    /** Remplit $this->items : tableau de valeurs simples ou de tableaux (pas d'objets, la liste est gardée en JSON) */
    abstract protected function loadItems();
    abstract protected function parseItem($item);

    /** Avant l'enregistrement de la tâche : préparer $this->data d'après le formulaire */
    protected function beforeInit()
    {
    }

    protected function beforeParsing()
    {
    }

    /** Après le dernier élément, ou après un arrêt ($this->stopped) */
    protected function afterParsing()
    {
    }

    /** Enregistre la tâche, prête à démarrer */
    public function init()
    {
        $this->request = Request::getInstance();
        $this->beforeInit();
        $this->token = bin2hex(random_bytes(16));

        $this->task->delByPk($this->taskId);
        $task = new TaskRecord();
        $task->taskId = $this->taskId;
        $task->parsedItems = 0;
        $task->totalItems = 0;
        $task->data = self::encode(array("token" => $this->token, "data" => $this->data));
        $task->status = "init";
        $task->save();
    }

    /** Le jeton reçu est-il celui de la tâche enregistrée ? (actions start et nextStart, ouvertes sans session) */
    public function acceptsToken($token)
    {
        $task = $this->task->findByPk($this->taskId, "data");
        $state = $task ? self::decode($task->data) : array();
        return is_string($token) && $token !== "" && !empty($state['token']) && hash_equals((string) $state['token'], $token);
    }

    /**
     * Appelle l'annuaire lui-même sur $path, sans attendre la réponse : la tâche tourne dans cette requête.
     * @return bool false si le serveur n'a pas pu se joindre
     */
    public function fork($path)
    {
        $root = parse_url((string) Config::get("siteRootUrl"));
        $host = !empty($root['host']) ? $root['host'] : (isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : 'localhost');
        $https = isset($root['scheme']) ? strtolower($root['scheme']) === 'https'
                                        : (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off');
        $port = !empty($root['port']) ? (int) $root['port'] : ($https ? 443 : 80);
        $standardPort = $port == ($https ? 443 : 80);

        $socket = @stream_socket_client(($https ? "ssl://" : "tcp://") . $host . ":" . $port, $errno, $error, 10);
        if (!$socket) {
            return false;
        }
        $post = http_build_query(array("taskId" => $this->taskId, "token" => $this->token));
        fwrite($socket, "POST " . $path . " HTTP/1.0\r\n"
                      . "Host: " . $host . ($standardPort ? "" : ":" . $port) . "\r\n"
                      . "Content-Type: application/x-www-form-urlencoded\r\n"
                      . "Content-Length: " . strlen($post) . "\r\n"
                      . "Connection: close\r\n\r\n"
                      . $post);
        fclose($socket);
        return true;
    }

    public function nextStart()
    {
        $this->nextStart = true;
        $this->start();
    }

    /** Traite les éléments pendant une tranche de temps, puis passe la main ou termine */
    public function start()
    {
        $startedAt = time();
        ignore_user_abort(true);
        set_time_limit(300);

        $task = $this->task->findByPk($this->taskId);
        if (empty($task) || !in_array($task->status, array("init", "next"), true)) {
            return;
        }
        $state = self::decode($task->data);
        $this->token = isset($state['token']) ? (string) $state['token'] : "";
        $this->data = isset($state['data']) ? $state['data'] : null;

        if ($task->status == "next") {
            if (!isset($state['items'], $state['position'])) {
                return;
            }
            $this->items = $state['items'];
            $position = (int) $state['position'];
        } else {
            $this->loadItems();
            $this->items = array_values((array) $this->items);
            $position = 0;
        }
        $this->parsedItems = $position;
        $this->totalItems = count($this->items);
        $this->task->updateByPk(array("status" => "active", "totalItems" => $this->totalItems, "parsedItems" => $position), $this->taskId);

        $this->beforeParsing();
        $handOver = false;
        for ($i = $position; $i < $this->totalItems; $i++) {
            $this->parseItem($this->items[$i]);
            $this->parsedItems = $i + 1;
            $this->task->updateByPk(array("parsedItems" => $this->parsedItems), $this->taskId);
            if ($this->parsedItems >= $this->totalItems) {
                break;
            }

            $status = $this->statusAfterPause();
            if ($status == "stop") {
                $this->stopped = true;
                break;
            }
            if ($status != "active") {
                // Tâche supprimée ou relancée pendant ce passage : on la laisse à son nouveau propriétaire
                return;
            }
            if (time() - $startedAt > $this->scriptMaxExecutionTime) {
                $handOver = true;
                break;
            }
        }

        if ($handOver) {
            $this->task->updateByPk(array(
                "status" => "next",
                "data" => self::encode(array("token" => $this->token, "data" => $this->data,
                                             "items" => $this->items, "position" => $this->parsedItems)),
            ), $this->taskId);
            $this->fork(AppRouter::getRewrittedUrl("/admin/task/nextStart"));
            return;
        }
        $this->task->updateByPk(array("status" => "finish"), $this->taskId);
        $this->afterParsing();
    }

    /** État de la tâche, lu dans la table ; pendant une pause, attend la reprise ou l'arrêt */
    private function statusAfterPause()
    {
        $c = new Criteria();
        $c->add("taskId", $this->taskId);
        $status = $this->task->get("status", $c);
        while ($status == "pause") {
            set_time_limit(300);
            sleep(max(1, (int) $this->pauseUpdateStatusInterval));
            $status = $this->task->get("status", $c);
        }
        return $status;
    }

    private function setStatus($status)
    {
        $this->task->updateByPk(array("status" => $status), $this->taskId);
    }

    public function pause()
    {
        return $this->setStatus("pause");
    }

    public function resume()
    {
        return $this->setStatus("active");
    }

    public function stop()
    {
        return $this->setStatus("stop");
    }

    /** Avancement affiché par la page : état, éléments traités, total */
    public function getStatus()
    {
        $task = $this->task->findByPk($this->taskId, "status, parsedItems, totalItems");
        return $task ? $task->toArray() : array();
    }

    private static function encode(array $state)
    {
        return json_encode($state, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR);
    }

    private static function decode($json)
    {
        $state = json_decode((string) $json, true);
        return is_array($state) ? $state : array();
    }
}
