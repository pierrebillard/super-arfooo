{capture assign="crumbs"}<a href="{'/admin/user'|url}">{'menuMenuHeader_users'|lang}</a> &gt; <a href="{'/admin/tag/banTag'|url}">{'menuLeftUsers_ban_tags'|lang}</a>{/capture}
{capture assign="h1"}{'tagBan_h1'|lang}{/capture}
{include file='includes/pageTop.tpl' page="user" menu="users" title="{'tagBan_html_title'|lang}"}

<div class="column_in">
{'tagBan_desc1'|lang}<br />
{'tagBan_desc2'|lang}
</div>

{* Expressions interdites dans les tags *}
{include file='includes/banForms.tpl' banLabelKey="tagBan_tags" banOptions=$bannedTags banAddTitleKey="tagBan_h1" banAddAction="/admin/tag/saveNewTagBan" banAddName="bannedTags" banAddButtonKey="tagBan_button_ban_tags" banRemoveTitleKey="tagBan_remove_title" banRemoveAction="/admin/tag/deleteTagBan" banRemoveName="unbanTags" banRemoveButtonKey="tagBan_button_unban_tags"}

{include file='includes/footer.tpl'}
