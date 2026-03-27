<!-- AUTO-COMMENT: Fichier README.md - documentation. -->
```markdown
# LA VIGNE Restaurant – Site Web

## 📌 Description

Site web complet pour le restaurant **LA VIGNE**.  
Permet aux clients de :
- Consulter le menu et ajouter des produits au panier
- Passer une commande en ligne (livraison)
- Réserver une table (avec vérification de disponibilité)
- Laisser des commentaires
- Créer un compte et suivre ses commandes / réservations

L’administration permet de gérer les produits, consulter les commandes et les réservations.

---

## 🏗 Architecture

- **MVC** (Modèle – Vue – Contrôleur)
- **PHP 7+** (procédural orienté objet)
- **MySQL** / MariaDB
- **PDO** pour les requêtes préparées (sécurité)
- **Sessions** pour l’authentification et le panier
- **JavaScript** pour la validation côté client

---

## 📁 Structure des dossiers

```
resto/
├── .htaccess                 # Réécriture d’URL
├── resto.sql                 # Script de création de la base
├── config/                   # Configuration (connexion DB)
├── controllers/              # Logique métier
├── models/                   # Accès aux données
├── views/                    # Templates (HTML + PHP)
│   ├── layout/               # En-tête / pied de page
│   ├── product/              # Menu, grille produits
│   ├── cart/                 # Panier
│   ├── order/                # Formulaire de commande, historique
│   ├── reservation/          # Réservation, historique
│   ├── auth/                 # Connexion, inscription
│   ├── admin/                # Administration
│   └── comment/              # Page À propos et commentaires
└── public/                   # Point d’entrée, assets
    ├── index.php             # Routeur principal
    ├── assets/
        ├── css/              # Styles
        ├── js/               # JavaScript
        └── images/           # Images du site
```

---

## 🚀 Fonctionnalités

### Côté client
- **Accueil** : présentation du restaurant.
- **Menu** : affichage des produits (nom, prix, image). Ajout au panier.
- **Panier** : modification des quantités, suppression d’articles, calcul du total.
- **Commande** : formulaire de livraison, enregistrement en base.
- **Réservation** : choix du type (simple / VIP), nombre de places, date, heure, occasion.
  - Vérification automatique de la disponibilité (places restantes).
- **Compte utilisateur** : inscription, connexion, déconnexion.
- **Espace client** : historique des commandes et des réservations.
- **Commentaires** : page “À propos” avec formulaire et affichage des avis.

### Côté administrateur
- Tableau de bord : liste des commandes et réservations.
- Ajout de nouveaux produits (nom, prix, image).
- Visualisation détaillée des commandes / réservations.

---

## 🔧 Installation

### 1. Prérequis
- Serveur local (WAMP, XAMPP, MAMP, LAMP) ou hébergement PHP / MySQL.
- PHP 7.4 minimum.
- MySQL 5.7 minimum.

### 2. Téléchargement
Clonez ou téléchargez l’archive du projet et placez‑la dans le répertoire de votre serveur (ex. `htdocs/resto`).

### 3. Base de données
- Créez une base de données (ex. `resto`).
- Importez le fichier `resto.sql` (par exemple via phpMyAdmin ou la ligne de commande).

### 4. Configuration
- Modifiez le fichier `config/Database.php` pour adapter les paramètres de connexion :
  ```php
  private $host = 'localhost';
  private $dbname = 'resto';
  private $username = 'root';
  private $password = '';
  ```

### 5. Droits d’écriture
Aucun dossier particulier n’a besoin de droits d’écriture (pas d’upload de fichiers utilisateur).

### 6. Réécriture d’URL
Le fichier `.htaccess` est fourni. Assurez‑vous que le module `mod_rewrite` est activé sur Apache.

---

## 🖥 Utilisation

- Accédez au site via `http://localhost/resto/` (ou l’URL de votre serveur).
- Un administrateur par défaut est déjà créé :
  - **Email** : `admin@lavigne.com`
  - **Mot de passe** : `admin123`
- Utilisez ce compte pour accéder à l’interface d’administration (lien “Admin” dans le menu après connexion).

---

## 🛠 Technologies utilisées

- **Backend** : PHP 8 (compatible PHP 7.4)
- **Base de données** : MySQL / MariaDB
- **Frontend** : HTML5, CSS3, JavaScript
- **Outils** : PDO, sessions PHP, MVC maison

---

## 🔒 Sécurité

- Requêtes préparées pour toutes les interactions SQL.
- Mots de passe hachés (`password_hash`).
- Échappement des données affichées (`htmlspecialchars`).
- Validation des entrées côté serveur et côté client.
- Protection contre l’accès direct aux fichiers sensibles via `.htaccess`.

---

## 📝 Remarques

- Les images des produits doivent être placées dans `public/assets/images/` et leur nom correspondre à celui stocké dans la table `products.img`.
- Les commentaires peuvent être modérés via la base de données (pas d’interface admin dédiée).
- Pour étendre le site (paiement en ligne, gestion des stocks), des modules supplémentaires peuvent être ajoutés.

---

## 👥 Auteurs

Projet développé dans le cadre d’une refonte complète d’un site de restaurant en architecture MVC.  
Maintenance et évolutions : à définir.

---

## 📄 Licence

Ce projet est distribué sous licence MIT.  
Vous êtes libre de l’utiliser, de le modifier et de le redistribuer.
```