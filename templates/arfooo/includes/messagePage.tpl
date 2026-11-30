{* Page de message : un titre et un texte, sans fil d'Ariane (confirmations, attente).
   Paramètre : title (balise title).
   À préparer avec {capture} : h1, pageText, metaDescription ; headData pour le retour automatique vers une autre page. *}
{include file="includes/header.tpl" title=$title}

<div class="title_h_1">
<h1>{$h1}</h1>
</div>

<div class="column_in">
{$pageText}
</div>

{include file="includes/footer.tpl"}
