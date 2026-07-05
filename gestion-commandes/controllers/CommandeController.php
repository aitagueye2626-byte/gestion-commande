<?php

require_once __DIR__ . '/../models/CommandeModel.php';

function passerCommande($client, $plats, &$commandes): array
{
    $montant = calculerMontant($plats);
    $commande = [
        'id' => count($commandes) + 1,
        'client' => $client,
        'plats' => $plats,
        'montant' => $montant,
        'statut' => 'En attente'
    ];

    enregistrerCommande($commandes, $commande);

    return ['success' => true, 'message' => 'Commande enregistrée', 'commande' => $commande];
}

function validerCommandeEntrante(&$commandes, $id): array
{
    $ok = modifierStatut($commandes, $id, 'En préparation');

    return $ok
        ? ['success' => true, 'message' => 'Commande validée et en préparation']
        : ['success' => false, 'message' => 'Commande introuvable'];
}

function payerCommandeEnLigne(&$commandes, $id): array
{
    foreach ($commandes as &$commande) {
        if ($commande['id'] == $id) {
            $commande['statut'] = 'Payée';
            return ['success' => true, 'message' => 'Commande payée', 'commande' => $commande];
        }
    }

    return ['success' => false, 'message' => 'Commande introuvable'];
}

function consulterHistoriqueClient($commandes, $clientEmail): array
{
    $historique = [];

    foreach ($commandes as $commande) {
        if ($commande['client']['email'] === $clientEmail) {
            $historique[] = $commande;
        }
    }

    return $historique;
}