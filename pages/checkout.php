<?php
require_once '../orga/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: ../pages/connexion.php');
    exit;
}

$titre_page = 'Finaliser ma commande';
require_once '../orga/header.php';

$id_utilisateur = $_SESSION['utilisateur_id'];
$erreur = null;

$requete = $pdo->prepare('
    SELECT f.*, 1 as quantite
    FROM panier p
    JOIN films f ON p.film_id = f.id
    WHERE p.utilisateur_id = ?
    ORDER BY f.titre
');
$requete->execute([$id_utilisateur]);
$films_panier = $requete->fetchAll();

$total = 0;
foreach ($films_panier as $film) {
    $total += $film['prix'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        foreach ($films_panier as $film) {
            $requete_achat = $pdo->prepare('INSERT IGNORE INTO achats (utilisateur_id, film_id, prix) VALUES (?, ?, ?)');
            $requete_achat->execute([$id_utilisateur, $film['id'], $film['prix']]);
        }

        $requete_vidage = $pdo->prepare('DELETE FROM panier WHERE utilisateur_id = ?');
        $requete_vidage->execute([$id_utilisateur]);

        $pdo->commit();

        $_SESSION['success'] = 'Achat effectué avec succès ! Les films ont été ajoutés à votre collection.';
        header('Location: confirmation_simple.php');
        exit;

    } catch (PDOException $e) {
        $pdo->rollBack();
        $erreur = 'Une erreur est survenue lors de la commande.';
    }
}
?>

<section class="checkout">
    <div class="page-header">
        <h1>Finaliser ma commande</h1>
        <nav class="breadcrumb">
            <a href="../index.php">Accueil</a> > Panier > Commande
        </nav>
    </div>

    <?php if ($erreur): ?>
        <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <?php if (empty($films_panier)): ?>
        <div class="panier-vide">
            <p>Votre panier est vide.</p>
            <a href="../index.php" class="btn-continuer">Continuer mes achats</a>
        </div>
    <?php else: ?>
        <div class="checkout-container">
            <div class="checkout-recap">
                <h2>Récapitulatif de votre commande</h2>

                <div class="films-liste">
                    <?php foreach ($films_panier as $film): ?>
                        <div class="film-item">
                            <div class="film-info">
                                <h3><?= htmlspecialchars($film['titre']) ?></h3>
                            </div>
                            <div class="film-sous-total">
                                <?= number_format($film['prix'], 2) ?> €
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="checkout-total">
                    <div class="total-ligne">
                        <span>Total:</span>
                        <span class="total-montant"><?= number_format($total, 2) ?> €</span>
                    </div>
                </div>
            </div>

            <div class="checkout-form">
                <h2>Informations de livraison</h2>

                <form method="POST" class="form-commande">
                    <div class="form-group">
                        <label for="email">Email de confirmation</label>
                        <input type="email" id="email" name="email" required
                            value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="nom">Nom complet</label>
                        <input type="text" id="nom" name="nom" required
                            value="<?= htmlspecialchars($_SESSION['nom'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="adresse">Adresse</label>
                        <input type="text" id="adresse" name="adresse" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="code_postal">Code postal</label>
                            <input type="text" id="code_postal" name="code_postal" required>
                        </div>
                        <div class="form-group">
                            <label for="ville">Ville</label>
                            <input type="text" id="ville" name="ville" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="paiement">Méthode de paiement</label>
                        <select id="paiement" name="paiement" required>
                            <option value="carte">Carte bancaire</option>
                            <option value="paypal">PayPal</option>
                            <option value="bitcoin">Bitcoin</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <a href="panier.php" class="btn-retour">Retour au panier</a>
                        <button type="submit" class="btn-confirmer">Confirmer la commande</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php require_once '../orga/footer.php'; ?>