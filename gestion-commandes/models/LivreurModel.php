<?php

$livreurs = [
    ['id' => 1, 'nom' => 'Ali'],
    ['id' => 2, 'nom' => 'Seynabou']
];

function getLivreurs(): array
{
    global $livreurs;

    return $livreurs;
}

function afficherLivreurs($livreurs)
{
    foreach ($livreurs as $livreur) {

        echo $livreur["id"]." - ".$livreur["nom"]."\n";

    }
}

function rechercherLivreur($livreurs, $id)
{
    foreach ($livreurs as $livreur) {

        if ($livreur["id"] == $id) {
            return $livreur;
        }

    }

    return null;
}

function confirmerLivraison(&$commandes, $idCommande)
{
    foreach ($commandes as &$commande) {

        if ($commande["id"] == $idCommande) {

            $commande["statut"] = "Livrée";

            return true;
        }

    }

    return false;
}