<?php

$titrePage = "Programme des matchs";

require_once __DIR__ . '/../src/donnees.php'; 
require __DIR__ . '/../includes/header.php';
?>

<h1><?= $titrePage ?></h1>


<?php foreach ($matchs as $match) { ?>

<h2> <?= $match['Adversaire'] ?></h2>
    
<td><a href="detailMatchs.php?id=<?= $match['id'] ?>">Voir le détail</a></td>

<?php } ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>