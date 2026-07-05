<?php

function nomPlatObligatoire($nom)
{
    $erreurs = [];

    if (empty($nom)) {
        $erreurs[] = "Le nom du plat est obligatoire.";
    }

    return $erreurs;
}

function descriptionPlatObligatoire($description)
{
    $erreurs = [];

    if (empty($description)) {
        $erreurs[] = "La description est obligatoire.";
    }

    return $erreurs;
}

function prixPlatObligatoire($prix)
{
    $erreurs = [];

    if (empty($prix)) {
        $erreurs[] = "Le prix est obligatoire.";
    }

    return $erreurs;
}

function prixPlatValide($prix)
{
    $erreurs = [];

    if (!is_numeric($prix)) {
        $erreurs[] = "Le prix doit être un nombre.";
    }

    return $erreurs;
}

function prixPositif($prix)
{
    $erreurs = [];

    if ($prix <= 0) {
        $erreurs[] = "Le prix doit être supérieur à zéro.";
    }

    return $erreurs;
}