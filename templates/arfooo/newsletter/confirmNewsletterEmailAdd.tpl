{* Abonnement à la lettre d'information confirmé : retour à l'accueil après trois secondes *}
{capture assign="headData"}<meta http-equiv="refresh" content="3; url={$setting.siteRootUrl}" />{/capture}
{capture assign="metaDescription"}{'confirmNewsletterEmailAdd_meta_description'|lang}{/capture}
{capture assign="h1"}{'confirmNewsletterEmailAdd_h1'|lang}{/capture}
{capture assign="pageText"}{'confirmNewsletterEmailAdd_description'|lang}<br />{/capture}
{include file="includes/messagePage.tpl" title="{'confirmNewsletterEmailAdd_html_title'|lang}"}
