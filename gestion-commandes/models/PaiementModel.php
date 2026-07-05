<?php

function effectuerPaiement($montant)
{
    echo "Paiement de ".$montant." FCFA effectué.\n";
}

function enregistrerPaiement(&$paiements, $paiement)
{
    $paiements[] = $paiement;
}