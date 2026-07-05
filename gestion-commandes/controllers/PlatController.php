<?php

require_once __DIR__ . '/../models/PlatModel.php';

function ajouterUnPlat($plats, $plat): array
{
    ajouterPlat($plat);

    return ['success' => true, 'plats' => $plats];
}

function modifierUnPlat($plats, $id, $nouveauPlat): array
{
    foreach ($plats as &$plat) {
        if ($plat['id'] == $id) {
            $plat = array_merge($plat, $nouveauPlat);
            return ['success' => true, 'plat' => $plat];
        }
    }

    return ['success' => false, 'message' => 'Plat introuvable'];
}

function supprimerUnPlat(&$plats, $id): array
{
    $ok = supprimerPlat($plats, $id);

    return $ok
        ? ['success' => true, 'message' => 'Plat supprimé']
        : ['success' => false, 'message' => 'Plat introuvable'];
}

function afficherLesPlats($plats): array
{
    return $plats;
}