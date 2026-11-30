{* Compte webmaster confirmé : la page de connexion s'ouvre après trois secondes *}
{capture assign="headData"}<meta http-equiv="refresh" content="3; url={'/webmaster/login'|url}" />{/capture}
{capture assign="metaDescription"}{'webmasterConfirmUserEmail_meta_description'|lang}{/capture}
{capture assign="h1"}{'webmasterConfirmUserEmail_h1'|lang}{/capture}
{capture assign="pageText"}{'webmasterConfirmUserEmail_desc'|lang}.<br />
{'webmasterConfirmUserEmail_desc2'|lang}.{/capture}
{include file="includes/messagePage.tpl" title="{'webmasterConfirmUserEmail_html_title'|lang}"}
