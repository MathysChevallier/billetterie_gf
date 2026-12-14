<?php
require_once __DIR__ . '/../src/Database/matchs.php';
$matchs = recupererMatchs();
var_dump($matchs);
echo PHP_EOL . 'Liste des Matchs :' . PHP_EOL;
foreach ($matchs as $match) {
    echo $match->getAdversaire() . PHP_EOL;
}