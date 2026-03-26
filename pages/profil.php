<?php
require_once '../orga/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: /pages/connexion.php');
    exit;
}

$titre_page = 'Profil';
require_once '../orga/header.php';

$erreur = '';
$success = '';

$utilisateur_id = $_SESSION['utilisateur_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'change_password') {
        $ancien_mot_de_passe = $_POST['ancien_mot_de_passe'] ?? '';
        $nouveau_mot_de_passe = $_POST['nouveau_mot_de_passe'] ?? '';
        $nouveau_mot_de_passe_confirm = $_POST['nouveau_mot_de_passe_confirm'] ?? '';

        if (empty($ancien_mot_de_passe) || empty($nouveau_mot_de_passe) || empty($nouveau_mot_de_passe_confirm)) {
            $erreur = 'Veuillez remplir tous les champs.';
        } elseif ($nouveau_mot_de_passe !== $nouveau_mot_de_passe_confirm) {
            $erreur = 'Les nouveaux mots de passe ne correspondent pas.';
        } elseif (strlen($nouveau_mot_de_passe) < 6) {
            $erreur = 'Le nouveau mot de passe doit contenir au moins 6 caractères.';
        } else {
            $stmt = $pdo->prepare('SELECT mot_de_passe FROM utilisateurs WHERE id = ?');
            $stmt->execute([$utilisateur_id]);
            $utilisateur = $stmt->fetch();

            if ($utilisateur && password_verify($ancien_mot_de_passe, $utilisateur['mot_de_passe'])) {
                $nouveau_mot_de_passe_hash = password_hash($nouveau_mot_de_passe, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?');
                $stmt->execute([$nouveau_mot_de_passe_hash, $utilisateur_id]);
                $success = 'Mot de passe modifié avec succès.';
            } else {
                $erreur = 'L\'ancien mot de passe est incorrect.';
            }
        }
    }
}

$stmt = $pdo->prepare('
    SELECT f.id, f.titre, f.prix, f.image, a.achete_le
    FROM films f
    JOIN achats a ON f.id = a.film_id
    WHERE a.utilisateur_id = ?
    ORDER BY a.achete_le DESC
');
$stmt->execute([$utilisateur_id]);
$films_achetes = $stmt->fetchAll();
?>

<section class="profil">
    <header class="page-header">
        <h2>Mon profil</h2>
        <nav class="breadcrumb">
            <a href="../index.php">Accueil</a> > Profil
        </nav>
    </header>

    <div class="profil-info">
        <p>Bonjour <strong><?= htmlspecialchars($_SESSION['nom_utilisateur']) ?></strong> !</p>
    </div>

    <?php if ($erreur): ?>
        <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="profil-section">
        <h3>Mes films achetés</h3>
        <?php if (empty($films_achetes)): ?>
            <p>Vous n'avez pas encore acheté de films.</p>
        <?php else: ?>
            <div class="films-achetes">
                <?php foreach ($films_achetes as $film): ?>
                    <div class="film-achete">
                        <a href="./film.php?id=<?= $film['id'] ?>">
                            <img src="../img/<?= htmlspecialchars($film['image']) ?>"
                                alt="<?= htmlspecialchars($film['titre']) ?>">
                        </a>
                        <div class="film-achete-info">
                            <h4>
                                <a href="./film.php?id=<?= $film['id'] ?>">
                                    <?= htmlspecialchars($film['titre']) ?>
                                </a>
                            </h4>
                            <p class="prix"><?= number_format($film['prix'], 2) ?> €</p>
                            <p class="date-achat">Acheté le <?= date('d/m/Y', strtotime($film['achete_le'])) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="profil-section">
        <h3>Changer mon mot de passe</h3>
        <form method="POST" class="form-change-password">
            <input type="hidden" name="action" value="change_password">

            <div class="form-group">
                <label for="ancien_mot_de_passe">Ancien mot de passe :</label>
                <input type="password" id="ancien_mot_de_passe" name="ancien_mot_de_passe" required>
            </div>

            <div class="form-group">
                <label for="nouveau_mot_de_passe">Nouveau mot de passe :</label>
                <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" required minlength="6">
            </div>

            <div class="form-group">
                <label for="nouveau_mot_de_passe_confirm">Confirmer le nouveau mot de passe :</label>
                <input type="password" id="nouveau_mot_de_passe_confirm" name="nouveau_mot_de_passe_confirm" required
                    minlength="6">
            </div>

            <button type="submit" class="btn-submit">Modifier le mot de passe</button>
        </form>
    </div>

    <div class="profil-section">
        <a href="/pages/deconnexion.php" class="btn-logout">Se déconnecter</a>
    </div>
</section>

<?php require_once '../orga/footer.php'; ?>