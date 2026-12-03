<?php
require_once __DIR__ . '/../../src/includes/session.php';
require_once __DIR__ . '/../../src/pages/joueurs.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAMEZONE — Liste des Joueurs</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <?php include __DIR__ . '/header.php'; ?>

    <main class="container container-large">
        <div class="card table-card">
            <div class="card-header-flex">
                <div>
                    <h1>Liste des Joueurs Inscrits</h1>
                    <p class="subtitle">Consultation des inscriptions enregistrées</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="game-table">
                    <thead><tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Rôle</th></tr></thead>
                    <tbody>
                        <?php foreach ($liste_joueurs as $joueur) { ?>
                            <tr>
                                <td><span class="id-pill">#<?php echo $joueur['id']; ?></span></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($joueur['nom']); ?></td>
                                <td><?php echo htmlspecialchars($joueur['prenom']); ?></td>
                                <td><?php echo htmlspecialchars($joueur['email']); ?></td>
                                <td>
                                    <?php if ($joueur['type'] == 1) { ?>
                                        <span class="badge-game badge-admin">Administrateur</span>
                                    <?php } else { ?>
                                        <span class="badge-game">Joueur</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </main>

</body>
</html>
