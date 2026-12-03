<?php
require_once __DIR__ . '/../../src/includes/session.php';
require_once __DIR__ . '/../../src/pages/reinitialiser.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAMEZONE — Nouveau mot de passe</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>
    <main class="container">
        <div class="card form-card">
            <div class="card-header">
                <h1>NOUVEAU MOT DE PASSE</h1>
                <p class="subtitle">Créez votre nouveau mot de passe sécurisé</p>
            </div>

            <?php if (isset($_GET['erreur']) && $_GET['erreur'] === 'mdp') { ?>
                <div class="error-banner-sm message-espace">
                    Le mot de passe doit contenir au moins 8 caractères.
                </div>
            <?php } ?>

            <form action="../../src/actions/traitement_reinitialiser.php" method="post" class="game-form">
                <!-- On cache le token dans le formulaire pour l'envoyer au traitement -->
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                
                <div class="form-group">
                    <label for="mdp">Nouveau mot de passe :</label>
                    <input type="password" id="mdp" name="mdp" placeholder="8 caractères minimum" minlength="8" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-submit">VALIDER</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
