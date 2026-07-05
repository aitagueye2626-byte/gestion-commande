<?php

function emailObligatoire($email)
{
    $erreurs = [];

    if (empty($email)) {
        $erreurs[] = "L'email est obligatoire.";
    }

    return $erreurs;
}

function emailValide($email)
{
    $erreurs = [];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'email est invalide.";
    }

    return $erreurs;
}

function motDePasseObligatoire($motDePasse)
{
    $erreurs = [];

    if (empty($motDePasse)) {
        $erreurs[] = "Le mot de passe est obligatoire.";
    }

    return $erreurs;
}

function motDePasseValide($motDePasse)
{
    $erreurs = [];

    if (strlen($motDePasse) < 4) {
        $erreurs[] = "Le mot de passe doit contenir au moins 4 caractères.";
    }

    return $erreurs;
}