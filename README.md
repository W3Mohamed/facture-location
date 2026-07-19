# Orkas Location

Application web de gestion de location de véhicules développée avec Symfony. Elle permet de gérer les véhicules, les contrats de location, les documents PDF et les informations liées à l’activité de location dans une interface simple et fonctionnelle.

## Présentation

Orkas Location est un projet de gestion administrative destiné à suivre les véhicules disponibles, créer des contrats de location et générer des documents professionnels. L’objectif est de centraliser les opérations principales afin de faciliter la gestion quotidienne.

## Fonctionnalités principales

- Gestion des véhicules : ajout, modification, suppression et consultation détaillée.
- Gestion des contrats de location : création, suivi, recherche et consultation des contrats.
- Suivi des statuts : contrats en cours et contrats terminés.
- Génération de documents PDF : contrats et catalogues de véhicules.
- Tableau de bord : aperçu rapide du nombre de contrats, des véhicules disponibles et du chiffre d’affaires du mois.
- Paramétrage et conditions : gestion des informations utilisées dans les documents.

## Stack technique

- PHP 8.2
- Symfony 7.3
- Doctrine ORM
- Twig
- Dompdf
- PHPUnit

## Prérequis

- PHP 8.2 ou supérieur
- Composer
- Une base de données MySQL ou MariaDB
- Symfony CLI (recommandé)

## Installation

1. Cloner le dépôt :
   ```bash
   git clone git@github.com:W3Mohamed/facture-location.git
   cd orkas-location
   ```

2. Installer les dépendances :
   ```bash
   composer install
   ```

3. Configurer la base de données dans le fichier `.env`.

4. Exécuter les migrations :
   ```bash
   php bin/console doctrine:migrations:migrate
   ```

5. Lancer l’application :
   ```bash
   symfony server:start
   ```

## Structure du projet

- `src/Controller` : contrôle des pages et des actions principales.
- `src/Entity` : modèles de données pour les véhicules et les contrats.
- `src/Form` : formulaires Symfony.
- `templates` : vues Twig de l’interface.
- `public/images` : images des véhicules.
- `tests` : tests de l’application.