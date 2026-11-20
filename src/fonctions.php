<?php
function rechercherParId(array $elements, int $id): ?array
{
    foreach ($elements as $element) {
        if ($element['id'] === $id) {
            return $element;
        }
    }

    return null;
}

function dispo_match(bool $dispo) {
    if ($dispo) {
        echo "Billetterie Ouverte";
    } else {
        echo "Guichets Fermés";
    }
}

