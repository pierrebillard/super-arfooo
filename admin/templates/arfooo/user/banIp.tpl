{capture assign="crumbs"}<a href="{'/admin/user'|url}">{'menuMenuHeader_users'|lang}</a> &gt; <a href="{'/admin/user/banIp'|url}">{'menuLeftUsers_ban_ip'|lang}</a>{/capture}
{capture assign="h1"}{'userBanIp_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="user" menu="users" title="{'userBanIp_html_title'|lang}"}

<div class="column_in">
{'userBanIp_desc1'|lang}<br />
{'userBanIp_desc2'|lang}
</div>

{* Adresses IP interdites (« * » remplace une partie de l'adresse) *}
{include file='includes/banForms.tpl' banLabelKey="userBanIp_ip" banOptions=$bannedIps banAddTitleKey="userBanIp_h1" banAddAction="/admin/user/saveNewIpBan" banAddName="bannedIps" banAddButtonKey="tagBan_button_ban_tags" banRemoveTitleKey="userBanIp_unban_ip" banRemoveAction="/admin/user/deleteIpBan" banRemoveName="unbanIps" banRemoveButtonKey="tagBan_button_unban_tags"}

{include file='includes/footer.tpl'}
