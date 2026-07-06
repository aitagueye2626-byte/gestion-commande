<?php

require_once __DIR__ . '/gestion-commandes/models/ClientModel.php';
require_once __DIR__ . '/gestion-commandes/models/CommandeModel.php';
require_once __DIR__ . '/gestion-commandes/models/PaiementModel.php';
require_once __DIR__ . '/gestion-commandes/models/PlatModel.php';
require_once __DIR__ . '/gestion-commandes/models/LivreurModel.php';
require_once __DIR__ . '/gestion-commandes/controllers/AuthController.php';
require_once __DIR__ . '/gestion-commandes/controllers/CommandeController.php';
require_once __DIR__ . '/gestion-commandes/controllers/PaiementController.php';
require_once __DIR__ . '/gestion-commandes/controllers/PlatController.php';
require_once __DIR__ . '/gestion-commandes/controllers/LivreurController.php';
require_once __DIR__ . '/gestion-commandes/controllers/clientController.php';
require_once __DIR__ . '/gestion-commandes/controllers/MenuController.php';

$commandes = [];
$plats = getPlats();

while (true) {
    echo "\n=== MENU PRINCIPAL ===\n";
    echo "1. Se connecter en tant que client\n";
    echo "2. Se connecter en tant que gérant\n";
    echo "3. Quitter\n";
    echo "Choix : ";

    $choix = trim(readline());

    switch ($choix) {
        case '1':
            $nom = demanderTexte("Nom : ");
            $email = demanderTexte("Email : ");

            if ($nom === '' || $email === '') {
                echo "Nom et email obligatoires.\n";
                break;
            }

            $client = ['nom' => $nom, 'email' => $email];

            while (true) {
                echo "\n=== ESPACE CLIENT ===\n";
                echo "1. Voir le menu\n";
                echo "2. Passer une commande\n";
                echo "3. Voir mes commandes\n";
                echo "4. Voir l'historique d'achats\n";
                echo "5. Retour\n";
                echo "Choix : ";

                $choixClient = trim(readline());

                switch ($choixClient) {
                    case '1':
                        afficherPlatsMenu($plats);
                        break;
                    case '2':
                        passerCommandeClient($client, $plats, $commandes);
                        break;
                    case '3':
                        afficherCommandesClient($commandes, $client['email']);
                        break;
                    case '4':
                        afficherHistoriqueClient($commandes, $client['email']);
                        break;
                    case '5':
                        break 2;
                    default:
                        echo "Choix invalide.\n";
                        break;
                }
            }

            break;

        case '2':
            $nomGerant = demanderTexte("Nom du gérant : ");
            $code = demanderTexte("Code d'accès : ");

            if ($nomGerant === '' || $code === '') {
                echo "Informations manquantes.\n";
                break;
            }

            while (true) {
                echo "\n=== ESPACE GÉRANT ===\n";
                echo "1. Ajouter un plat\n";
                echo "2. Valider une commande\n";
                echo "3. Assigner un livreur\n";
                echo "4. Voir les plats\n";
                echo "5. Retour\n";
                echo "Choix : ";

                $choixGerant = trim(readline());

                switch ($choixGerant) {
                    case '1':
                        ajouterNouveauPlat($plats);
                        break;
                    case '2':
                        validerCommandeGestion($commandes);
                        break;
                    case '3':
                        assignerLivreurGestion($commandes);
                        break;
                    case '4':
                        afficherPlatsMenu($plats);
                        break;
                    case '5':
                        break 2;
                    default:
                        echo "Choix invalide.\n";
                        break;
                }
            }

            break;

        case '3':
            echo "Au revoir !\n";
            exit;

        default:
            echo "Choix invalide.\n";
            break;
    }
}
