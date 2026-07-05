<?php
$commandes = [];


function verifierDisponibilite($plats, $id)
{
    foreach ($plats as $plat) {

        if ($plat["id"] == $id) {
            return true;
        }

    }

    return false;
}

function calculerMontant($panier)
{
    $montant = 0;

    foreach ($panier as $plat) {
        $montant += $plat["prix"];
    }

    return $montant;
}

function enregistrerCommande(&$commandes, $commande)
{
    $commandes[] = $commande;
}

function modifierStatut(&$commandes, $id, $statut)
{
    foreach ($commandes as &$commande) {

        if ($commande["id"] == $id) {
            $commande["statut"] = $statut;
            return true;
        }

    }

    return false;
}

function affecterLivreur(&$commandes, $idCommande, $livreur)
{
    foreach ($commandes as &$commande) {

        if ($commande["id"] == $idCommande) {

            $commande["livreur"] = $livreur;

            return true;
        }

    }

    return false;
}

function afficherHistorique($commandes)
{
    foreach ($commandes as $commande) {

        echo "Commande : ".$commande["id"]."\n";
        echo "Montant : ".$commande["montant"]."\n";
        echo "Statut : ".$commande["statut"]."\n\n";

    }
}