<nav id="menutop2" aria-label="{'includesHeader_menu'|lang}">
<ul>
<li id="index"><a href="{$setting.siteRootUrl}">{'menuMenuheader_directory'|lang}</a></li>
{if !empty($setting.newsEnabled)}<li id="news"><a href="{'/site/news'|url}">{'menuMenuheader_news'|lang}</a></li>
{/if}
{if !empty($setting.topRankEnabled)}<li id="toprank"><a href="{'/site/topRank'|url}">{'menuMenuheader_top_rank'|lang}</a></li>
{/if}
{if !empty($setting.allCategoriesPageEnabled)}<li id="cat"><a href="{'/category/showAll'|url}">{'menuMenuheader_categories'|lang}</a></li>
{/if}
{if !empty($setting.geoEnabled)}<li id="geo"><a href="{'/geo/index'|url}">{'menuMenuheader_geo'|lang}</a></li>
{/if}
{if !empty($hasGuides)}<li id="guides"><a href="{'/guide'|url}">{'menuMenuheader_guides'|lang}</a></li>
{/if}
{if !empty($hasBlog)}<li id="blog"><a href="{'/guide/blog'|url}">{'menuMenuheader_blog'|lang}</a></li>
{/if}
{if isset($session.role) && $session.role == "administrator"}<li id="account"><a href="{'/admin'|url}">{'menuMenuheader_admin'|lang}</a></li>
{elseif isset($session.role) && $session.role == "moderator"}<li id="account"><a href="{'/moderation'|url}">{'menuMenuheader_moderation'|lang}</a></li>
{else}<li id="account"><a href="{if isset($session.role) && $session.role == "webmaster"}{'/webmaster/manage'|url}{else}{'/webmaster/login'|url}{/if}">{if isset($session.role) && $session.role == "webmaster"}{'menuMenuheader_account'|lang}{else}{'menuMenuheader_login'|lang}{/if}</a></li>
{/if}
<li id="add"><a href="{submitSiteUrl}">{'menuMenuheader_submit_website'|lang}</a></li>
</ul>
</nav>
