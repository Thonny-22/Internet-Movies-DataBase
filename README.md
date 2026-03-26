# Internet Movies Database (IMDB & co)

Un site web complet pour la vente et la consultation de films en ligne, développé en PHP avec une base de données MySQL.

## Fonctionnalités

- 🏠 **Page d'accueil** avec les derniers films ajoutés
- 🔍 **Moteur de recherche** par titre ou réalisateur
- 📂 **Pages de catégories** (Action, Drame)
- 🎬 **Pages de détails des films** avec informations complètes
- 👤 **Gestion des utilisateurs** (inscription, connexion, profil)
- 🛒 **Panier persistant** pour acheter des films
- 🎭 **Pages par réalisateur** pour voir tous les films d'un réalisateur
- 📱 **Design responsive** pour tous les appareils

## Structure du projet

```
Internet-Movies-DataBase/
├── database/
│   ├── schema.sql      # Structure de la base de données
│   └── seed.sql        # Données de test
├── img/               # Images des films
├── orga/              # Fichiers d'organisation
│   ├── database.php   # Connexion à la base de données
│   ├── header.php     # En-tête du site
│   └── footer.php     # Pied de page du site
├── pages/             # Pages du site
│   ├── connexion.php
│   ├── inscription.php
│   ├── profil.php
│   ├── deconnexion.php
│   ├── recherche.php
│   ├── categorie.php
│   ├── film.php
│   ├── realisateur.php
│   ├── panier.php
│   └── panier_ajouter.php
├── index.php          # Page d'accueil
├── style.css          # Styles CSS
└── README.md          # Ce fichier
```

## Prérequis

- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache, Nginx, ou XAMPP)
- Extension PHP PDO et PDO_MySQL

## Installation

### 1. Configuration de la base de données

1. Créez une base de données MySQL nommée `imdb_co`
2. Importez le fichier `database/schema.sql` pour créer les tables
3. Importez le fichier `database/seed.sql` pour ajouter les données de test

```sql
-- Via ligne de commande MySQL
mysql -u root -p imdb_co < database/schema.sql
mysql -u root -p imdb_co < database/seed.sql
```

### 2. Configuration du projet

1. Copiez les fichiers du projet dans votre répertoire web (htdocs pour XAMPP)
2. Vérifiez la configuration de la base de données dans `orga/database.php`:

```php
$host = 'localhost';
$dbname = 'imdb_co';
$user = 'root';
$password = ''; // Mettez votre mot de passe MySQL ici
```

### 3. Configuration des images

1. Placez les images des films dans le dossier `img/`
2. Les noms des images doivent correspondre aux noms spécifiés dans la base de données (ex: `inception.jpg`, `dark_knight.jpg`)

### 4. Accès au site

Ouvrez votre navigateur et accédez à :
- `http://localhost/Internet-Movies-DataBase/` (si vous utilisez XAMPP)
- `http://votre-domaine/` (si vous utilisez un serveur web)

## Utilisation

### Navigation

- **Accueil** : Découvrez les derniers films ajoutés
- **Recherche** : Cherchez des films par titre ou réalisateur
- **Catégories** : Parcourez les films par catégorie (Action, Drame)
- **Connexion/Inscription** : Créez un compte ou connectez-vous

### Fonctionnalités utilisateur

Une fois connecté :
- **Ajouter au panier** : Ajoutez des films à votre panier d'achat
- **Panier** : Gérez vos achats, calculez le total
- **Profil** : Consultez vos films achetés, modifiez votre mot de passe

### Pages détaillées

- **Film** : Cliquez sur un film pour voir ses détails (acteurs, réalisateur, synopsis)
- **Réalisateur** : Cliquez sur un réalisateur pour voir tous ses films

## Base de données

### Tables principales

- `categories` : Catégories de films (Action, Drame, etc.)
- `realisateurs` : Informations sur les réalisateurs
- `acteurs` : Informations sur les acteurs
- `films` : Informations sur les films
- `film_acteur` : Association entre films et acteurs
- `utilisateurs` : Comptes utilisateurs
- `panier` : Paniers d'achat des utilisateurs
- `achats` : Historique des achats

### Sécurité

- Les mots de passe sont hashés avec `password_hash()`
- Protection contre les injections SQL avec PDO et requêtes préparées
- Protection XSS avec `htmlspecialchars()`
- Session sécurisée pour l'authentification

## Personnalisation

### Ajouter de nouveaux films

```sql
INSERT INTO films (titre, description, prix, image, annee, duree, categorie_id, realisateur_id) 
VALUES ('Titre du film', 'Description', 9.99, 'image.jpg', 2023, 120, 1, 1);
```

### Modifier les catégories

```sql
INSERT INTO categories (name) VALUES ('Comédie'), ('Horreur'), ('Science-Fiction');
```

### Changer le style

Modifiez le fichier `style.css` pour personnaliser l'apparence du site.

## Dépannage

### Problèmes courants

1. **Erreur de connexion à la base de données**
   - Vérifiez vos identifiants MySQL dans `orga/database.php`
   - Assurez-vous que le service MySQL est démarré

2. **Images qui ne s'affichent pas**
   - Vérifiez que les fichiers images existent dans le dossier `img/`
   - Vérifiez les permissions sur le dossier `img/`

3. **Pages blanches**
   - Activez l'affichage des erreurs PHP pour le débogage
   - Vérifiez les logs d'erreurs du serveur web

### Configuration pour le développement

Ajoutez au début de vos fichiers PHP pour le débogage :

```php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
```

## Technologies utilisées

- **Backend** : PHP 7.4+
- **Base de données** : MySQL 5.7+
- **Frontend** : HTML5, CSS3, JavaScript (vanilla)
- **Design** : CSS Grid, Flexbox, Responsive Design
- **Sécurité** : PDO, password_hash(), htmlspecialchars()

## Licence

Ce projet est réalisé à des fins éducatives dans le cadre d'un projet scolaire.

## Support

Pour toute question ou problème, veuillez consulter la documentation ou contacter l'équipe de développement.
