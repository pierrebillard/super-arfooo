{capture assign="crumbs"}<a href="{'/admin/user'|url}">{'menuMenuHeader_users'|lang}</a> &gt; <a href="{'/admin/user/newsletterEmail'|url}">{'menuLeftUsers_export_email'|lang}</a>{/capture}
{capture assign="h1"}{'userNewsletterEmail_h1'|lang}: {$newsletterEmailsCount}{/capture}
{include file='includes/pageTop.tpl' page="user" menu="users" title="{'userNewsletterEmail_html_title'|lang}"}

<div class="column_in">
{'userNewsletterEmail_desc1'|lang}
</div>

{* Export des abonnés en fichier, une adresse par ligne *}
<div class="title_h_2">
<h2>{'userNewsletterEmail_h2_export'|lang}</h2>
</div>
<div class="column_in">
<form action="{'/admin/user/exportNewsletterEmail'|url}" method="post">
<input class="button" type="submit" name="Start" value="{'userNewsletterEmail_dl_export'|lang}" />
</form>
</div>

{* Import d'un fichier d'adresses, qui remplace la liste des abonnés *}
<div class="title_h_2">
<h2>{'userNewsletterEmail_h2_import'|lang}</h2>
</div>
<div class="column_in_table2">
<form action="{'/admin/user/importNewsletterEmail'|url}" method="post" enctype="multipart/form-data">
<table class="table2" cellspacing="1">
<tbody>
{capture assign="rowField"}<input type="file" class="input_text_medium" style="width:247px;" name="csvFile" />{/capture}
{include file='includes/row.tpl' rowKey="userNewsletterEmail_csv_file"}
{capture assign="rowField"}<input type="submit" class="button" value="{'userNewsletterEmail_import_email'|lang}" />{/capture}
{include file='includes/row.tpl'}
</tbody>
</table>
</form>
</div>

{include file='includes/footer.tpl'}
