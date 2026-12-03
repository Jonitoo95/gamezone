<?php
require_once __DIR__ . '/../../src/includes/session.php';
require_once __DIR__ . '/../../src/pages/profil.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAMEZONE — Mon profil</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main class="container">
        <?php if ($message !== '') { ?>
            <div class="<?php echo $messageType; ?> message-espace">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <div class="card profil-card">
            <div class="card-header"><h1>MON PROFIL</h1></div>
            <!-- Étapes 3 et 4 : afficher les informations dans un formulaire modifiable. -->
            <form action="../../src/actions/modifier_profil.php" method="post" class="game-form">
                <div class="form-group">
                    <label for="nom">Nom :</label>
                    <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($joueur['nom']); ?>" maxlength="50" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom :</label>
                    <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($joueur['prenom']); ?>" maxlength="50" required>
                </div>
                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($joueur['email']); ?>" maxlength="100" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-submit">Enregistrer mes informations</button>
                </div>
            </form>
        </div>

        <div class="card profil-card">
            <div class="card-header"><h2>MODIFIER MON MOT DE PASSE</h2></div>
            <form action="../../src/actions/modifier_mdp.php" method="post" class="game-form">
                <div class="form-group">
                    <label for="nouveau_mdp">Nouveau mot de passe :</label>
                    <input type="password" id="nouveau_mdp" name="nouveau_mdp" autocomplete="new-password" minlength="8" placeholder="8 caractères minimum" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-submit">Modifier mon mot de passe</button>
                </div>
            </form>
        </div>

        <div class="card profil-card">
            <div class="card-header"><h2>MES TOURNOIS</h2></div>
            <div class="table-responsive">
                <table class="game-table">
                    <thead>
                        <tr><th>Tournoi</th><th>Jeu</th><th>Date</th><th class="texte-droite">Action</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($tournois)) { ?>
                            <tr><td colspan="4" class="cellule-vide">Vous n’êtes inscrit à aucun tournoi.</td></tr>
                        <?php } ?>
                        <?php foreach ($tournois as $tournoi) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($tournoi['nom']); ?></td>
                                <td><?php echo htmlspecialchars($tournoi['jeu']); ?></td>
                                <td class="date-tournoi"><?php echo date('d/m/Y', strtotime($tournoi['date'])); ?></td>
                                <td class="texte-droite">
                                    <!-- Étapes 7 et 8 : désinscription par un formulaire POST. -->
                                    <form action="../../src/actions/desinscrire.php" method="post" class="action-form" onsubmit="return confirm('Se désinscrire de ce tournoi ?');">
                                        <input type="hidden" name="tournoi_id" value="<?php echo (int)$tournoi['id']; ?>">
                                        <input type="hidden" name="origine" value="profil">
                                        <button type="submit" class="btn-secondary btn-small">Se désinscrire</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <a href="tournois.php" class="btn-secondary lien-retour">Voir tous les tournois</a>
        </div>
    </main>
</body>
</html>
