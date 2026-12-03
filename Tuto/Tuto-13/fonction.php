<?php
// index.php — Contrôleur de la page d'accueil du Blog

// 1. Charger le module de fonctions



function get_derniers_articles() {
    return [
    [ 'id' => 1, 'titre' => 'Comment structurer ses composants UI...', ],
    [ 'id' => 2, 'titre' => 'Maîtriser les micro-interactions UX...', ]
];
}

function get_categories() {
   return [
    ['id' => 1, 'libelle' => 'Développement'],
    ['id' => 2, 'libelle' => 'Design UI/UX']
];
}

// 3. Charger le template d'affichage

?>