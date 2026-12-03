<?php
require_once 'fonction.php';
// 2. Préparer les données pour la vue
$articles = get_categories();
$categories = get_derniers_articles();

require 'index-template.php';

?>
