<?php

function livreurObligatoire($idLivreur)
{
    $erreurs = [];

    if (empty($idLivreur)) {
        $erreurs[] = "Veuillez choisir un livreur.";
    }

    return $erreurs;
}

function commandeObligatoire($idCommande)
{
    $erreurs = [];

    if (empty($idCommande)) {
        $erreurs[] = "Veuillez choisir une commande.";
    }

    return $erreurs;
}