<?php
   $missions =[
    [
        "Etape" => 1 ,
        "Intitulé technique de l'action" =>"Déclarer le tableau d’articles en PHP",
        "Fichier cible" =>"data/articles.php",
        "Condition pour passer à l'étape suivante" => "Le fichier contient un tableau articles avec 3 entrées valides.",
    ],

    [
        "Etape" => 2 ,
        "Intitulé technique de l'action" =>"	Écrire la fonction de formatage d’un article",
        "Fichier cible" =>"includes/functions.php",
        "Condition pour passer à l'étape suivante" => "La fonction prend un article en paramètre et renvoie du HTML propre.",
    ],

    [
        "Etape" => 3 ,
        "Intitulé technique de l'action" =>"Inclure les données et boucler dans la page",
        "Fichier cible" =>"index.php",
         "Condition pour passer à l'étape suivante" => "La boucle foreach parcourt le tableau sans erreur de syntaxe.",
    ],
      
    [
        "Etape" => 4 ,
        "Intitulé technique de l'action" =>"Recette visuelle et test dans le navigateur",
        "Fichier cible" =>"Navigateur Web",
         "Condition pour passer à l'étape suivante"=> "Les 3 articles apparaissent à l’écran avec leur titre et résumé.",
    ]

   ]



?>