<?php

$clients = [
    [
        'id' => 1,
        'nom' => 'Gueye',
        'prenom' => 'Fatou',
        'email' => 'fatou@gmail.com',
        'motDePasse' => '1234'
    ],
    [
        'id' => 2,
        'nom' => 'Diop',
        'prenom' => 'Moussa',
        'email' => 'moussa@gmail.com',
        'motDePasse' => '1234'
    ]
];

function getClients(): array
{
    global $clients;

    return $clients;
}

function rechercherClient($email)
{
    global $clients;

    foreach ($clients as $client) {
        if ($client['email'] === $email) {
            return $client;
        }
    }

    return null;
}

function ajouterClient(array $client): void
{
    global $clients;

    $clients[] = $client;
}

function authenticateClient($email, $password)
{
    $clients = getClients();

    foreach ($clients as $client) {
        if ($client['email'] === $email && $client['motDePasse'] === $password) {
            return $client;
        }
    }

    return null;
}