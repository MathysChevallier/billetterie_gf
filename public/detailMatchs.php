<?php
$titrePage = "Détails Matchs";
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

require __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../src/fonctions.php';
require_once __DIR__ . '/../src/donnees.php'; 
?>

<h1><?= $titrePage ?></h1>



<?php 
$element = null;
if ($id !== false && $id !== null && $id > 0) {
    $element = rechercherParId($matchs, $id);
}
?>

<main class="fiche-match">
    <?php if ($element === null): ?>
        <p>Match introuvable.</p>
    <?php else: ?>
        <section class="carte-match">
            <h1><?= htmlspecialchars($element['Adversaire']) ?></h1>
            <p>Date : <?= htmlspecialchars($element['Date']) ?></p>
            <p><?php dispo_match($element['Disponible']); ?></p>
    <?php endif; ?>
    <p><a href="listMatchs.php">Retour à la programmation</a></p>
</main>

<?php foreach ($matchs as $match) { ?>

    <h2><?= $match['Adversaire'] ?></h2>
    <p>Date : <?= $match['Date'] ?></p>

    <?php if ($match['Disponible']) { ?>
        <p>Billetterie Ouverte</p>
    <?php } else { ?>
        <p>Guichets Fermés</p>
    <?php } ?>

<?php } ?>


<?php require __DIR__ . '/../includes/footer.php'; ?>