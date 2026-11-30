<?php
require_once __DIR__ . '/connexion.php';

function recupererMatchs(): array
{
    $pdo = creerConnexion();
    $sql = 'SELECT * FROM `match`';
    $requete = $pdo->query($sql);
    return $requete->fetchAll(PDO::FETCH_ASSOC);
}