/**
 * Super Arfooo - compte un clic vers un site, au moment où le visiteur suit le lien
 * (liens « Visiter le site » : onclick="return visitSite(numéro)")
 *
 * Réécrit en novembre 2026. L'appel part en arrière-plan sans retenir le navigateur (sendBeacon) ; l'ancien
 * appel bloquait la page jusqu'à la réponse du serveur, ce que les navigateurs déconseillent et finiront
 * par refuser. Le script ne dépend plus des réglages de la page ni de jQuery : l'adresse de comptage est lue
 * sur l'attribut data-visit-url de la liste ou de la fiche (la page des tags, qui ne charge pas ces réglages,
 * ne comptait aucun clic).
 */
function visitSite(siteId) {
    var holder = document.querySelector('[data-visit-url]');
    if (!holder) {
        return true;
    }
    var url = holder.getAttribute('data-visit-url');
    var data = 'siteId=' + encodeURIComponent(siteId);
    var sent = false;
    if (navigator.sendBeacon && window.URLSearchParams) {
        sent = navigator.sendBeacon(url, new URLSearchParams(data));
    }
    if (!sent) {
        var request = new XMLHttpRequest();
        request.open('POST', url, true);
        request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        request.send(data);
    }
    return true;
}
