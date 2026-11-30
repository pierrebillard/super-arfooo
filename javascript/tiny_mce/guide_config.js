/* Éditeur du texte d'un guide (administration, Annuaire > Guides) : intertitres, listes, citations, tableaux,
   liens et images. Le titre du guide est le seul h1 de la page : l'éditeur propose les niveaux 2 à 4.
   Le texte est nettoyé à l'enregistrement (components/HtmlFilter.php, getArticleHtml). */
tinyMCE.init({
  mode : "none",
  // Langue de la page (<html lang="fr">) : français ou anglais, les deux seules traductions livrées
  language : /^fr/i.test(document.documentElement.lang || "") ? "fr" : "en",
  theme : "advanced",
  skin : "o2k7",
  plugins : "inlinepopups,fullscreen,table,paste",
  theme_advanced_buttons1 : "formatselect,|,bold,italic,|,bullist,numlist,blockquote,|,link,unlink,image,|,removeformat,code,fullscreen",
  theme_advanced_buttons2 : "undo,redo,|,table,row_before,row_after,delete_row,|,col_before,col_after,delete_col,|,charmap",
  theme_advanced_buttons3 : "",
  theme_advanced_blockformats : "p,h2,h3,h4",
  theme_advanced_toolbar_location : "top",
  theme_advanced_toolbar_align : "left",
  theme_advanced_statusbar_location : "bottom",
  theme_advanced_resizing : true,
  theme_advanced_resize_horizontal : false,
  // Paragraphes : une touche Entrée ouvre un nouveau paragraphe
  forced_root_block : "p",
  // Lettres accentuées gardées telles quelles (pas de &eacute;)
  entity_encoding : "raw",
  convert_urls : false,
  // Texte collé depuis un traitement de texte ou une page web : sans ses couleurs, polices et tailles
  paste_auto_cleanup_on_paste : true,
  paste_remove_styles : true,
  paste_remove_spans : true,
  table_default_border : 0,
  // Mise en page du texte dans l'éditeur, proche de celle de la page publique
  content_css : tinyMCE.baseURL + "/guide_content.css",
  width : "100%",
  height : "520"
});
