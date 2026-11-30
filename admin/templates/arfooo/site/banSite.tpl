{capture assign="crumbs"}<a href="{'/admin/user'|url}">{'menuMenuHeader_users'|lang}</a> &gt; <a href="{'/admin/site/banSite'|url}">{'menuLeftUsers_ban_website'|lang}</a>{/capture}
{capture assign="h1"}{'siteBanSite_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="user" menu="users" title="{'siteBanSite_html_title'|lang}"}

<div class="column_in">
{'siteBanSite_desc1'|lang}<br />
{'siteBanSite_desc2'|lang}
</div>

{* Domaines interdits à l'inscription *}
{include file='includes/banForms.tpl' banLabelKey="Websites" banOptions=$bannedSites banAddTitleKey="siteBanSite_h1" banAddAction="/admin/site/saveNewSiteBan" banAddName="bannedSites" banAddButtonKey="button_save" banRemoveTitleKey="siteBanSite_h2_unban" banRemoveAction="/admin/site/deleteSiteBan" banRemoveName="unbanSites" banRemoveButtonKey="button_save"}

{include file='includes/footer.tpl'}
