<?php
/**
 * Super Arfooo - objet qui garde un tableau de valeurs, lisible comme propriétés ($o->nom),
 * comme tableau ($o['nom']) et dans un foreach
 *
 * Réécrit en novembre 2026. Une valeur absente vaut null.
 */
class DataAggregator extends CoreObject implements ArrayAccess, IteratorAggregate
{
    protected $data;

    public function __construct($data = array())
    {
        $this->data = $data;
    }

    public function __get($name)
    {
        return $this->data[$name] ?? null;
    }

    public function __set($name, $value)
    {
        $this->data[$name] = $value;
    }

    public function __isset($name)
    {
        return isset($this->data[$name]);
    }

    public function getIterator(): \Traversable
    {
        return new ArrayIterator((array) $this->data);
    }

    public function offsetExists($offset): bool
    {
        return isset($this->data[$offset]);
    }

    public function offsetGet($offset): mixed
    {
        return $this->data[$offset] ?? null;
    }

    public function offsetSet($offset, $value): void
    {
        $this->__set($offset, $value);
    }

    public function offsetUnset($offset): void
    {
        unset($this->data[$offset]);
    }

    /** @return array */
    public function toArray()
    {
        return $this->data;
    }

    /** Remplace toutes les valeurs */
    public function fromArray($data)
    {
        $this->data = $data;
        return $this;
    }
}
