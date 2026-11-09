<?php

$titrePage = "Programme des matchs";

require __DIR__ . '/../includes/header.php';
?>

<h1><?= $titrePage ?></h1>

<?php
$matchs = [
    [
        'Adversaire' => 'Annecy',
        'Date' => '09/11/2026',
        'Disponible' => true
    ],
    [
        'Adversaire' => 'Saint Etienne',
        'Date' => '19/11/2026',
        'Disponible' => false
    ],
    [
        'Adversaire' => 'Reims',
        'Date' => '30/11/2026',
        'Disponible' => true
    ],
];

?>

<?php foreach ($matchs as $match) { ?>

    <h2><?= $match['Adversaire'] ?></h2>
    <p>Date : <?= $match['Date'] ?></p>

    <?php if ($match['Disponible']) { ?>
        <p>Disponible</p>
    <?php } else { ?>
        <p>Guichets Fermés</p>
    <?php } ?>

<?php } ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>