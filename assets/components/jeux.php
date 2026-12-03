<?php
require_once __DIR__ . '/../../src/includes/session.php';
require_once __DIR__ . '/../../src/pages/jeux.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAMEZONE - Liste des Jeux</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <?php include __DIR__ . '/header.php'; ?>

    <main class="container container-large">
        <div class="card table-card">
            <div class="card-header-flex">
                <div>
                    <h1>Liste des Jeux Disponibles</h1>
                    <p class="subtitle">Consultation des jeux du tournoi</p>
                </div>
                <?php if (isset($_SESSION['id']) && ($_SESSION['type'] ?? 0) == 1) { ?>
                    <a href="ajouter_jeu.php" class="btn-primary">+ Ajouter un jeu</a>
                <?php } ?>
            </div>

            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'ajoute') { ?>
                <div class="success-banner message-espace">Le jeu et son logo ont bien été ajoutés.</div>
            <?php } ?>

            <div class="table-responsive">
                <table class="game-table">
                    <thead><tr><th>Nom du Jeu</th><th>Description</th><th>Note</th></tr></thead>
                    <tbody>
                        <?php foreach ($liste_jeux as $jeu) { ?>
                            <tr>
                                <td class="game-cell">
                                    <div class="table-logo-container">
                                        <?php if ($jeu['logo_url'] !== '') { ?>
                                            <img src="<?php echo htmlspecialchars($jeu['logo_url']); ?>" alt="Logo de <?php echo htmlspecialchars($jeu['nom']); ?>" class="table-logo">
                                        <?php } ?>
                                        <span class="badge-game game-badge"><?php echo htmlspecialchars($jeu['nom']); ?></span>
                                    </div>
                                </td>
                                <td class="game-cell game-desc"><?php echo htmlspecialchars($jeu['description'] ?? ''); ?></td>
                                <?php
                                // Choisir la classe CSS de la case selon la note : 0 = rouge, 5 = vert.
                                $classeNote = '';
                                if ($jeu['note'] !== null && $jeu['note'] == 0) {
                                    $classeNote = 'note-rouge';
                                } elseif ($jeu['note'] == 5) {
                                    $classeNote = 'note-verte';
                                }
                                ?>
                                <td class="game-cell <?php echo $classeNote; ?>">
                                    <?php if ($jeu['note'] === null) { ?>
                                        Non renseigné
                                    <?php } else { ?>
                                        <?php echo (int)$jeu['note']; ?> / 5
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
