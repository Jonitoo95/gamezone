<?php
require_once __DIR__ . '/../../src/includes/session.php';
require_once __DIR__ . '/../../src/pages/admin_inscrits.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAMEZONE — Inscrits au tournoi</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <?php include __DIR__ . '/header.php'; ?>

    <main class="container container-large">
        <div class="card table-card">
            <div class="card-header-flex">
                <div>
                    <h1>Inscrits : <?php echo htmlspecialchars($tournoi['nom']); ?></h1>
                    <p class="subtitle">Jeu : <strong><?php echo htmlspecialchars($tournoi['jeu']); ?></strong> | Date : <strong><?php echo $date_fr; ?></strong> (<?php echo $nb_inscrits; ?> inscrit<?php echo $nb_inscrits > 1 ? 's' : ''; ?>)</p>
                </div>
                <div>
                    <a href="tournois.php" class="btn-secondary">← Retour aux tournois</a>
                </div>
            </div>

            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'supprime') { ?>
                <div class="success-banner message-espace">
                    L'inscription a été supprimée avec succès.
                </div>
            <?php } ?>

            <div class="table-responsive">
                <table class="game-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Email</th>
                            <th class="texte-droite">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($nb_inscrits == 0) { ?>
                            <tr>
                                <td colspan="5" class="cellule-vide">Aucun joueur n'est encore inscrit à ce tournoi.</td>
                            </tr>
                        <?php } ?>

                        <?php foreach ($liste_joueurs as $joueur) { ?>
                            <tr>
                                <td><span class="id-pill">#<?php echo $joueur['id']; ?></span></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($joueur['nom']); ?></td>
                                <td><?php echo htmlspecialchars($joueur['prenom']); ?></td>
                                <td><?php echo htmlspecialchars($joueur['email']); ?></td>
                                <td class="texte-droite">
                                    <!-- Suppression d'une inscription (Section 10 du modop) -->
                                    <form action="../../src/actions/supprimer_inscription.php" method="post" class="action-form" onsubmit="return confirm('Retirer ce joueur du tournoi ?');">
                                        <input type="hidden" name="tournoi_id" value="<?php echo $tournoi_id; ?>">
                                        <input type="hidden" name="joueur_id" value="<?php echo $joueur['id']; ?>">
                                        <button type="submit" class="btn-secondary btn-small btn-danger">Retirer</button>
                                    </form>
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
