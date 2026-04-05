<?php
require_once '../orga/database.php';
$titre_page = 'Connexion';
require_once '../orga/header.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_utilisateur = $_POST['nom_utilisateur'] ?? '';
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if (empty($nom_utilisateur) || empty($mot_de_passe)) {
        $erreur = 'Veuillez remplir tous les champs.';
    } else {
        $requete = $pdo->prepare('SELECT id, nom_utilisateur, mot_de_passe FROM utilisateurs WHERE nom_utilisateur = ?');
        $requete->execute([$nom_utilisateur]);
        $utilisateur = $requete->fetch();

        if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
            $_SESSION['utilisateur_id'] = $utilisateur['id'];
            $_SESSION['nom_utilisateur'] = $utilisateur['nom_utilisateur'];
            header('Location: ../index.php');
            exit;
        } else {
            $erreur = 'Nom d\'utilisateur ou mot de passe incorrect.';
        }
    }
}
?>

<section class="connexion">
    <header class="page-header">
        <h2>Connexion</h2>
        <nav class="breadcrumb">
            <a href="../index.php">Accueil</a> > Connexion
        </nav>
    </header>

    <?php if ($erreur): ?>
        <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <form method="POST" class="form-connexion">
        <div class="form-group">
            <label for="nom_utilisateur">Nom d'utilisateur</label>
            <input type="text" id="nom_utilisateur" name="nom_utilisateur"
                value="<?= htmlspecialchars($nom_utilisateur) ?>" required>
        </div>

        <div class="form-group">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
        </div>

        <button type="submit" class="btn-connexion">Se connecter</button>
    </form>

    <div class="lien-inscription">
        <p>Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
    </div>
</section>

<?php require_once '../orga/footer.php'; ?>