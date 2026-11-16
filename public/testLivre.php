<?php
// Affichage des erreurs pour les essais en développement local.
// Sur un site public, ne pas afficher ces informations aux visiteurs.
ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../src/Model/Match.php';

$match = new Rencontre();
$match->id = 1;
$match->adversaire = 'FC Annecy';
$match->date = new DateTime('2026-10-10');
$match->prix = 12.50;

echo '<p>Adversaire : ' . htmlspecialchars($match->adversaire) . '</p>';
echo '<p>Date : ' . htmlspecialchars($match->date->format('d/m/Y')) . '</p>';
echo '<p>Prix : ' . $match->prix . ' €</p>';
echo '<pre>';
var_dump($match);
echo '</pre>';