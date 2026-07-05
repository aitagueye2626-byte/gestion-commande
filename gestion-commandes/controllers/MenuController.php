<?php

require_once __DIR__ . '/../models/PlatModel.php';
require_once __DIR__ . '/CommandeController.php';
require_once __DIR__ . '/PlatController.php';
require_once __DIR__ . '/LivreurController.php';

function demanderTexte(string $message): string
{
    echo $message;
    return trim(readline());
}

function afficherPlatsMenu(array $plats): void
{
    if (empty($plats)) {
        echo "Aucun plat disponible.\n";
        return;
    }

    echo "\n=== MENU DES PLATS ===\n";
    foreach ($plats as $plat) {
        $description = isset($plat['description']) ? $plat['description'] : 'Sans description';
        echo $plat['id'] . " - " . $plat['nom'] . " - " . $plat['prix'] . " FCFA - " . $description . "\n";
    }
}

function afficherCommande(array $commande): void
{
    echo "Commande #{$commande['id']}\n";
    echo "Montant : {$commande['montant']} FCFA\n";
    echo "Statut : {$commande['statut']}\n";
}

function afficherCommandesClient(array $commandes, string $email): void
{
    $mesCommandes = [];

    foreach ($commandes as $commande) {
        if (($commande['client']['email'] ?? null) === $email) {
            $mesCommandes[] = $commande;
        }
    }

    if (empty($mesCommandes)) {
        echo "Aucune commande enregistrée.\n";
        return;
    }

    foreach ($mesCommandes as $commande) {
        afficherCommande($commande);
        echo "\n";
    }
}

function afficherHistoriqueClient(array $commandes, string $email): void
{
    $historique = [];

    foreach ($commandes as $commande) {
        if (($commande['client']['email'] ?? null) === $email && in_array($commande['statut'], ['Payée', 'Livrée'], true)) {
            $historique[] = $commande;
        }
    }

    if (empty($historique)) {
        echo "Aucun historique d'achat.\n";
        return;
    }

    foreach ($historique as $commande) {
        afficherCommande($commande);
        echo "\n";
    }
}

function passerCommandeClient(array $client, array $plats, array &$commandes): void
{
    echo "\n=== PASSER UNE COMMANDE ===\n";
    $panier = [];

    while (true) {
        afficherPlatsMenuMenu($plats);
        $choixPlat = demanderTexte("Choisir un plat (0 pour terminer) : ");

        if ($choixPlat === '0') {
            break;
        }

        $platTrouve = null;
        foreach ($plats as $plat) {
            if ((string) $plat['id'] === $choixPlat) {
                $platTrouve = $plat;
                break;
            }
        }

        if ($platTrouve === null) {
            echo "Plat introuvable.\n";
            continue;
        }

        $panier[] = $platTrouve;
        echo "Plat ajouté au panier.\n";
    }

    if (empty($panier)) {
        echo "Aucune commande n'a été créée.\n";
        return;
    }

    $resultat = passerCommande($client, $panier, $commandes);
    echo $resultat['message'] . "\n";

    if (isset($resultat['commande'])) {
        afficherCommande($resultat['commande']);
    }
}

function ajouterNouveauPlat(array &$plats): void
{
    $nom = demanderTexte("Nom du plat : ");
    $prix = demanderTexte("Prix du plat : ");
    $description = demanderTexte("Description du plat : ");

    if ($nom === '' || $prix === '') {
        echo "Le nom et le prix sont obligatoires.\n";
        return;
    }

    $nouveauPlat = [
        'id' => count($plats) + 1,
        'nom' => $nom,
        'prix' => (int) $prix,
        'description' => $description
    ];

    $resultat = ajouterUnPlat($plats, $nouveauPlat);
    echo $resultat['success'] ? "Plat ajouté avec succès.\n" : ($resultat['message'] ?? "Erreur.\n");
    $plats = getPlats();
}

function validerCommandeGestion(array &$commandes): void
{
    $enAttente = [];

    foreach ($commandes as $commande) {
        if (($commande['statut'] ?? null) === 'En attente') {
            $enAttente[] = $commande;
        }
    }

    if (empty($enAttente)) {
        echo "Aucune commande en attente.\n";
        return;
    }

    foreach ($enAttente as $commande) {
        echo "Commande #{$commande['id']} - {$commande['client']['email']}\n";
    }

    $idCommande = demanderTexte("ID de la commande à valider : ");
    $resultat = validerCommandeEntrante($commandes, (int) $idCommande);
    echo $resultat['message'] . "\n";
}

function assignerLivreurGestion(array &$commandes): void
{
    if (empty($commandes)) {
        echo "Aucune commande à traiter.\n";
        return;
    }

    foreach ($commandes as $commande) {
        echo "Commande #{$commande['id']} - Statut : {$commande['statut']}\n";
    }

    $idCommande = demanderTexte("ID de la commande : ");
    $nomLivreur = demanderTexte("Nom du livreur : ");

    if ($nomLivreur === '') {
        echo "Le nom du livreur est obligatoire.\n";
        return;
    }

    $resultat = assignerUnLivreur($commandes, (int) $idCommande, ['id' => 1, 'nom' => $nomLivreur]);
    echo $resultat['message'] . "\n";
}
