<?php
require_once __DIR__ . '/../../src/includes/session.php';
require_once __DIR__ . '/../../src/pages/admin_tournoi.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAMEZONE — <?php echo $est_modification ? 'Modifier' : 'Créer'; ?> un tournoi</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <?php include __DIR__ . '/header.php'; ?>

    <main class="container">
        <div class="card form-card">
            <div class="card-header">
                <h1><?php echo $est_modification ? 'MODIFIER LE TOURNOI' : 'CRÉER UN TOURNOI'; ?></h1>
                <p class="subtitle"><?php echo $est_modification ? 'Mise à jour des informations du tournoi' : 'Ajouter un nouveau tournoi à la compétition'; ?></p>
            </div>

            <?php if (!empty($erreur)) { ?>
                <div class="error-banner message-espace">
                    <?php echo htmlspecialchars($erreur); ?>
                </div>
            <?php } ?>

            <form action="admin_tournoi.php<?php echo $est_modification ? '?id='.$id : ''; ?>" method="post" class="game-form">
                <div class="form-group">
                    <label for="nom">Nom du Tournoi :</label>
                    <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($nom); ?>" placeholder="Ex: Tournoi d'Hiver Valorant" maxlength="100" required>
                </div>

                <div class="form-group">
                    <label for="jeu_id">Jeu associé :</label>
                    <select id="jeu_id" name="jeu_id" required>
                        <option value="" disabled <?php echo ($jeu_id == 0) ? 'selected' : ''; ?>>Sélectionnez un jeu</option>
                        <?php foreach ($liste_jeux as $jeu) { ?>
                            <option value="<?php echo $jeu['id']; ?>" <?php echo ($jeu['id'] == $jeu_id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($jeu['nom']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="date">Date de l'événement :</label>
                    <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($date); ?>" required>
                </div>

                <div class="form-actions">
                    <button type="submit" name="envoi" class="btn-submit">
                        <?php echo $est_modification ? 'ENREGISTRER LES MODIFICATIONS' : 'CRÉER LE TOURNOI'; ?>
                    </button>
                    <a href="tournois.php" class="btn-secondary lien-retour">Retour aux tournois</a>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
