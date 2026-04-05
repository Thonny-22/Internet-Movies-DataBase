<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titre_page) ? htmlspecialchars($titre_page) . ' — IMDB & co' : 'IMDB & co' ?></title>
    <link rel="stylesheet" href="http://localhost/Internet-Movies-DataBase/style.css">
</head>

<body>
    <header>
        <div class="header-content">
            <div class="header-logo">
                <a href="/Internet-Movies-DataBase/index.php">IMDB & co</a>
            </div>

            <nav class="header-nav">
                <a href="/Internet-Movies-DataBase/index.php">Accueil</a>
                <a href="/Internet-Movies-DataBase/pages/categorie.php?id=1">Action</a>
                <a href="/Internet-Movies-DataBase/pages/categorie.php?id=2">Drame</a>
            </nav>

            <form class="header-search" action="/Internet-Movies-DataBase/pages/recherche.php" method="GET">
                <input type="text" name="q" placeholder="Titre ou réalisateur..."
                    value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                <button type="submit">Rechercher</button>
            </form>

            <nav class="header-user">
                <?php if (isset($_SESSION['utilisateur_id'])): ?>
                    <a href="/Internet-Movies-DataBase/pages/panier.php">🛒 Panier</a>
                    <a href="/Internet-Movies-DataBase/pages/profil.php">Mon profil</a>
                    <a href="/Internet-Movies-DataBase/pages/deconnexion.php">Déconnexion</a>
                <?php else: ?>
                    <a href="/Internet-Movies-DataBase/pages/connexion.php">Connexion</a>
                    <a href="/Internet-Movies-DataBase/pages/inscription.php">Inscription</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>