<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../src/Model/Rencontre.php';

$rencontre = new Rencontre(1, 'Lyon', new DateTime('2026-12-10 20:00:00'), 12.50);
echo '<p>Adversaire : ' . htmlspecialchars($rencontre->getAdversaire()) . '</p>';
echo '<p>Date : ' . htmlspecialchars($rencontre->getDate()->format('d/m/Y H:i')) . '</p>';
echo '<p>Prix : ' . $rencontre->getPrix() . ' €</p>';
echo '<pre>';
var_dump($rencontre);
echo '</pre>';