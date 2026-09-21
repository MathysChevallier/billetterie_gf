# Nom du projet

Billetterie GF38

## Présentation

Application web permettant de gérer la billetterie des rencontres du Grenoble Foot 38 (GF38), les comptes supporters et les réservations de billets pour les matchs à domicile (Stade des Alpes).

## Fonctionnalités principales

L'application permettra de :

- consulter le calendrier des matchs à venir ;
- gérer les comptes supporters (clients) ;
- enregistrer une réservation de billet ;
- authentifier un supporter.

## Utilisateurs

Les supporters pourront se connecter et consulter les informations utiles à leur venue au stade (historique des réservations, téléchargement des billets, détails du match). La gestion des données (ajout de matchs, gestion des jauges) pourra être complétée au cours du projet via un espace administrateur.

## Opération métier principale

L'opération métier principale est la réservation d'un billet pour un match par un supporter, incluant une date de réservation, la sélection d'une place (ou d'une tribune), le tarif appliqué et le statut du paiement.

## Modèle de données

### Données principales

- tribune : classe les différentes zones du stade (Nord, Sud, Ouest, Est, Parcage) ;
- match : décrit une rencontre sportive (date, heure, compétition) ;
- equipe : décrit l'équipe adverse ;
- billet : représente un titre d'accès physique ou numérique pour un match spécifique ;
- supporter : représente un utilisateur/client de la billetterie ;
- reservation : enregistre l'achat de billets par un supporter.

### Relations principales

- Une tribune peut contenir plusieurs billets ; un billet appartient à une tribune.
- Un match engendre la création de plusieurs billets ; un billet correspond toujours à un match précis.
- Un supporter peut effectuer plusieurs réservations ; une réservation appartient à un supporter.
- Une réservation peut regrouper plusieurs billets ; un billet est lié à une seule réservation.

### Relation N-N

Un match peut proposer plusieurs catégories de tarifs (Plein tarif, Tarif réduit, -12 ans, etc.) et une catégorie de tarif peut s'appliquer à plusieurs matchs (matchs de gala, coupe, championnat classique). La table d'association tarifer relie donc match et tarif.

### Authentification

L'entité supporter contient notamment une adresse e-mail unique et un mot de passe. Le mot de passe sera stocké sous forme sécurisée (hachage) lorsque l'authentification sera développée.

## Évolutions

Le modèle et les fonctionnalités pourront évoluer au fur et à mesure du développement de l'application (ex: gestion des abonnements annuels, revente de billets entre supporters).
