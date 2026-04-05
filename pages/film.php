<?php
require_once '../orga/database.php';
$titre_page = 'Détails du film';
require_once '../orga/header.php';

$id_film = $_GET['id'] ?? 0;
$film = null;
$acteurs = [];
$realisateur = null;

if ($id_film > 0) {
    $requete = $pdo->prepare('
        SELECT f.*, r.prenom AS realisateur_prenom, r.nom AS realisateur_nom, c.nom AS categorie_nom
        FROM films f
        JOIN realisateurs r ON f.realisateur_id = r.id
        JOIN categories c ON f.categorie_id = c.id
        WHERE f.id = ?
    ');
    $requete->execute([$id_film]);
    $film = $requete->fetch();

    if ($film) {
        $titre_page = htmlspecialchars($film['titre']);

        $requete = $pdo->prepare('
            SELECT a.id, a.prenom, a.nom
            FROM acteurs a
            JOIN film_acteur fa ON a.id = fa.acteur_id
            WHERE fa.film_id = ?
            ORDER BY a.nom
        ');
        $requete->execute([$id_film]);
        $acteurs = $requete->fetchAll();

        $realisateur = [
            'id' => $film['realisateur_id'],
            'prenom' => $film['realisateur_prenom'],
            'nom' => $film['realisateur_nom']
        ];
    } else {
        $erreur = 'Film non trouvé.';
    }
} else {
    $erreur = 'Film non spécifié.';
}
?>

<section class="film-detail">
    <?php if (isset($erreur)): ?>
        <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php elseif ($film): ?>
        <header class="page-header">
            <h1><?= htmlspecialchars($film['titre']) ?></h1>
            <nav class="breadcrumb">
                <a href="../index.php">Accueil</a> > Film
            </nav>
        </header>

        <div class="film-header">
            <div class="film-image">
                <img src="../img/<?= htmlspecialchars($film['image']) ?>" alt="<?= htmlspecialchars($film['titre']) ?>">
            </div>

            <div class="film-info">
                <div class="film-meta">
                    <p><strong>Réalisateur :</strong>
                        <a href="./realisateur.php?id=<?= $realisateur['id'] ?>">
                            <?= htmlspecialchars($realisateur['prenom'] . ' ' . $realisateur['nom']) ?>
                        </a>
                    </p>
                    <p><strong>Catégorie :</strong> <?= htmlspecialchars($film['categorie_nom']) ?></p>
                    <p><strong>Année :</strong> <?= htmlspecialchars($film['annee']) ?></p>
                    <?php if ($film['duree']): ?>
                        <p><strong>Durée :</strong> <?= htmlspecialchars($film['duree']) ?> minutes</p>
                    <?php endif; ?>
                    <p class="prix"><?= number_format($film['prix'], 2) ?> €</p>
                </div>

                <div class="film-actions">
                    <?php if (isset($_SESSION['utilisateur_id'])): ?>
                        <form action="./panier_ajouter.php" method="POST">
                            <input type="hidden" name="film_id" value="<?= $film['id'] ?>">
                            <button type="submit" class="btn-ajouter-panier">Ajouter au panier</button>
                        </form>
                    <?php else: ?>
                        <a href="./connexion.php" class="btn-connexion-panier">Connectez-vous pour ajouter au panier</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if ($film['description']): ?>
            <div class="film-description">
                <h3>Synopsis</h3>
                <p><?= nl2br(htmlspecialchars($film['description'])) ?></p>
            </div>
        <?php endif; ?>

        <?php if (!empty($acteurs)): ?>
            <div class="film-acteurs">
                <h3>Acteurs principaux</h3>
                <div class="liste-acteurs">
                    <?php foreach ($acteurs as $acteur): ?>
                        <div class="acteur">
                            <span><?= htmlspecialchars($acteur['prenom'] . ' ' . $acteur['nom']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="film-retour">
            <a href="../index.php">← Retour à l'accueil</a>
        </div>
    <?php endif; ?>
</section>

<?php require_once '../orga/footer.php'; ?>