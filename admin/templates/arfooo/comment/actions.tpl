{* Actions sur un avis ($comment), traitées par admin/javascript/comment/CommentEditor.js d'après l'attribut rel *}
<input type="hidden" name="commentId" value="{$comment.commentId}"/>
<input type="hidden" name="remoteIp" value="{$comment.remoteIp}"/>
<a href="" title="Save comment" class="link_green" rel="save">{'link_save'|lang}</a> |
<a href="" title="Delete comment" class="link_red" rel="delete">{'link_delete'|lang}</a> |
<a href="" title="Ban IP" class="link_red" rel="banIp" >{'link_ban'|lang}</a>
