{* Réglages servis aux scripts de toutes les pages (/javascript/config), préparés par JavascriptController :
   setting (réglages de l'annuaire et textes traduits), _t(texte) et AppRouter.getRewrittedUrl(chemin). *}
var setting = {$scriptSettings|htmlspecialchars_decode};
{literal}
/** Texte traduit ; le texte demandé lui-même quand il n'a pas de traduction */
function _t(phrase) {
    return setting.lang[phrase] || phrase;
}

/** Adresse complète d'un chemin de l'annuaire, par exemple "/site/visit" */
var AppRouter = {
    getRewrittedUrl: function (path) {
        return setting.siteRootUrl + (setting.urlRewriting ? "" : "/index.php") + path;
    }
};
{/literal}
