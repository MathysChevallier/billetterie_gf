<?php
require_once __DIR__ . '/Model/Match.php';

$matchs = [
    new rencontre(1, 'Guingamp', new DateTime('2026-12-04'), true),
    new rencontre(2, 'Sochaux', new DateTime('2027-01-02'), true),
    new rencontre(3, 'Montpellier', new DateTime('2027-01-22'), true),
    new rencontre(4, 'Saint Etienne', new DateTime('2027-02-05'), true),
    new rencontre(5, 'Rodez', new DateTime('2027-02-19'), true),
    new rencontre(6, 'Red Star', new DateTime('2027-03-05'), true),
    new rencontre(7, 'Nantes', new DateTime('2027-03-19'), true),
    new rencontre(8, 'Nancy', new DateTime('2027-04-16'), true),
    new rencontre(9, 'Pau', new DateTime('2027-04-23'), true),
    new rencontre(10, 'Laval', new DateTime('2027-05-07'), true),
    new rencontre(11, 'Dunkerque', new DateTime('2027-05-22'), true),
];
?>
