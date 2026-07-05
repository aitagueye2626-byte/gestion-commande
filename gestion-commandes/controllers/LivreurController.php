<?php

require_once __DIR__ . '/../models/LivreurModel.php';

function assignerUnLivreur(&$commandes, $idCommande, $livreur): array
{
    $ok = affecterLivreur($commandes, $idCommande, $livreur);

    return $ok
        ? ['success' => true, 'message' => 'Livreur assigné', 'livreur' => $livreur]
        : ['success' => false, 'message' => 'Commande introuvable'];
}

function confirmerUneLivraison(&$commandes, $idCommande): array
{
    $ok = confirmerLivraison($commandes, $idCommande);

    return $ok
        ? ['success' => true, 'message' => 'Commande livrée']
        : ['success' => false, 'message' => 'Commande introuvable'];
}