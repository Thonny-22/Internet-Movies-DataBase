<?php
if (isset($_POST['create_tables'])) {
    try {
        require_once 'orga/database.php';

        $sql = "
        CREATE TABLE IF NOT EXISTS commandes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            utilisateur_id INT NOT NULL,
            total DECIMAL(10,2) NOT NULL,
            statut VARCHAR(50) DEFAULT 'en_attente',
            cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
        )";
        $pdo->exec($sql);
        echo "<p class='success'>Table 'commandes' créée avec succès.</p>";

        $sql = "
        CREATE TABLE IF NOT EXISTS commande_films (
            id INT AUTO_INCREMENT PRIMARY KEY,
            commande_id INT NOT NULL,
            film_id INT NOT NULL,
            prix DECIMAL(5,2) NOT NULL,
            FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
            FOREIGN KEY (film_id) REFERENCES films(id) ON DELETE CASCADE
        )";
        $pdo->exec($sql);
        echo "<p class='success'>Table 'commande_films' créée avec succès.</p>";

        $sql = "ALTER TABLE achats ADD COLUMN IF NOT EXISTS prix DECIMAL(5,2) NOT NULL DEFAULT 0.00";
        $pdo->exec($sql);
        echo "<p class='success'>Colonne 'prix' ajoutée à la table 'achats'.</p>";

        echo "<h3 class='success'>Toutes les tables ont été créées avec succès !</h3>";
        echo "<p><a href='index.php'>Retour au site</a></p>";

    } catch (PDOException $e) {
        echo "<p class='error'>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
    }
} else {
    ?>
    <!DOCTYPE html>
    <html>

    <head>
        <meta charset="UTF-8">
        <title>Création des tables</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 40px;
                background: #f5f5f5;
            }

            .container {
                max-width: 600px;
                margin: 0 auto;
                background: white;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            }

            h1 {
                color: #2c3e50;
                text-align: center;
            }

            h3 {
                color: #27ae60;
            }

            .success {
                color: #27ae60;
            }

            .error {
                color: #e74c3c;
            }

            button {
                padding: 10px 20px;
                background: #3498db;
                color: white;
                border: none;
                cursor: pointer;
            }

            button:hover {
                background: #2980b9;
            }
        </style>
    </head>

    <body>
        <div class="container">
            <h1>Création des tables de commandes</h1>
            <p>Ce script va créer les tables nécessaires pour le processus de commande.</p>
            <ul>
                <li><strong>commandes</strong> : Pour stocker les commandes</li>
                <li><strong>commande_films</strong> : Pour lier les films aux commandes</li>
                <li><strong>achats</strong> : Ajout de la colonne prix</li>
            </ul>
            <form method="POST">
                <button type="submit" name="create_tables">Créer les tables</button>
            </form>

        <?php } ?>
    </div>
</body>

</html>