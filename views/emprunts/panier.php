<?php
session_start();
require_once "../../config/db_connect.php";
require_once "../../models/EmpruntManager.php";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$empruntManager = new EmpruntManager($db);
$emprunts = $empruntManager->getEmpruntsByUser($_SESSION['user_id']);

// Afficher les messages
$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['success']);
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes emprunts - Bibliothèque</title>
    <link rel="stylesheet" href="../../assets/style/style.css">
</head>
<body>
    <?php include '../partials/header.php'; ?>
        <main>
            <div class="panier-section">
                <h2>📖 Mes emprunts en cours</h2>
                
                <?php if (!empty($success)): ?>
                    <div class="alert success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                
                <?php if (!empty($error)): ?>
                    <div class="alert error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php
                $empruntsActifs = array_filter($emprunts, function($e) {
                    return $e->isEnCours() || $e->isEnRetard();
                });
                $empruntsPasses = array_filter($emprunts, function($e) {
                    return $e->isRendu();
                });
                ?>

                <?php if (empty($empruntsActifs)): ?>
                    <div class="alert info">📭 Vous n'avez aucun emprunt en cours.</div>
                <?php else: ?>
                    <div class="emprunts-list">
                        <?php foreach ($empruntsActifs as $emprunt): ?>
                            <div class="emprunt-card <?= $emprunt->isEnRetard() ? 'overdue' : '' ?>">
                                <div class="emprunt-info">
                                    <h3><?= htmlspecialchars($emprunt->getLivreTitre()) ?></h3>
                                    <p>✍️ <?= htmlspecialchars($emprunt->getLivreAuteur()) ?></p>
                                    <p>📅 Emprunté le : <?= date('d/m/Y', strtotime($emprunt->getDateEmprunt())) ?></p>
                                    <p>📅 À retourner avant le : <?= date('d/m/Y', strtotime($emprunt->getDateRetourPrevue())) ?></p>
                                    <?php if ($emprunt->isEnRetard()): ?>
                                        <p class="overdue-label">⚠️ EN RETARD !</p>
                                    <?php else: ?>
                                        <p>⏰ Jours restants : <?= $emprunt->getJoursRestants() ?> jours</p>
                                    <?php endif; ?>
                                </div>
                                <div class="emprunt-actions">
                                    <a href="../../controllers/empruntController.php?action=retourner&id=<?= $emprunt->getId() ?>" 
                                       class="btn btn-success" 
                                       onclick="return confirm('Confirmer le retour de ce livre ?')">
                                       ✅ Retourner
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($empruntsPasses)): ?>
                    <h3 style="margin-top: 40px;">📜 Historique des emprunts</h3>
                    <div class="historique-list">
                        <table>
                            <thead>
                                <tr><th>Titre</th><th>Auteur</th><th>Date emprunt</th><th>Date retour</th><th>Statut</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($empruntsPasses as $emprunt): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($emprunt->getLivreTitre()) ?></td>
                                        <td><?= htmlspecialchars($emprunt->getLivreAuteur()) ?></td>
                                        <td><?= date('d/m/Y', strtotime($emprunt->getDateEmprunt())) ?></td>
                                        <td><?= $emprunt->getDateRetourReelle() ? date('d/m/Y', strtotime($emprunt->getDateRetourReelle())) : '-' ?></td>
                                        <td><span class="badge-rentre">Rendu</span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </main>

        <footer class="library-footer">
            <p>&copy; 2025 - Bibliothèque Municipale | Tous droits réservés</p>
        </footer>
    </div>
<?php include '../partials/footer.php'; ?>
</body>
</html>