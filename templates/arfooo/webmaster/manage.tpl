{* Espace webmaster : les fiches du compte, leur état, leurs chiffres des 30 derniers jours et leurs liens.
   La suppression d'une fiche est confirmée dans une fenêtre (jquery.adminFormTool.js, qui a besoin de jQuery UI). *}
{capture assign="headData"}
<script src="{'/javascript/config'|url}"></script>
<script src="{'/javascript/jquery/jquery.js'|resurl}"></script>
<link href="{"/templates/$assetTemplateName/jquery/theme/ui.all.css"|resurl}" rel="stylesheet" />
<script src="{'/javascript/jquery/jquery-ui.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.adminFormTool.js'|resurl}"></script>
{/capture}
{capture assign="metaDescription"}{'webmasterManage_meta_description'|lang}{/capture}
{capture assign="crumbs"}&gt;
<a href="{'/webmaster/manage'|url}" class="link_showarbo">{'webmasterManage_arbo'|lang}</a>{/capture}
{assign var="bodyClass" value="page-wide"}{assign var="metaRobots" value="noindex, nofollow"}
{include file="includes/pageTop.tpl" title="{'webmasterManage_html_title'|lang}"}

<div class="wm-page">

<header class="wm-head wm-head-row">
  <div>
    <h1>{'webmasterManage_h1'|lang}</h1>
    <p class="wm-head-links">{$session.email} · <a href="{'/webmaster/changePassword'|url}">{$passwordLinkKey|t}</a> · <a href="{'/webmaster/logoff'|url}">{'webmasterManage_logout'|lang}</a></p>
{if $socialProviders}
    <p class="wm-head-links wm-social-links">{foreach from=$socialProviders value=sp name=socialRows}{if $templatelite.foreach.socialRows.iteration > 1} · {/if}{if $sp.linked}{$sp.name}{'punct_colon'|lang}{'social_linked'|lang}{else}<a href="{$sp.url}" rel="nofollow">{$sp.labelKey|t}</a>{/if}{/foreach}</p>
{/if}
  </div>
{* Sans fiche, le seul bouton est celui du cadre vide, plus bas *}
{if $sites}
  <a href="{'/webmaster/submitWebsite'|url}" class="btn btn-primary">{'webmasterManage_add_website'|lang}</a>
{/if}
</header>
{if $socialMessageKey}<p class="auth-social-msg{if $socialMessageOk} is-ok{/if}" role="status">{$socialMessageKey|t}</p>{/if}

{if $sites}
<ul class="wm-sites">
{foreach from=$sites value=site}
  <li class="wm-site">
    <div class="wm-site-main">
      <h2 class="wm-site-title">{if $site.siteTitle}{$site.siteTitle}{else}{$site.url}{/if}</h2>
      <p class="wm-site-url">{$site.url}</p>
      <p class="wm-site-tags">
        {if $site.status == 'validated'}<span class="wm-tag wm-tag-ok">{'webmasterManage_validated'|lang}</span>{elseif $site.status == 'banned'}<span class="wm-tag wm-tag-refused">{'webmasterManage_refused'|lang}</span>{elseif $site.correctionReason}<span class="wm-tag wm-tag-fix">{'webmasterManage_to_fix'|lang}</span>{else}<span class="wm-tag wm-tag-wait">{'webmasterManage_pending'|lang}</span>{/if}
        {if $site.pendingChanges}<span class="wm-tag wm-tag-wait">{'revision_pending_badge'|lang}</span>{/if}
        {if $site.siteType == "premium" && $site.packageName}<span class="wm-tag wm-tag-offer">{$site.packageName}</span>{else}<span class="wm-tag">{'webmasterManage_free'|lang}</span>{/if}
        {if $site.featured}<span class="wm-tag wm-tag-featured">{'offer_featured_badge'|lang}</span>{/if}
      </p>
      {if $site.correctionReason && $site.status != 'banned'}
      <div class="wm-fix">
        <p class="wm-fix-title">{'webmasterManage_fix_intro'|lang}</p>
        <p class="wm-fix-reason">{$site.correctionReason|nl2br}</p>
        <a class="btn btn-primary wm-fix-btn" href="{"/webmaster/editSite/$site.siteId"|url}">{'webmasterManage_fix_cta'|lang}</a>
      </div>
      {/if}
      {if $site.status == 'banned' && $site.refusalReason}
      <div class="wm-refused">
        <p class="wm-fix-title">{'webmasterManage_refused_intro'|lang}</p>
        <p class="wm-fix-reason">{$site.refusalReason|nl2br}</p>
      </div>
      {/if}
    </div>
    {if $site.status != 'banned'}
    <dl class="wm-site-stats" aria-label="{'webmasterStats_last30'|lang}">
      <div><dt>{'webmasterStats_views'|lang}</dt><dd>{$site.stats30.views}</dd></div>
      <div><dt>{'webmasterStats_clicks'|lang}</dt><dd>{$site.stats30.clicks}</dd></div>
      <div><dt>{'webmasterStats_referrals'|lang}</dt><dd>{$site.stats30.referrals}</dd></div>
    </dl>
    {/if}
    {if $site.status != 'banned'}
    <p class="wm-site-actions">
      <a href="{"/webmaster/stats/$site.siteId"|url}" class="wm-action-main">{'webmasterManage_stats'|lang}</a>
      {if $site.status == 'validated'}<a href="{$site|objurl:'siteDetails'}">{'webmasterManage_go'|lang}</a>{/if}
      <a href="{"/webmaster/editSite/$site.siteId"|url}">{'webmasterManage_edit'|lang}</a>
      <a href="{"/webmaster/deleteSite/$site.siteId"|url}" onclick="return $.confirmLinkClick('{'webmasterManage_delete_website?'|lang}', this.href)" class="wm-action-danger">{'webmasterManage_delete'|lang}</a>
    </p>
    {/if}
  </li>
{/foreach}
</ul>
<p class="wm-help">{'webmasterManage_stats_note'|lang}</p>
{else}
<div class="wm-empty">
  <p>{'webmasterManage_empty'|lang}</p>
  <a href="{'/webmaster/submitWebsite'|url}" class="btn btn-primary">{'webmasterManage_add_website'|lang}</a>
</div>
{/if}

</div>

{include file="includes/footer.tpl"}
