<?php
require_once '../orga/database.php';
$titre_page = 'Inscription';
require_once '../orga/header.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_utilisateur = $_POST['nom_utilisateur'] ?? '';
    $email = $_POST['email'] ?? '';
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $mot_de_passe_confirm = $_POST['mot_de_passe_confirm'] ?? '';

    if (empty($nom_utilisateur) || empty($email) || empty($mot_de_passe) || empty($mot_de_passe_confirm)) {
        $erreur = 'Veuillez remplir tous les champs.';
    } elseif ($mot_de_passe !== $mot_de_passe_confirm) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($mot_de_passe) < 6) {
        $erreur = 'Le mot de passe doit contenir au moins 6 caractères.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO utilisateurs (nom_utilisateur, email, mot_de_passe) VALUES (?, ?, ?)');
            $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $stmt->execute([$nom_utilisateur, $email, $mot_de_passe_hash]);

            header('Location: connexion.php?inscrit=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $erreur = 'Ce nom d\'utilisateur ou cet email est déjà utilisé.';
            } else {
                $erreur = 'Une erreur est survenue. Veuillez réessayer.';
            }
        }
    }
}
?>

<section class="inscription">
    <header class="page-header">
        <h2>Inscription</h2>
        <nav class="breadcrumb">
            <a href="../index.php">Accueil</a> > Inscription
        </nav>
    </header>

    <?php if ($erreur): ?>
        <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <form method="POST" class="form-inscription">
        <div class="form-group">
            <label for="nom_utilisateur">Nom d'utilisateur :</label>
            <input type="text" id="nom_utilisateur" name="nom_utilisateur" required>
        </div>

        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="mot_de_passe">Mot de passe :</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="6">
        </div>

        <div class="form-group">
            <label for="mot_de_passe_confirm">Confirmer le mot de passe :</label>
            <input type="password" id="mot_de_passe_confirm" name="mot_de_passe_confirm" required minlength="6">
        </div>

        <button type="submit" class="btn-submit">S'inscrire</button>
    </form>

    <p class="form-link">
        Déjà un compte ? <a href="/Internet-Movies-DataBase/pages/connexion.php">Se connecter</a>
    </p>
</section>

<?php require_once '../orga/footer.php'; ?>