<?php

$plats = [

    [
        "id" => 1,
        "nom" => "Pizza",
        "prix" => 5000
    ],

    [
        "id" => 2,
        "nom" => "Burger",
        "prix" => 3500
    ]

];

function getPlats()
{
    global $plats;

    return $plats;
}

function ajouterPlat($plat)
{
    global $plats;

    $plats[] = $plat;
}

function afficherPlats()
{
    global $plats;

    foreach ($plats as $plat) {

        echo $plat["id"]." - ";
        echo $plat["nom"]." - ";
        echo $plat["prix"]." FCFA\n";

    }
}




function supprimerPlat(&$plats, $id)
{
    foreach ($plats as $cle => $plat) {

        if ($plat["id"] == $id) {
            unset($plats[$cle]);
            return true;
        }

    }

    return false;
}