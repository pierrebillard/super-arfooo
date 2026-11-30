/* Super Arfooo - administration : lettre d'information, texte dans l'éditeur et envoi en tâche de fond */
$(function () {
    tinyMCE.execCommand('mceAddControl', false, 'emailText');
    $.backgroundTask('newsletter');
});
