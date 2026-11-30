{capture assign="crumbs"}<a href="{'/admin/user'|url}">{'menuMenuHeader_users'|lang}</a> &gt; <a href="{'/admin/user/banEmail'|url}">{'menuLeftUsers_ban_email'|lang}</a>{/capture}
{capture assign="h1"}{'userBanEmail_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="user" menu="users" title="{'userBanEmail_html_title'|lang}"}

<div class="column_in">
{'userBanEmail_desc1'|lang}<br />
{'userBanEmail_desc2'|lang}
</div>

{* Adresses e-mail interdites à l'inscription *}
{include file='includes/banForms.tpl' banLabelKey="userBanEmail_emails" banOptions=$bannedEmails banAddTitleKey="userBanEmail_h1" banAddAction="/admin/user/saveNewEmailBan" banAddName="bannedEmails" banAddButtonKey="tagBan_button_ban_tags" banRemoveTitleKey="userBanEmail_unban_emails" banRemoveAction="/admin/user/deleteEmailBan" banRemoveName="unbanEmails" banRemoveButtonKey="tagBan_button_unban_tags"}

{include file='includes/footer.tpl'}
