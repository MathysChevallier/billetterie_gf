<?php
require_once __DIR__ . '/Model/Rencontre.php';

$matchs = [
    new rencontre(1, 'Guingamp', new DateTime('2026-12-04 20:00:00'), 10.5, true),
    new rencontre(2, 'Sochaux', new DateTime('2027-01-02 19:00:00'), 12, true),
    new rencontre(3, 'Montpellier', new DateTime('2027-01-22 20:00:00'),13.5, true),
    new rencontre(4, 'Saint Etienne', new DateTime('2027-02-05 20:00:00'), 15,  false),
    new rencontre(5, 'Rodez', new DateTime('2027-02-19 20:00:00'), 9, true),
    new rencontre(6, 'Red Star', new DateTime('2027-03-06 14:00:00'), 5 , true),
    new rencontre(7, 'Nantes', new DateTime('2027-03-19 20:00:00'), 14, true),
    new rencontre(8, 'Nancy', new DateTime('2027-04-16 20:00:00'), 9.5, true),
    new rencontre(9, 'Pau', new DateTime('2027-04-23 20:00:00'), 6, true),
    new rencontre(10, 'Laval', new DateTime('2027-05-07 20:00:00'), 3, true),
    new rencontre(11, 'Dunkerque', new DateTime('2027-05-22 20:00:00'), 4, true),
];
?>
