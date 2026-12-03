<?php
require_once __DIR__ . '/../../src/includes/session.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAMEZONE — Connexion</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>
    <main class="container">
        <div class="card form-card">
            <div class="card-header">
                <h1>CONNEXION</h1>
                <p class="subtitle">Connectez-vous pour accéder à votre espace</p>
            </div>

            <form action="../../src/actions/traitement.php" method="post" class="game-form">
                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" placeholder="nom@exemple.fr" required>
                </div>
                <div class="form-group">
                    <label for="mdp">Mot de passe :</label>
                    <input type="password" id="mdp" name="mdp" placeholder="Entrez votre mot de passe" required>
                    <a href="mot_de_passe_oublie.php" class="email-link lien-oubli">Mot de passe oublié ?</a>
                </div>

                <?php
                if (isset($_GET['msg']) && $_GET['msg'] == 'mdp_modifie') {
                    echo "<div class='error-banner-sm message-succes message-espace-petit'>";
                    echo "Votre mot de passe a bien été modifié. Vous pouvez vous connecter.";
                    echo "</div>";
                }
                if (isset($_GET['erreur'])) {
                    echo "<div class='error-banner-sm message-espace-petit'>";
                    echo "Email ou mot de passe incorrect.";
                    echo "</div>";
                }
                ?>

                <div class="form-actions">
                    <button type="submit" name="envoi" class="btn-submit">SE CONNECTER</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
