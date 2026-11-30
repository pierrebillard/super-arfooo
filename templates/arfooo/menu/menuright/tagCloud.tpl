{* Nuage de tags : les recherches les plus fréquentes, la taille (classe cloudTag1 à 5...) suit leur fréquence *}
{if !empty($tags)}
<div class="menuright">
<ul>
<li class="header">{'menurightTagCloud_tag_cloud'|lang}</li>
{foreach from=$tags value=tag}
<li class="cloudTag{$tag.size}"><a href="{$tag|objurl:'tag'}">{$tag.tag}</a></li>
{/foreach}
<li class="text_last"></li>
</ul>
</div>
{/if}
