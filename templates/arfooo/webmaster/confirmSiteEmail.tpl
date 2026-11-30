{* Adresse du webmaster confirmée pour une fiche : retour à l'accueil après trois secondes *}
{capture assign="headData"}<meta http-equiv="refresh" content="3; url={$setting.siteRootUrl}" />{/capture}
{capture assign="metaDescription"}{'webmasterConfirmSiteEmail_meta_description'|lang}{/capture}
{capture assign="h1"}{'webmasterConfirmSiteEmail_h1'|lang}{/capture}
{capture assign="pageText"}{'webmasterConfirmSiteEmail_desc'|lang}<br />{/capture}
{include file="includes/messagePage.tpl" title="{'webmasterConfirmSiteEmail_html_title'|lang}"}
