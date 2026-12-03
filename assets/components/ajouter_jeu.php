<?php
require_once __DIR__ . '/../../src/includes/session.php';
require_once __DIR__ . '/../../src/pages/ajouter_jeu.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAMEZONE — Ajouter un jeu</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main class="container">
        <div class="card form-card">
            <div class="card-header">
                <h1>AJOUTER UN JEU</h1>
                <p class="subtitle">Renseignez le jeu et sélectionnez son logo</p>
            </div>

            <?php if ($erreur !== '') { ?>
                <div class="error-banner-sm message-espace">
                    <?php echo htmlspecialchars($erreur); ?>
                </div>
            <?php } ?>

            <!-- multipart/form-data permet d'envoyer le fichier avec les champs texte. -->
            <form action="../../src/actions/ajouter_jeu.php" method="post" enctype="multipart/form-data" class="game-form">

                <div class="form-group">
                    <label for="nom">Nom du jeu :</label>
                    <input type="text" id="nom" name="nom" maxlength="50" required>
                </div>

                <div class="form-group">
                    <label for="description">Description :</label>
                    <textarea id="description" name="description" rows="4"></textarea>
                </div>

                <div class="form-group">
                    <label for="note">Note</label>
                    <select id="note" name="note">
                        <option value="">Non renseigné</option>
                        <option value="0">0</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="logo">Logo :</label>
                    <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp" required>
                    <p class="subtitle">JPEG, PNG ou WebP — 2 Mo maximum.</p>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">Ajouter le jeu</button>
                    <a href="jeux.php" class="btn-secondary lien-retour">Retour aux jeux</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
