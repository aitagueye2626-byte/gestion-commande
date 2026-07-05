<?php

require_once __DIR__ . '/../models/PaiementModel.php';

function payerCommande($montant, $methode): array
{
    effectuerPaiement($montant);

    return [
        'success' => true,
        'message' => 'Paiement en ligne validé',
        'montant' => $montant,
        'methode' => $methode
    ];
}

function genererRecu($commande): array
{
    return [
        'commande' => $commande['id'],
        'montant' => $commande['montant'],
        'statut' => $commande['statut'],
        'message' => 'Reçu généré'
    ];
}
