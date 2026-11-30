<?php
/**
 * Super Arfooo - enregistrement : une ligne d'une table, modifiable puis enregistrée par save()
 *
 * Réécrit en novembre 2026. XxxRecord va avec XxxModel. Seuls les champs modifiés partent dans l'UPDATE.
 * Un champ compte comme modifié quand sa valeur change en texte (5 et « 5 » sont égaux, « » et null non) :
 * l'ancienne comparaison souple ignorait par exemple le passage de null à une chaîne vide.
 */
abstract class ModelRecord extends DataAggregator
{
    /** @var Model */
    private $Model;
    private $_new = true;
    private $modifiedColumns = array();

    /**
     * @param array|false $data ligne (colonne => valeur)
     * @param bool $new true : ligne à créer ; false : ligne lue dans la base
     */
    public function __construct($data = false, $new = true)
    {
        parent::__construct($data ?: array());
        $this->Model = Model::factoryInstance(substr(get_class($this), 0, -strlen("Record")));
        $this->_new = $new;
    }

    public function __set($name, $value)
    {
        $exists = array_key_exists($name, $this->data);
        $old = $exists ? $this->data[$name] : null;
        $changed = !$exists
            || ($old === null) !== ($value === null)
            || ($old !== null && self::text($old) !== self::text($value));
        if ($changed) {
            $this->data[$name] = $value;
            $this->modifiedColumns[$name] = true;
        }
        return $this;
    }

    /**
     * Copie les valeurs de $data (seulement $fields si donné : tableau ou liste « a, b »)
     */
    public function fromArray($data, $fields = false)
    {
        // Champs à garder : un tableau, ou un texte « a, b »
        $wanted = $fields && is_string($fields) ? preg_split("#\s*,\s*#", $fields) : $fields;
        if ($wanted) {
            $data = array_intersect_key($data, array_flip($wanted));
        }
        foreach ($data as $name => $value) {
            $this->__set($name, $value);
        }
        return $this;
    }

    /** $record->setNom($v) et $record->getNom() */
    public function __call($method, $params)
    {
        if (preg_match("#^set(.+)#i", $method, $m)) {
            return $this->__set($m[1], isset($params[0]) ? $params[0] : null);
        }
        if (preg_match("#^get(.+)#i", $method, $m)) {
            return $this->__get($m[1]);
        }
        return null;
    }

    /** Supprime la ligne */
    public function del()
    {
        $this->Model->del($this->ownRow());
    }

    /** Critère qui désigne la ligne de cet enregistrement, par sa clé primaire */
    private function ownRow()
    {
        $pk = $this->Model->getPrimaryKey();
        return (new Criteria())->add($pk, $this->data[$pk]);
    }

    /** INSERT (ligne nouvelle, clé primaire reprise de la base) ou UPDATE des champs modifiés */
    public function save()
    {
        if (!$this->_new) {
            // Ligne déjà en base : seuls les champs modifiés repartent
            $changed = array_intersect_key($this->data, $this->modifiedColumns);
            if ($changed) {
                $this->Model->update($changed, $this->ownRow());
            }
        } else {
            $this->Model->insert($this->data);
            $pk = $this->Model->getPrimaryKey();
            isset($this->data[$pk]) || $this->data[$pk] = $this->Model->getLastInsertId();
            $this->_new = false;
        }
        $this->modifiedColumns = array();
    }

    private static function text($value)
    {
        if (is_bool($value)) {
            return $value ? "1" : "";
        }
        return is_scalar($value) ? (string) $value : serialize($value);
    }
}
