/**
 * Super Arfooo - fiche d'un site : galerie de photos et fenêtres (signalement, contact)
 * Réécrit en novembre 2026.
 */
$(function () {
    // Survol d'une petite photo : la photo moyenne correspondante remplace celle qui était affichée
    var $shown = null;
    $("img.nanoImage").on("mouseover", function () {
        if ($shown) {
            $shown.hide();
        }
        $shown = $("#mediumImageLink" + $(this).attr("photoId")).show();
    }).first().trigger("mouseover");

    // Clic sur une photo moyenne : visionneuse sur toute la galerie. Ce module de 2010 reconnaît une liste
    // d'éléments à sa propriété « selector », que jQuery 3 n'a plus : sans elle, il s'ouvre tout seul au
    // chargement de la page. On la pose donc ici (jquery.livequery.js le faisait sans le dire).
    var $photos = $("a[rel='galleryPhotos']");
    $photos.selector = "a[rel='galleryPhotos']";
    $photos.colorbox({ maxWidth: "90%", maxHeight: "90%" });

    // Liens qui ouvrent leur page dans une fenêtre
    $("a.dialog").on("click", function () {
        $.popup.open(this.href, $(this).attr("title"));
        return false;
    });
});
