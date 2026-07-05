<?php

function montantObligatoire($montant)
{
    $erreurs = [];

    if (empty($montant)) {
        $erreurs[] = "Le montant est obligatoire.";
    }

    return $erreurs;
}

function montantValide($montant)
{
    $erreurs = [];

    if ($montant <= 0) {
        $erreurs[] = "Le montant doit être supérieur à 0.";
    }

    return $erreurs;
}