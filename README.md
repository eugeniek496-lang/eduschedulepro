# EduSchedule Pro

## Présentation du projet

EduSchedule Pro est notre projet de fin de module de Développement Web.
L'idée est de créer une application qui permet de gérer les emplois du temps
et de suivre les séances de cours dans notre école ISGE.

On a remarqué que dans beaucoup d'écoles, tout se fait encore sur papier.
Notre application essaie de résoudre ce problème.

## Ce que fait l'application

L'application permet de :
- Créer et consulter les emplois du temps par classe
- Pointer la présence des enseignants avec un QR Code
- Remplir le cahier de texte après chaque cours
- Calculer automatiquement les heures de vacation des enseignants
- Voir les statistiques sur un tableau de bord

## Technologies qu'on a utilisées

- HTML5 et CSS3 pour la structure des pages
- Bootstrap 5 pour le design et le responsive
- JavaScript et React pour les interactions
- PHP 8 pour le backend et les APIs
- MariaDB pour la base de données
- JWT pour sécuriser les connexions

## Comment installer le projet

1. Installer WampServer sur votre ordinateur
2. Copier le dossier eduschedulepro dans C:\wamp64\www\
3. Ouvrir PhpMyAdmin à l'adresse http://localhost/phpmyadmin
4. Créer une base de données appelée eduschedulepro
5. Importer le fichier database/eduschedulepro.sql
6. Ouvrir le navigateur et aller sur :
   http://localhost/eduschedulepro/frontend/login.html

## Comptes pour tester

Email : admin@isge.edu - Mot de passe : password
Email : bere@isge.edu - Mot de passe : password
Email : delegue@isge.edu - Mot de passe : password

## Difficultés rencontrées

On a eu quelques difficultés notamment avec :
- La configuration de WampServer au début
- La génération des QR Codes
- La mise en place du système JWT

Mais on a réussi à les résoudre progressivement.

## Répartition des tâches

- Etudiant 1 : Base de données et APIs PHP
- Etudiant 2 : Frontend HTML/CSS et Bootstrap
- Etudiant 3 : Rapport et documentation