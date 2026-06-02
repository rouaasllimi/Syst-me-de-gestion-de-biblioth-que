<?php
$livre = $GLOBALS['livre'] ?? null;
if (!$livre) {
    header("Location: AdminController.php?action=list");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le livre : <?= htmlspecialchars($livre->getTitre()) ?></title>
    <link rel="stylesheet" href="../../assets/style/style.css">
</head>
<body>
<div class="library-container">
    <?php include '../partials/header.php'; ?>

    <main>
        <div class="form-container">
            <h2>✏️ Modifier le livre <?= htmlspecialchars($livre->getCode()) ?></h2>

            <form action="AdminController.php?action=update" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="code" value="<?= htmlspecialchars($livre->getCode()) ?>">
                <input type="hidden" name="image_actuelle" value="<?= htmlspecialchars($livre->getImage()) ?>">

                <div class="form-row">
                    <div class="form-group">
                        <label>Titre *</label>
                        <input type="text" name="titre" value="<?= htmlspecialchars($livre->getTitre()) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Auteur *</label>
                        <input type="text" name="auteur" value="<?= htmlspecialchars($livre->getAuteur()) ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Prix (TND) *</label>
                        <input type="number" step="0.01" name="prix" value="<?= $livre->getPrix() ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Stock *</label>
                        <input type="number" name="stock" value="<?= $livre->getStock() ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Année</label>
                        <input type="number" name="annee" value="<?= $livre->getAnneePublication() ?? '' ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Édition</label>
                        <input type="text" name="edition" value="<?= htmlspecialchars($livre->getEdition() ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Catégorie</label>
                        <input type="text" name="categorie" value="<?= htmlspecialchars($livre->getCategorie() ?? '') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4"><?= htmlspecialchars($livre->getDescription() ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>Image actuelle :</label><br>
                    <img src="../<?= $livre->getImageUrl() ?>" alt="Couverture" style="max-width: 150px;"><br>
                    <label>Changer l'image (laisser vide pour garder)</label>
                    <input type="file" name="image" accept="image/*">
                </div>

                <button type="submit" class="btn btn-primary">💾 Enregistrer les modifications</button>
                <a href="AdminController.php?action=list" class="btn btn-secondary">Retour</a>
            </form>
        </div>
    </main>

    <?php include '../partials/footer.php'; ?>
</div>
</body>
</html>