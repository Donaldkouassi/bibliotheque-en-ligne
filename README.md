# D-CLIC Library — Bibliothèque en ligne

Application web de gestion de bibliothèque développée en PHP et MySQL. Projet d'école : un catalogue de livres consultable en ligne, une liste de lecture personnelle et une interface d'administration pour gérer le fonds.

## Fonctionnalités

### Espace lecteur

- Page d'accueil affichant les statistiques du fonds (nombre de titres, exemplaires disponibles) et les six dernières nouveautés
- Recherche d'un ouvrage par titre ou par auteur
- Fiche détaillée de chaque livre : couverture, résumé, éditeur et disponibilité
- Liste de lecture personnelle avec date d'ajout et date de retour calculée automatiquement à quatorze jours

### Espace administration

- Ajout d'un ouvrage avec upload de la couverture (le fichier est renommé automatiquement pour éviter les collisions)
- Modification et suppression d'un ouvrage
- Inventaire complet du catalogue avec le stock de chaque titre
- Redirection PRG (Post/Redirect/Get) après chaque action, pour éviter les doublons au rafraîchissement

## Technologies

PHP 8 en procédural, MySQL interrogé via PDO, HTML5, CSS3, JavaScript et Font Awesome pour les icônes.

Toutes les requêtes SQL sont préparées et les données affichées passent par htmlspecialchars(), afin de limiter les risques d'injection SQL et de XSS.

## Installation

Prérequis : PHP 8 ou supérieur, MySQL et un serveur local (XAMPP, WAMP, MAMP ou Laragon).

Cloner le projet dans le dossier web du serveur :

```bash
git clone https://github.com/Donaldkouassi/bibliotheque-en-ligne.git
```

Créer la base de données et les deux tables :

```sql
CREATE DATABASE bibliotheque_projet_semaine_6 CHARACTER SET utf8;

CREATE TABLE livres (id INT AUTO_INCREMENT PRIMARY KEY, titre VARCHAR(255) NOT NULL, auteur VARCHAR(255) NOT NULL, description TEXT, maison_edition VARCHAR(255), nombre_exemplaire INT DEFAULT 0, image_url VARCHAR(255));

CREATE TABLE liste_lecture (id INT AUTO_INCREMENT PRIMARY KEY, id_livre INT NOT NULL, id_lecteur INT NOT NULL DEFAULT 1, date_emprunt DATE, date_retour DATE, FOREIGN KEY (id_livre) REFERENCES livres(id) ON DELETE CASCADE);
```

Adapter si besoin les identifiants de connexion dans db.php, puis ouvrir http://localhost/bibliotheque-en-ligne/index.php dans le navigateur. Le dossier uploads est créé automatiquement lors du premier envoi de couverture.

## Structure du projet

- index.php : accueil, statistiques du fonds et dernières nouveautés
- results.php : résultats de la recherche
- details.php : fiche complète d'un ouvrage
- wishlist.php : liste de lecture du lecteur
- admin.php : ajout, suppression et inventaire
- edit.php : modification d'un ouvrage
- db.php : connexion PDO et fonctions d'accès aux données
- style.css et script.js : mise en forme et interactions

## Pistes d'amélioration

- Authentification pour protéger l'espace d'administration
- Gestion de plusieurs lecteurs (l'identifiant lecteur est fixé à 1 pour l'instant)
- Pagination du catalogue et filtres par éditeur
- Suivi réel des emprunts et des retours

## Auteur

Donald Kouassi — projet réalisé dans le cadre de ma formation.
