{* Avancement d'une tâche de fond, tenu à jour par jquery.backgroundTask.js : état, pourcentage, compteur, barre.
   Paramètres : taskCountKey (clé de langue du compteur), taskBarWidth (largeur de la barre, « 100% » ou « 250px ») *}
<div style="display:none" id="progressInformation">
{'siteErrorCode_status'|lang}: <b><span id="taskStatus" data-active="{'task_status_active'|lang}" data-pause="{'task_status_pause'|lang}" data-finish="{'task_status_finish'|lang}"> </span></b> &nbsp;
{'siteErrorCode_progress'|lang}: <b><span id="taskPercentage">0%</span></b> &nbsp;
{$taskCountKey|t}: <b><span id="taskParsedItems">0</span></b>
<br/>
<div style="width:{$taskBarWidth};border: 1px solid #000; background: #fff; height: 10px;display:none" id="progressBarOutline">
	<div style="width:0%; background: #7AB; height: 100%" id="progressBar"></div>
</div>
<br/>
</div>
