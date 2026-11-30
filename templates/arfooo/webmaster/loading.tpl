{* Page d'attente pendant la vérification d'un paiement : elle se recharge toutes les trois secondes *}
{capture assign="headData"}<meta http-equiv="refresh" content="3" />{/capture}
{capture assign="metaDescription"}{'webmasterLoading_meta_description'|lang}{/capture}
{capture assign="h1"}{'webmasterLoading_h1'|lang}{/capture}
{capture assign="pageText"}{'webmasterLoading_desc'|lang}...<br />
{'webmasterLoading_desc2'|lang}.<br />
{'webmasterLoading_desc3'|lang}.{/capture}
{include file="includes/messagePage.tpl" title="{'webmasterLoading_html_title'|lang}"}
