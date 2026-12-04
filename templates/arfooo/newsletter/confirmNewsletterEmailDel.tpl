{* Désabonnement de la lettre d'information confirmé : retour à l'accueil après trois secondes *}
{capture assign="headData"}<meta http-equiv="refresh" content="3; url={$setting.siteHomeUrl}" />{/capture}
{capture assign="metaDescription"}{'confirmNewsletterEmailDel_meta_description'|lang}{/capture}
{capture assign="h1"}{'confirmNewsletterEmailDel_h1'|lang}{/capture}
{capture assign="pageText"}{'confirmNewsletterEmailDel_description'|lang}<br />{/capture}
{include file="includes/messagePage.tpl" title="{'confirmNewsletterEmailDel_html_title'|lang}"}
