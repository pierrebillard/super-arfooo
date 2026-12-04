{* Espace webmaster : revendiquer une fiche ajoutée par l'annuaire (components/SiteClaim.php).
   Trois preuves au choix : balise dans la page d'accueil, fichier à la racine, lien reçu à une adresse du domaine. *}
{include file="includes/header.tpl" title="{'claim_html_title'|lang}" metaDescription="{'claim_html_title'|lang}" metaRobots="noindex, nofollow" bodyClass="page-wide"}

<nav class="show_arbo" aria-label="{'includes_breadcrumb'|lang}">
<a href="{$setting.siteHomeUrl}" class="link_showarbo">{'show_arbo_directory'|lang}</a> &gt;
<a href="{'/webmaster/manage'|url}" class="link_showarbo">{'webmasterManage_arbo'|lang}</a> &gt;
{'claim_arbo'|lang}
</nav>

<div class="wm-page claim-page">

<header class="wm-head">
  <p class="wm-kicker">{'claim_kicker'|lang}</p>
  <h1>{$site.siteTitle}</h1>
  <p class="wm-head-links"><a href="{$detailsUrl}">{'webmasterStats_see_listing'|lang}</a> · {$claimDomain}</p>
</header>

{if $claimDone}
<p class="wm-note claim-ok" role="status">{'claim_done'|lang}</p>
<p><a class="btn btn-primary" href="{"/webmaster/editSite/$site.siteId"|url}">{'claim_done_edit'|lang}</a>
   <a class="btn" href="{'/webmaster/manage'|url}">{'webmasterManage_arbo'|lang}</a></p>
{else}

<p>{'claim_intro'|lang}</p>

{if $claimResult == 'notfound'}<p class="wm-note claim-ko" role="alert">{'claim_r_notfound'|lang}</p>{/if}
{if $claimResult == 'badEmail'}<p class="wm-note claim-ko" role="alert">{$claimBadEmailText}</p>{/if}
{if $claimResult == 'sent'}<p class="wm-note claim-ok" role="status">{'claim_r_sent'|lang}</p>{/if}
{if $claimResult == 'notSent'}<p class="wm-note claim-ko" role="alert">{'claim_r_notSent'|lang}</p>{/if}

<section class="claim-way">
  <h2>{'claim_meta_title'|lang}</h2>
  <p>{'claim_meta_text'|lang}</p>
  <textarea class="wm-code" rows="2" readonly onclick="this.select()">{$claimMeta}</textarea>
  <form method="post" action="{"/webmaster/checkClaim/$site.siteId"|url}">
    <input type="hidden" name="method" value="meta" />
    <button type="submit" class="btn btn-primary">{'claim_check'|lang}</button>
  </form>
</section>

<section class="claim-way">
  <h2>{'claim_file_title'|lang}</h2>
  <p>{$claimFileText}</p>
  <textarea class="wm-code" rows="1" readonly onclick="this.select()">{$claimCode}</textarea>
  <form method="post" action="{"/webmaster/checkClaim/$site.siteId"|url}">
    <input type="hidden" name="method" value="file" />
    <button type="submit" class="btn btn-primary">{'claim_check'|lang}</button>
  </form>
</section>

<section class="claim-way">
  <h2>{'claim_email_title'|lang}</h2>
  <p>{$claimEmailText}</p>
  <form method="post" action="{"/webmaster/sendClaimEmail/$site.siteId"|url}" class="claim-email-form">
    <input type="email" id="claimEmail" name="email" aria-label="{'claim_email_label'|lang}" class="input_text_large" required placeholder="contact@{$claimDomain}" />
    <button type="submit" class="btn btn-primary">{'claim_email_send'|lang}</button>
  </form>
</section>

<p class="claim-help">{'claim_help'|lang}</p>
{/if}

</div>

{include file="includes/footer.tpl"}
