{* Lettre d'information : une adresse, deux boutons (s'abonner, se désabonner). Le formulaire part en
   arrière-plan (javascript/newsletter/indexOnLoad.js) ; le bouton cliqué dit au serveur quoi faire. *}
{capture assign="headData"}{include file="includes/headForm.tpl" formScript="newsletter/indexOnLoad.js"}{/capture}
{capture assign="metaDescription"}{'newsletterIndex_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/newsletter'|url}" class="link_showarbo">{'newsletterIndex_arbo'|lang}</a>{/capture}
{capture assign="h1"}{'newsletterIndex_h1'|lang}{/capture}
{* Un formulaire d'abonnement ne répond à aucune recherche : hors de Google (et du plan du site), liens suivis *}
{assign var="metaRobots" value="noindex, follow"}
{include file="includes/pageTop.tpl" title="{'newsletterIndex_html_title'|lang}"}

<form action="{'/newsletter/setEmail'|url}" method="post" id="newsletterForm">
<fieldset class="column_in">
{capture assign="rowField"}<input type="email" name="email" id="newsletterEmail" class="input_text_large" autocomplete="email" />{/capture}
{include file="includes/formRow.tpl" rowKey="newsletterIndex_email" rowFor="newsletterEmail"}

<div class="antiSpam"></div>

{capture assign="rowField"}<input type="submit" name="addEmail" class="button" value="{'newsletterIndex_button_subscribe'|lang}" /> <input type="submit" name="deleteEmail" class="button" value="{'newsletterIndex_button_unsubscribe'|lang}" />{/capture}
{include file="includes/formRow.tpl" rowBlank=1}
</fieldset>
</form>

{include file="includes/footer.tpl"}
