<?php

require_once __DIR__ . '/../models/ClientModel.php';

function afficherClients(): array
{
    return getClients();
}

function trouverClientParEmail($email)
{
    return rechercherClient($email);
}

function enregistrerNouveauClient($client): array
{
    ajouterClient($client);

    return ['success' => true, 'client' => $client];
}