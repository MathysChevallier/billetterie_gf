<?php

function rechercherParId(array $elements, int $id): ?Rencontre
{
    foreach ($elements as $element) {
        if ($element instanceof Rencontre && $element->getId() === $id) {
            return $element;
        }
    }

    return null;
}

function dispo_match(bool $dispo): void
{
    if ($dispo) {
        echo '<span class="badge-dispo dispo-ouverte">Billetterie Ouverte</span>';
    } else {
        echo '<span class="badge-dispo dispo-fermee">Guichets Fermés</span>';
    }
}