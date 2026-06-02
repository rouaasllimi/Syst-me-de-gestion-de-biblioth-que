<?php
// This file is included by AdminController.php (action=list)
// $livres (array of Livre objects) is available from the global scope
$livres = $GLOBALS['livres'] ?? [];
$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des livres - Admin</title>
    <link rel="stylesheet" href="../../assets/style/style.css">
</head>
<body>
<div class="library-container">
    <?php include '../partials/header.php'; ?>

    <main>
        <h2>📚 Gestion des livres (Admin)</h2>

        <?php if ($success): ?>
            <div class="alert success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>

        <p><a href="../../controllers/AdminController.php?action=list" class="btn btn-primary">Rafraîchir</a></p>

        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Catégorie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($livres as $livre): ?>
                <tr>
                    <td><?= htmlspecialchars($livre->getCode()) ?></td>
                    <td><?= htmlspecialchars($livre->getTitre()) ?></td>
                    <td><?= htmlspecialchars($livre->getAuteur()) ?></td>
                    <td><?= $livre->getPrixFormate() ?></td>
                    <td><?= $livre->getStock() ?></td>
                    <td><?= htmlspecialchars($livre->getCategorie() ?? '—') ?></td>
                    <td>
  <a href="../../controllers/AdminController.php?action=edit&code=<?= urlencode($livre->getCode()) ?>" class="btn btn-warning">✏️ Modifier</a>
<a href="../../controllers/AdminController.php?action=delete&code=<?= urlencode($livre->getCode()) ?>" class="btn btn-danger" onclick="return confirm('Supprimer ce livre ?')">🗑️ Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <?php include '../partials/footer.php'; ?>
</div>
</body>
</html>