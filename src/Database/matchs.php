<?php

require_once __DIR__ . '/connexion.php';
require_once __DIR__ . '/../Model/Rencontre.php';

function recupererMatchs(): array
{
    $pdo = creerConnexion();
    $sql = 'SELECT * FROM `match`';
    $requete = $pdo->query($sql);
    $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

    $matchs = [];
    foreach ($lignes as $ligne) {
        $matchs[] = new Rencontre(
            (int) $ligne['id'],
            $ligne['adversaire'],
            new DateTime($ligne['date_heure']),
            (int) $ligne['id_competition']
        );
    }

    return $matchs;
}

function recupererMatchParId(int $id): ?Rencontre
{
    $pdo = creerConnexion();
    $sql = 'SELECT * FROM `match` WHERE id = :id';
    $requete = $pdo->prepare($sql);
    $requete->execute(['id' => $id]);
    $ligne = $requete->fetch(PDO::FETCH_ASSOC);

    if ($ligne === false) {
        return null;
    }

    return new Rencontre(
        (int) $ligne['id'],
        $ligne['adversaire'],
        $ligne['date_heure'],
        (int) $ligne['id_competition']
    );
}
