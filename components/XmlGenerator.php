<?php
/**
 * Super Arfooo - petit générateur XML des flux RSS : un document et des éléments auxquels on ajoute des
 * propriétés (sous-éléments à contenu texte)
 *
 * Réécrit en novembre 2026. Les valeurs passées à addProperty() doivent déjà être échappées pour XML
 * (&amp;, &lt;...) : c'est ce que fait controllers/RssController.php.
 */
class XmlElement extends DOMElement
{
    /** Ajoute <nom>valeur</nom> à l'élément (qui doit déjà être rattaché à un document) */
    function addProperty($propertyName, $value)
    {
        $this->appendChild(new DOMElement($propertyName, $value));
    }

    /** Ajoute une entrée de plan du site : <url> avec loc et, s'ils sont donnés, lastmod, changefreq, priority */
    function addLink($location, $lastmod, $changefreq, $priority)
    {
        $url = new XmlElement("url");
        $this->appendChild($url);
        $url->addProperty('loc', $location);
        foreach (array('lastmod' => $lastmod, 'changefreq' => $changefreq, 'priority' => $priority) as $name => $value) {
            if ($value != '') {
                $url->addProperty($name, $value);
            }
        }
    }
}

class XmlGenerator extends DOMDocument
{
    function __construct()
    {
        parent::__construct('1.0', 'UTF-8');
        $this->formatOutput = true;
    }
}
