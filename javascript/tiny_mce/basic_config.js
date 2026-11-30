tinyMCE.init({
  mode : "none",
  // Langue de la page (<html lang="fr">) : français ou anglais, les deux seules traductions livrées
  language : /^fr/i.test(document.documentElement.lang || "") ? "fr" : "en",
  theme : "advanced",
  skin : "o2k7",
  plugins : "inlinepopups,fullscreen",
  theme_advanced_buttons1 : "fontselect,fontsizeselect,|,bold,italic,underline,|,forecolor,backcolor,|,fullscreen",
  theme_advanced_buttons2 : "justifyleft,justifycenter,justifyright,justifyfull,|,indent,outdent,|,bullist,numlist,|,link,unlink,image,|,removeformat,charmap,cleanup,code",
  theme_advanced_buttons3 : "",
  theme_advanced_toolbar_location : "top",
  theme_advanced_toolbar_align : "left",
  convert_fonts_to_spans : true,
  font_size_style_values : "11px,13px,15px,16px,17px,18px,19px",
  convert_urls : false,
  forced_root_block : false,
  force_br_newlines : true,
  force_p_newlines : false,
  // Toute la largeur de la colonne, comme guide_config.js : 360 pixels laissaient un éditeur étroit dans
  // l'administration et le faisaient déborder sur un téléphone
  width : "100%",
  height : "320"
});
