<?php


function chargerLivres(string $cheminFichier)
{

    if (!file_exists($cheminFichier)) {
        return [];
    }

    $contenuJson = file_get_contents($cheminFichier);
    $livres = json_decode($contenuJson, true);

    return is_array($livres) ? $livres : [];
}


function filtrerLivresDisponibles($livres)
{
    $livredisponible=0;

    foreach ($livres as $livre) {
        if ($livre["disponible"] == true) {
        $livredisponible++;
        }
    }

    
}


function filtrerLivresApresAnnee( $livres,  $anneeMin = 2010)
{
    
    $livresRecents = [];



    return $livresRecents;
}


function compterLivres( $livres)
{
    return count($livres);
}

$tousLesLivres = chargerLivres(__DIR__ . '/data/livres.json');

$totalCatalogue = compterLivres($tousLesLivres);



$livresDisponibles = filtrerLivresDisponibles($tousLesLivres);
$livresAffiches = filtrerLivresApresAnnee($livresDisponibles, 2010);




require "index-template.php";


