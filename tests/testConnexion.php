<?php
require_once __DIR__ . '/../src/Database/connexion.php';

try {
    $pdo = creerConnexion();
    echo 'Connexion à MariaDB réussie !' . PHP_EOL;
} catch (PDOException $e) {
    echo 'Échec de connexion : ' . $e->getMessage() . PHP_EOL;
}