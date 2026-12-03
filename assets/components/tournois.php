<?php
require_once __DIR__ . '/../../src/includes/session.php';
require_once __DIR__ . '/../../src/pages/tournois.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAMEZONE — Liste des Tournois</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <?php include __DIR__ . '/header.php'; ?>

    <main class="container container-large">
        <div class="card table-card">
            <div class="card-header-flex">
                <div>
                    <h1>Tournois Disponibles</h1>
                    <p class="subtitle">Consultez les tournois et inscrivez-vous</p>
                </div>
                <?php if (isset($_SESSION['type']) && $_SESSION['type'] == 1) { ?>
                    <div>
                        <a href="admin_tournoi.php" class="btn-primary">+ Créer un tournoi</a>
                    </div>
                <?php } ?>
            </div>

            <?php if (!empty($message)) { ?>
                <div class="<?php echo $messageType; ?> message-espace">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>

            <div class="table-responsive">
                <table class="game-table">
                    <thead>
                        <tr>
                            <th>Nom du Tournoi</th>
                            <th>Jeu</th>
                            <th>Date</th>
                            <th class="texte-droite">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($liste_tournois)) { ?>
                            <tr>
                                <td colspan="4" class="cellule-vide">Aucun tournoi disponible actuellement.</td>
                            </tr>
                        <?php } ?>

                        <?php foreach ($liste_tournois as $tournoi) { 
                            $est_inscrit = in_array($tournoi['id'], $mes_inscriptions);
                            $date_fr = date("d/m/Y", strtotime($tournoi['date']));
                        ?>
                            <tr>
                                <td class="fw-bold">
                                    <?php echo htmlspecialchars($tournoi['nom']); ?>
                                </td>
                                <td>
                                    <div class="table-logo-container">
                                        <?php if ($tournoi['logo_url'] !== '') { ?>
                                            <img src="<?php echo htmlspecialchars($tournoi['logo_url']); ?>" alt="Logo de <?php echo htmlspecialchars($tournoi['jeu']); ?>" class="table-logo">
                                        <?php } ?>
                                        <span class="badge-game"><?php echo htmlspecialchars($tournoi['jeu']); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="date-tournoi"><?php echo $date_fr; ?></span>
                                </td>
                                <td class="texte-droite">
                                    <?php
                                    // 1. Pour les administrateurs : boutons de gestion (Sections 9, 10, 11 du modop)
                                    if (isset($_SESSION['type']) && $_SESSION['type'] == 1) { ?>
                                        <a href="admin_inscrits.php?tournoi_id=<?php echo $tournoi['id']; ?>" class="btn-secondary btn-small btn-espace">Inscrits</a>
                                        <a href="admin_tournoi.php?id=<?php echo $tournoi['id']; ?>" class="btn-secondary btn-small btn-espace">Modifier</a>
                                        <form action="../../src/actions/supprimer_tournoi.php" method="post" class="action-form" onsubmit="return confirm('Confirmer la suppression de ce tournoi ?');">
                                            <input type="hidden" name="id" value="<?php echo $tournoi['id']; ?>">
                                            <button type="submit" class="btn-secondary btn-small btn-danger">Supprimer</button>
                                        </form>
                                    <?php 
                                    // 2. Pour les joueurs connectés : bouton d'inscription (Section 6 du modop)
                                    } elseif (isset($_SESSION['id'])) { 
                                        if ($est_inscrit) { ?>
                                            <span class="badge-game badge-inscrit">Inscrit ✓</span>
                                            <form action="../../src/actions/desinscrire.php" method="post" class="action-form" onsubmit="return confirm('Se désinscrire de ce tournoi ?');">
                                                <input type="hidden" name="tournoi_id" value="<?php echo $tournoi['id']; ?>">
                                                <button type="submit" class="btn-secondary btn-small">Annuler</button>
                                            </form>
                                        <?php } else { ?>
                                            <form action="../../src/actions/inscrire.php" method="post" class="action-form">
                                                <input type="hidden" name="tournoi_id" value="<?php echo $tournoi['id']; ?>">
                                                <button type="submit" class="btn-primary btn-small">S'inscrire</button>
                                            </form>
                                        <?php } ?>
                                    <?php 
                                    // 3. Pour les visiteurs non connectés
                                    } else { ?>
                                        <a href="connexion.php" class="btn-secondary btn-small">Connexion requise</a>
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
