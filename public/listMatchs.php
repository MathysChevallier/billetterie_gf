<?php

$titrePage = "Programme des matchs";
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
        'Disponible' => true
    ],
    [
        'Adversaire' => 'Reims',
        'Date' => '30/11/2026',
        'Disponible' => true
    ],
];

echo $matchs['Adversaire'];

?>

<?php foreach ($matchs as $match) { ?>

    <h2><?= $match['Adversaire'] ?></h2>
    <p>Date : <?= $match['Date'] ?></p>

<?php } ?>
