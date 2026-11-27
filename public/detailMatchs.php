<?php
$titrePage = "Détails Matchs";
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

require __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../src/fonctions.php';
require_once __DIR__ . '/../src/donnees.php';

$element = null;
if ($id !== false && $id !== null && $id > 0 && isset($matchs) && is_array($matchs)) {
    $element = rechercherParId($matchs, $id);
}
?>

<h1><?= htmlspecialchars($titrePage) ?></h1>

<main class="fiche-match">
    <?php if ($element === null): ?>
        <p>Match introuvable.</p>
    <?php else: ?>
        <section class="carte-match">
            <h2><?= htmlspecialchars($element->getAdversaire()) ?></h2>
            <p>
                <strong>Date :</strong>
                <?= htmlspecialchars($element->getDate()->format('d/m/Y à H\hi')) ?>
            </p>
            <p>
                <strong>Prix :</strong>
                <?= htmlspecialchars(number_format($element->getPrix(), 2, ',', ' ')) ?> €
            </p>
            <p>
                <strong>Billetterie :</strong>
                <?php dispo_match($element->isDisponible()); ?>
            </p>
        </section>
    <?php endif; ?>

    <p><a href="listMatchs.php">Retour à la programmation</a></p>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>