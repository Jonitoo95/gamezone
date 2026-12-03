<?php
require_once __DIR__ . '/../../src/includes/session.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAMEZONE — Inscription</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <?php include __DIR__ . '/header.php'; ?>

    <main class="container">
        <div class="card form-card">
            <div class="card-header">
                <h1>GAMEZONE</h1>
                <p class="subtitle">Formulaire d'inscription au tournoi</p>
            </div>

            <?php if (isset($_GET['erreur'])) { ?>
                <div class="error-banner-sm">
                    <?php
                    if ($_GET['erreur'] === 'email') {
                        echo 'Cette adresse email est déjà utilisée.';
                    } elseif ($_GET['erreur'] === 'serveur') {
                        echo 'Inscription impossible pour le moment. Réessayez plus tard.';
                    } else {
                        echo 'Vérifiez les champs : noms de 50 caractères maximum, email valide et mot de passe de 8 caractères minimum (72 octets maximum).';
                    }
                    ?>
                </div>
            <?php } ?>

            <form action="../../src/actions/traitement_inscription.php" method="post" class="game-form">
                <div class="form-group">
                    <label for="prenom">Prénom :</label>
                    <input type="text" id="prenom" name="prenom" placeholder="Entrez votre prénom" maxlength="50" required>
                </div>

                <div class="form-group">
                    <label for="nom">Nom :</label>
                    <input type="text" id="nom" name="nom" placeholder="Entrez votre nom" maxlength="50" required>
                </div>

                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" placeholder="nom@exemple.fr" maxlength="100" required>
                </div>

                
                <div class="form-group">
                    <label for="mdp">Mot de passe :</label>
                    <input type="password" id="mdp" name="mdp" placeholder="8 caractères minimum" minlength="8" required>
                </div>

                

                <div class="form-actions">
                    <button type="submit" name="envoi" class="btn-submit">
                        S’INSCRIRE
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
