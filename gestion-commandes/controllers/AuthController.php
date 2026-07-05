<?php

require_once __DIR__ . '/../models/ClientModel.php';

function login($email, $password): array
{
    $clients = getClients();

    foreach ($clients as $client) {
        if ($client['email'] === $email && $client['motDePasse'] === $password) {
            return ['success' => true, 'message' => 'Connexion réussie', 'client' => $client];
        }
    }

    return ['success' => false, 'message' => 'Email ou mot de passe incorrect'];
}

function loginGerant(): array
{
    return ['success' => true, 'message' => 'Accès gérant autorisé', 'role' => 'gerant'];
}

function logout(): array
{
    return ['success' => true, 'message' => 'Déconnexion réussie'];
}