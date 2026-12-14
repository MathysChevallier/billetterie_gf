<?php

$titrePage = "Programme des matchs";

require_once __DIR__ . '/../src/Database/matchs.php';
$matchs = recupererMatchs();
require __DIR__ . '/../includes/header.php';
?>

<h1><?= $titrePage ?></h1>


<?php

foreach ($matchs as $match) { ?>
<table class="table-matchs">
    <tr>
        <td class="ligne-match"> <?= htmlspecialchars($match->getAdversaire()) ?></td>
        <td class="adversaire"><a href="detailMatchs.php?id=<?= (int) $match->getId() ?>">Voir le détail</a></td>
    </tr>
</table>
<?php } ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>