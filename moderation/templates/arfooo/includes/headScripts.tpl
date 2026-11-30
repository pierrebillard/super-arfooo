{* Scripts d'une page, dans l'ordre donné. scripts : chemins séparés par des espaces ou des virgules. *}
{foreach from=$scripts|words value=scriptPath}<script type="text/javascript" src="{$scriptPath|resurl}"></script>
{/foreach}{assign var="scripts" value=""}