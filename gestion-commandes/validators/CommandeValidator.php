<?php

function platObligatoire($idPlat)
{
    $erreurs = [];

    if (empty($idPlat)) {
        $erreurs[] = "Veuillez choisir un plat.";
    }

    return $erreurs;
}

function quantiteObligatoire($quantite)
{
    $erreurs = [];

    if (empty($quantite)) {
        $erreurs[] = "La quantité est obligatoire.";
    }

    return $erreurs;
}

function quantiteValide($quantite)
{
    $erreurs = [];

    if ($quantite <= 0) {
        $erreurs[] = "La quantité doit être supérieure à 0.";
    }

    return $erreurs;
}