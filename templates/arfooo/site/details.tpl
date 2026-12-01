{* Fiche d'un site : en-tête et boutons, description, informations, champs supplémentaires, flux RSS,
   entreprise et carte, avis, sites proches. Le contrôleur prépare $site et les balises de la page.
   Scripts : galerie de photos (colorbox), étoiles de la note (jquery.rating), fenêtres de signalement, de contact
   et d'avis (jquery.popup.js ; la fenêtre des avis se sert de validate, form et formTool chargés ici). *}
{capture assign="headData"}
<link href="{"/templates/$assetTemplateName/jquery/colorbox/colorbox.css"|resurl}" rel="stylesheet" />
<link href="{"/templates/$assetTemplateName/jquery/jquery-rating/jquery.rating.css"|resurl}" rel="stylesheet" />
<script src="{'/javascript/jquery/jquery-validate/jquery.validate.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.form.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.formTool.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.antiSpam.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery.popup.js'|resurl}"></script>
<script src="{'/javascript/jquery/colorbox/jquery.colorbox.js'|resurl}"></script>
<script src="{'/javascript/jquery/jquery-rating/jquery.rating.js'|resurl}"></script>
<script src="{'/javascript/site/detailsOnLoad.js'|resurl}"></script>
<script src="{'/javascript/site/visitSite.js'|resurl}"></script>
{* La recherche avancée de l'en-tête s'ouvre sur la catégorie de la fiche *}
<script>setting.categoryId = {$site.categoryId};</script>
{/capture}
{capture assign="crumbs"}&gt;
{foreach from=$site.categoryParents value=parent}
<a href="{$parent|objurl:'category'}" class="link_showarbo">{if !empty($parent.navigationName)}{$parent.navigationName}{else}{$parent.name}{/if}</a> &gt;
{/foreach}
<a href="{$site|objurl:'siteDetails'}" class="link_showarbo">{$site.siteTitle}</a>{/capture}
{* Balise title : le titre pour les moteurs de recherche s'il est rempli (administration), sinon le titre de la fiche *}
{if !empty($site.seoTitle)}{include file="includes/pageTop.tpl" title=$site.seoTitle searchEngine=1}{else}{include file="includes/pageTop.tpl" title=$site.siteTitle searchEngine=1}{/if}

{displayAd place="overInformationOfWebsite"}

{* Score percentage for conic-gradient circle (0-100 pts) *}
{if $scoreBreakdown}
{assign var="scorePct" value=$scoreBreakdown.percent}
{else}
{assign var="scorePct" value=0}
{/if}

{* ================================================
   HERO SECTION
   ================================================ *}
<div class="site-details-hero">

<div class="hero-title-row">
{if $siteLogoUrl}<img src="{$siteLogoUrl}" alt="{if $site.name}{$site.name}{else}{$site.siteTitle}{/if}" class="site-logo" width="96" height="96" />{/if}
<h1 class="hero-title">{$site.siteTitle}</h1>
{if $siretBadgeTooltip}<span class="verified-badge" data-tooltip="{$siretBadgeTooltip}">&#10003; {'siteDetails_verified_company'|lang}</span>{/if}
{if $site.qualityScore}
<div class="hero-score-badge score-color-{$site.qualityScore}">&#9733; {$site.qualityScore}<span>/5</span></div>
{/if}
{if $setting.rssSitesEnabled && isset($display.siteRssHref)}
<a href="{$display.siteRssHref}" class="hero-rss-link"><img src="{"/templates/$assetTemplateName/images/rss.gif"|resurl}" class="rss_image" alt="RSS" /></a>
{/if}
</div>

{if $site.shortDescription}
<div class="hero-description" style="font-weight:500">{$site.shortDescription|escape:'htmlall'}</div>
{elseif $site.description}
<div class="hero-description">{$site.description|strip_tags|truncate:200}</div>
{/if}

{if $site.url || $setting.commentsEnabled}
<div class="hero-cta-row" data-visit-url="{'/site/visit'|url}">
{if $site.url}
<a href="{$site.url}" class="hero-visit-btn" target="_blank" rel="noopener{if $site.unclaimed == '1'} nofollow{/if}" onclick="return visitSite({$site.siteId})">{'siteDetails_visit_site'|lang} <svg class="btn-icon" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M5.5 3.5h7v7M12.5 3.5l-9 9" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
{/if}
{if $setting.commentsEnabled}
<a href="{"/comment/popup/$site.siteId"|url}" class="hero-vote-btn dialog" rel="nofollow" title="{'siteDetails_write_comment'|lang}"><svg class="btn-icon" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M8 1.8l1.9 3.9 4.3.6-3.1 3 .7 4.3L8 11.6l-3.8 2 .7-4.3-3.1-3 4.3-.6z" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg> {'siteDetails_vote_btn'|lang}</a>
{/if}
</div>
{/if}

{if $site.unclaimed == '1' && !$site.webmasterId}
<div class="claim-banner">
<p><strong>{'claim_banner_title'|lang}</strong> {'claim_banner_text'|lang}</p>
{* Visiteur non connecté : directement la connexion, qui le ramène ensuite à la revendication (sans redirection) *}
<a class="btn claim-banner-btn" href="{if isset($session.role) && $session.role == "webmaster"}{"/webmaster/claim/$site.siteId"|url}{else}{'/webmaster/login'|url}?claim={$site.siteId}{/if}" rel="nofollow">{'claim_banner_button'|lang}</a>
</div>
{/if}

{if $provenanceText}
<p class="site-provenance">{$provenanceText}{if $lastUpdatedText} {$lastUpdatedText}{/if}</p>
{/if}
{if $setting.partnershipSearchingEnabled && (!empty($site.searchPartnership) || !empty($site.openToGuestPosts) || !empty($site.forSaleSoon))}
<div class="site-openings">
<ul class="site-openings-list">
{if !empty($site.searchPartnership)}<li>{'siteDetails_open_partnership'|lang}</li>{/if}
{if !empty($site.openToGuestPosts)}<li>{'siteDetails_open_guest_posts'|lang}</li>{/if}
{if !empty($site.forSaleSoon)}<li>{'siteDetails_for_sale'|lang}</li>{/if}
</ul>
<a href="{"/contact/contactPopup/$site.siteId"|url}" class="site-openings-contact dialog" rel="nofollow" title="{'siteDetails_contact_webmaster'|lang}">{'siteDetails_contact_webmaster'|lang}</a>
</div>
{/if}
<p class="site-report"><a href="{"/contact/problemPopup/$site.siteId"|url}" class="dialog" rel="nofollow" title="{'siteDetails_report_problem'|lang}">{'siteDetails_report_problem'|lang}</a></p>

</div>

{* ================================================
   MAIN GRID: Content (left) + Score Sidebar (right)
   ================================================ *}
<div class="site-details-grid">

{* ============ LEFT: MAIN CONTENT ============ *}
<div class="site-main-col">

{* Hidden colorbox links for gallery *}
{if !empty($site.photos)}
{foreach from=$site.photos value=photo}
<a href="{$photo.src|realImgSrc:'gallery':'normal':$photo.altText}" rel="galleryPhotos" style="display:none;" id="mediumImageLink{$photo.photoId}"><img src="{$photo.src|realImgSrc:'gallery':'medium'}" alt="{$photo.altText}" class="mediumImage" /></a>
{/foreach}
<div class="site-details-card">
<h2 class="site-details-card-header">{'siteDetails_gallery'|lang}</h2>
<div class="site-details-card-body">
<div class="site-gallery-nano-grid">
{foreach from=$site.photos value=photo}
<img src="{$photo.src|realImgSrc:'gallery':'nano'}" photoId="{$photo.photoId}" mediumSrc="{$photo.src|realImgSrc:'gallery':'medium'}" normalSrc="{$photo.src|realImgSrc:'gallery':'normal'}" alt="" class="nanoImage" />
{/foreach}
</div>
</div>
</div>
{elseif $setting.sitesImages && empty($site.photos) && !$siteLogoUrl}
<div class="site-details-card">
<div class="site-details-card-body" style="text-align:center">
<img src="{$site.imageSrc}" alt="{$site.siteTitle}" class="site-thumbnail" width="640" height="480" />
</div>
</div>
{/if}

{* Description *}
<div class="site-details-card">
<h2 class="site-details-card-header">{'siteDetails_description_label'|lang}</h2>
<div class="site-details-card-body site-description">
{if $site.htmlModeEnabled}
{$site.description|htmlspecialchars_decode|nl2br}
{else}
{$site.description|nl2br}
{/if}
</div>
</div>

{* Liens profonds : en nofollow, comme le lien principal, tant que la fiche n'est pas revendiquée (avant la 1.4.0,
   ils restaient suivis) *}
{if $site.deepLink1Url || $site.deepLink2Url || $site.deepLink3Url}
<div class="site-details-card">
<h2 class="site-details-card-header">{'siteDetails_deep_links_label'|lang}</h2>
<div class="site-details-card-body">
<ul class="site-deep-links">
{if $site.deepLink1Url}<li><a href="{$site.deepLink1Url|escape:'htmlall'}" target="_blank" rel="noopener{if $site.unclaimed == '1'} nofollow{/if}">{$site.deepLink1Anchor|escape:'htmlall'}</a></li>{/if}
{if $site.deepLink2Url}<li><a href="{$site.deepLink2Url|escape:'htmlall'}" target="_blank" rel="noopener{if $site.unclaimed == '1'} nofollow{/if}">{$site.deepLink2Anchor|escape:'htmlall'}</a></li>{/if}
{if $site.deepLink3Url}<li><a href="{$site.deepLink3Url|escape:'htmlall'}" target="_blank" rel="noopener{if $site.unclaimed == '1'} nofollow{/if}">{$site.deepLink3Anchor|escape:'htmlall'}</a></li>{/if}
</ul>
</div>
</div>
{/if}

{* Site information *}
<div class="site-details-card">
<h2 class="site-details-card-header">{'siteDetails_info_section'|lang}</h2>
<div class="site-details-card-body">


{if $site.returnBond != ''}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_backlink'|lang}</span>
<span class="site-meta-value"><a href="{$site.returnBond}" class="link_black_grey" target="_blank" rel="nofollow">{$site.returnBond|domain}</a></span>
</div>
{/if}

{if $site.areaServed}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_area_served'|lang}</span>
<span class="site-meta-value">{$site.areaServed}</span>
</div>
{/if}

{if $site.priceRange}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_price_range'|lang}</span>
<span class="site-meta-value">{$site.priceRange}</span>
</div>
{/if}

{if $site.siret}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_siret'|lang}</span>
<span class="site-meta-value">{$site.siret}{if $siretBadgeTooltip} <span class="verified-badge" data-tooltip="{$siretBadgeTooltip}">&#10003; {'siteDetails_verified_company'|lang}</span>{/if}</span>
</div>
{/if}

<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_validation_date'|lang}</span>
<span class="site-meta-value">{$site.creationDate|strtotime|date:$setting.dateFormat}</span>
</div>

<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_hits'|lang}</span>
<span class="site-meta-value">{$site.visitsCount}</span>
</div>

<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_rate'|lang}</span>
<span class="site-meta-value">
{assign var='roundedVotesAverage' value=$site.votesAverage|round}
<span aria-hidden="true">{for start=1 stop=6 step=1 value=i}<input name="starmain" type="radio" value="{$i}" class="star" disabled="disabled" {if $roundedVotesAverage == $i}checked="checked"{/if}/>{/for}</span>&nbsp;{$site.votesAverage}/5 {'siteDetails_for'|lang} {$site.votesCount} {'siteDetails__rate'|lang}
</span>
</div>

{if $setting.commentsEnabled}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_comments'|lang}</span>
<span class="site-meta-value">{$site.commentsCount}</span>
</div>
{/if}

{if $setting.keywordsEnabled && !empty($site.keywords)}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_keywords_label'|lang}</span>
<span class="site-meta-value">
{foreach from=$site.keywords value=keyword}
<a href="{$keyword|objurl:'keyword'}" class="keyword-tag">{$keyword.keyword}</a>
{/foreach}
</span>
</div>
{/if}

</div>
</div>

{* Extra fields *}
{if !empty($site.extraFields)}
<div class="site-details-card">
<h2 class="site-details-card-header">{'siteDetails_extra_fields_label'|lang}</h2>
<div class="site-details-card-body">
{foreach from=$site.extraFields value=extraField}
{if $extraField.label || $extraField.value}
<div class="site-meta-row">
<span class="site-meta-label">{$extraField.name}</span>
<span class="site-meta-value">
{assign var="fieldType" value=$extraField.type}
{if $fieldType == "select" || $fieldType == "radio"}
{$extraField.label}
{elseif $fieldType == "checkbox"}
{foreach from=$extraField.label value=checked name=checkedBoxes}{if $templatelite.foreach.checkedBoxes.iteration > 1}, {/if}{$checked}{/foreach}
{elseif $fieldType == "url"}
<a href="{$extraField.value.url}"{if !empty($extraField.config.nofollow) || $site.unclaimed == '1'} rel="nofollow"{/if}>{if !empty($extraField.config.anchor) && !empty($extraField.value.anchor)}{$extraField.value.anchor}{else}{$extraField.value.url}{/if}</a>
{elseif $fieldType == "file"}
<a href="{"/uploads/files/$extraField.value.fileSrc"|resurl}" target="_blank">{$extraField.value.title}</a>
{elseif $fieldType == "text" || $fieldType == "textarea" || $fieldType == "range"}
{$extraField.value}
{/if}
{if $extraField.suffix} {$extraField.suffix}{/if}
</span>
</div>
{/if}
{/foreach}
</div>
</div>
{/if}

</div>
{* ============ END LEFT COLUMN ============ *}

{* ============ RIGHT: SCORE SIDEBAR ============ *}
<div class="site-score-panel">
<div class="site-details-card">

{* Score circle *}
<div class="score-circle-wrap">
{if $site.qualityScore}
<div class="score-circle score-color-{$site.qualityScore}" style="--score-pct:{$scorePct}">
<span class="score-circle-inner">{$site.qualityScore}<small>/5</small></span>
</div>
<div class="score-stars-display" aria-hidden="true">
{for start=1 stop=6 step=1 value=si}{if $si <= $site.qualityScore}<span style="color:#fbbf24">&#9733;</span>{else}<span style="color:var(--color-border-dark)">&#9734;</span>{/if}{/for}
</div>
<div class="score-label">{'siteDetails_quality_score'|lang}</div>
{else}
<div class="score-circle score-color-0" style="--score-pct:0">
<span class="score-circle-inner" style="font-size:1rem;color:var(--color-text-muted)">N/A<small>&nbsp;</small></span>
</div>
<div class="score-label" style="margin-top:6px">{'siteDetails_quality_score'|lang}</div>
<div style="font-size:0.75rem;color:var(--color-text-muted);margin-top:4px">{'siteDetails_score_not_yet'|lang}</div>
{/if}
</div>

{* PageRank calculé par Super Webmaster (note sur 10, mise à jour une fois par mois) *}
{if $swPageRank}
<div class="sw-pagerank">
<div class="sw-pagerank__value">{$swPageRank.value}<small>/10</small></div>
<div class="score-label">{'swPageRank_label'|lang}</div>
<a class="sw-pagerank__by" href="{$swPageRank.url}" target="_blank" rel="nofollow noopener" title="{'swPageRank_title'|lang}">{'swPageRank_by'|lang}</a>
</div>
{/if}

{* Détail du score (SEO, GEO, E-E-A-T) : seulement pour le webmaster de la fiche et l'équipe (SiteController) *}
{if $scoreBreakdown && $showScoreDetails}
<div class="score-breakdown">
<div class="score-section-title">{'siteDetails_score_breakdown'|lang} &mdash; <span class="score-total-pts">{$scoreBreakdown.total}/{$scoreBreakdown.totalMax} pts</span></div>
{foreach from=$scoreBreakdown.categories value=cat}
<div class="score-cat-block">
<div class="score-cat-header">
<span class="score-cat-label">{$cat.label}</span>
<span class="score-cat-pts">{$cat.earned}/{$cat.max}</span>
</div>
{foreach from=$cat.items value=item}
<div class="score-item-row">
<span class="eeat-icon {if $item.ok}ok{elseif !empty($item.pending)}pending{else}ko{/if}">{if $item.ok}&#10003;{elseif !empty($item.pending)}&#8230;{else}&#10007;{/if}</span>
<span class="score-item-label">{$item.label}</span>
<span class="score-item-pts {if $item.ok}ok{elseif !empty($item.pending)}pending{else}ko{/if}">+{$item.pts}</span>
</div>
{/foreach}
</div>
{/foreach}
</div>
{/if}


</div>
</div>
{* ============ END RIGHT SIDEBAR ============ *}

</div>
{* ============ END MAIN GRID ============ *}

{sponsored slot="site"}
{displayAd place="underInformationOfWebsite"}
{displayAd place="underInformationGoogle"}

{* ================================================
   RSS SECTION
   ================================================ *}
{if $setting.remoteRssParsingEnabled && ($site.rssFeedOfSite != '' && $site.rssTitle != '')}
<div class="site-section-block">
<div class="site-details-card">
<h2 class="site-details-card-header">{'siteDetails_rss_feed'|lang} &mdash; <a href="{$site.rssFeedOfSite}" class="link_black_blue_b_u">{$site.rssTitle}</a></h2>
<div class="site-details-card-body">
{if !empty($remoteRss)}
{foreach from=$remoteRss.items value=item}
<div class="rss-item">
<a href="{$item.link}" class="link_black_blue_b_u" target="_blank">{$item.title|truncate:$setting.numberOfCharactersForRssParsing}</a>
{if isset($item.description)}<p style="margin:4px 0 0;font-size:0.85rem;color:var(--color-text-muted)">{$item.description|truncate:$setting.numberOfCharactersForRssParsing}</p>{/if}
</div>
{/foreach}
{/if}
</div>
</div>
</div>
{/if}

{displayAd place="underInformationFluxRss"}

{* ================================================
   COMPANY INFO SECTION
   ================================================ *}
{if $setting.companyInfoEnabled && ($site.address != '' || $site.zipCode != '' || $site.city != '' || $site.country != '' || $site.phoneNumber != '' || $site.whatsapp != '' || !empty($openingHoursData) || $site.yearFounded || $site.socialLinkedIn != '' || $site.socialFacebook != '' || $site.socialInstagram != '' || $site.socialTwitter != '' || $site.reviewsUrl != '' || $site.legalUrl != '' || $site.privacyUrl != '' || $site.founderName != '')}
<div class="site-section-block">
<div class="site-details-card">
<h2 class="site-details-card-header">{'siteDetails_company_information'|lang}: {$site.siteTitle}</h2>
<div class="site-details-card-body">

{if $site.address != ''}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_adress'|lang}</span>
<span class="site-meta-value">{$site.address}{if $site.zipCode != ''}, {$site.zipCode}{/if}{if $site.city != ''} {$site.city}{/if}{if $site.country != ''} — {$site.country}{/if}</span>
</div>
{/if}

{if $site.phoneNumber != ''}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_phone_number'|lang}</span>
<span class="site-meta-value"><a href="tel:{$site.phoneNumber|escape:'htmlall'}" class="link_black_grey">{$site.phoneNumber}</a></span>
</div>
{/if}

{if $site.whatsapp != ''}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_whatsapp'|lang}</span>
<span class="site-meta-value"><a href="https://wa.me/{$site.whatsapp|regex_replace:'/[^0-9+]/':''}" class="link_black_grey" target="_blank" rel="nofollow">{$site.whatsapp}</a></span>
</div>
{/if}

{if !empty($openingHoursData)}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_opening_hours'|lang}</span>
<span class="site-meta-value">
<table class="oh-display-table">
{foreach from=$openingHoursData value=ohRow}
<tr>
<td class="oh-display-day {if $ohRow.open}oh-display-today{else}oh-display-closed-txt{/if}">
{switch from=$ohRow.key}
{case value="Mo"}{'oh_monday'|lang}{case value="Tu"}{'oh_tuesday'|lang}{case value="We"}{'oh_wednesday'|lang}{case value="Th"}{'oh_thursday'|lang}{case value="Fr"}{'oh_friday'|lang}{case value="Sa"}{'oh_saturday'|lang}{case value="Su"}{'oh_sunday'|lang}
{/switch}
</td>
<td>
{if $ohRow.open}{$ohRow.from} &mdash; {$ohRow.to}{else}<span class="oh-display-closed-txt">{'oh_closed'|lang}</span>{/if}
</td>
</tr>
{/foreach}
</table>
</span>
</div>
{/if}

{if $site.yearFounded}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_year_founded'|lang}</span>
<span class="site-meta-value">{$site.yearFounded}</span>
</div>
{/if}

{if $site.socialLinkedIn != '' || $site.socialFacebook != '' || $site.socialInstagram != '' || $site.socialTwitter != ''}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_social_networks'|lang}</span>
<span class="site-meta-value">
{if $site.socialLinkedIn != ''}<a href="{$site.socialLinkedIn|escape:'htmlall'}" class="link_black_grey" target="_blank" rel="nofollow">LinkedIn</a> {/if}
{if $site.socialFacebook != ''}<a href="{$site.socialFacebook|escape:'htmlall'}" class="link_black_grey" target="_blank" rel="nofollow">Facebook</a> {/if}
{if $site.socialInstagram != ''}<a href="{$site.socialInstagram|escape:'htmlall'}" class="link_black_grey" target="_blank" rel="nofollow">Instagram</a> {/if}
{if $site.socialTwitter != ''}<a href="{$site.socialTwitter|escape:'htmlall'}" class="link_black_grey" target="_blank" rel="nofollow">X / Twitter</a>{/if}
</span>
</div>
{/if}

{if $site.reviewsUrl != ''}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_reviews_url'|lang}</span>
<span class="site-meta-value"><a href="{$site.reviewsUrl|escape:'htmlall'}" class="link_black_grey" target="_blank" rel="nofollow">{'siteDetails_see_reviews'|lang}</a></span>
</div>
{/if}

{if $site.legalUrl != '' || $site.privacyUrl != ''}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_legal_links'|lang}</span>
<span class="site-meta-value">
{if $site.legalUrl != ''}<a href="{$site.legalUrl|escape:'htmlall'}" class="link_black_grey" target="_blank" rel="nofollow">{'siteDetails_legal_url'|lang}</a> {/if}
{if $site.privacyUrl != ''}<a href="{$site.privacyUrl|escape:'htmlall'}" class="link_black_grey" target="_blank" rel="nofollow">{'siteDetails_privacy_url'|lang}</a>{/if}
</span>
</div>
{/if}

{if $site.founderName != ''}
<div class="site-meta-row">
<span class="site-meta-label">{'siteDetails_founder'|lang}</span>
<span class="site-meta-value">
{$site.founderName|escape:'htmlall'}
{if $site.founderRole != ''}&nbsp;<span style="color:var(--color-text-muted);font-size:0.85rem">— {$site.founderRole|escape:'htmlall'}</span>{/if}
</span>
</div>
{/if}

{if !empty($siteMap)}
<div class="site-map" id="site-map">
<button type="button" class="site-map-load" data-src="{$siteMap.embed}" data-title="{'siteMap_iframe_title'|lang}">
<span class="site-map-load-label">{'siteMap_show'|lang}</span>
{if !$siteMap.precise}<span class="site-map-load-note">{'siteMap_note_city'|lang}</span>{/if}
</button>
<p class="site-map-links"><a href="{$siteMap.link}" target="_blank" rel="noopener">{'siteMap_open'|lang}</a></p>
</div>
{literal}<script>
(function () {
  var b = document.querySelector('#site-map .site-map-load');
  if (!b) return;
  b.addEventListener('click', function () {
    var f = document.createElement('iframe');
    f.title = b.getAttribute('data-title');
    f.referrerPolicy = 'no-referrer';
    b.parentNode.replaceChild(f, b);
    // Adresse donnée une fois le cadre à sa taille : le plan se centre sur toute la largeur
    requestAnimationFrame(function () { f.src = b.getAttribute('data-src'); });
  });
}());
</script>{/literal}
{/if}

</div>
</div>
</div>
{displayAd place="underInformationCompany"}
{/if}


{* ================================================
   COMMENTS SECTION
   ================================================ *}
{if !empty($site.comments)}
<div class="site-section-block" id="commentPost">
<div class="site-details-card">
<h2 class="site-details-card-header">{'siteDetails_comments'|lang}: {$site.siteTitle}</h2>
<div class="site-details-card-body">
<div class="comments-list">
{foreach from=$site.comments value=comment}
<div class="comment-item">
<div class="comment-meta">
<span class="comment-author">{$comment.pseudo}</span>{if $comment.userId}<span class="comment-verified">{'review_verified'|lang}</span>{/if}
<span class="comment-date">{'siteDetails_wrote_on'|lang} {$comment.date|strtotime|date:$setting.dateFormat}</span>
</div>
{if $comment.rating != ""}
<div class="comment-rating">
{for start=1 stop=6 step=1 value=ci}{if $ci <= $comment.rating}&#9733;{else}&#9734;{/if}{/for}
<span style="font-size:0.8rem;color:var(--color-text-muted)"> {$comment.rating}/5</span>
</div>
{/if}
<div class="comment-text">{$comment.text|nl2br}</div>
</div>
{/foreach}
</div>
</div>
</div>
</div>
{/if}

{* ================================================
   RELATED SITES
   ================================================ *}
{if !empty($site.randomSites)}
<div class="site-section-block">
<div class="site-details-card">
<h2 class="site-details-card-header">{'siteDetails_related_sites'|lang} {$site.siteTitle}</h2>
<div class="site-details-card-body">
<div class="related-sites-grid">
{foreach from=$site.randomSites value=randomSite}
<div class="related-site-card">
<a href="{$randomSite|objurl:'siteDetails'}" title="{$randomSite.siteTitle}">{$randomSite.siteTitle}</a>
<div class="related-site-desc">{$randomSite.description|htmlspecialchars_decode|strip_tags|truncate:$setting.randomSitesInDetailsDescriptionLength}</div>
</div>
{/foreach}
</div>
</div>
</div>
</div>
{displayAd place="underThematicCloseWebsite"}
{/if}

{* ================================================
   SCHEMA.ORG JSON-LD
   ================================================ *}
{* Construites dans SiteController::buildSiteJsonLd() *}
{if $siteJsonLd}
<script type="application/ld+json">
{$siteJsonLd|htmlspecialchars_decode}
</script>
{/if}

{include file="includes/footer.tpl"}
