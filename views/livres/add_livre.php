<?php
require_once "../../controllers/addLivreController.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un livre - Bibliothèque</title>
    <link rel="stylesheet" href="../../assets/style/style.css">
</head>
<body>
  
       <?php include '../partials/header.php'; ?>

        <main>
            <div class="form-container">
                <h2>➕ Ajouter un nouveau livre</h2>
                
                <?php if (!empty($message)): ?>
                    <div class="alert success"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>
                
                <?php if (!empty($error)): ?>
                    <div class="alert error"><?= $error ?></div>
                <?php endif; ?>

                <form action="../../controllers/addLivreController.php" method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="code">📌 Code du livre *</label>
                            <input type="text" name="code" id="code" placeholder="Ex: LIV001" required>
                        </div>
                        <div class="form-group">
                            <label for="titre">📖 Titre *</label>
                            <input type="text" name="titre" id="titre" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="auteur">✍️ Auteur *</label>
                            <input type="text" name="auteur" id="auteur" required>
                        </div>
                        <div class="form-group">
                            <label for="edition">🏢 Édition</label>
                            <input type="text" name="edition" id="edition">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="prix">💰 Prix (TND) *</label>
                            <input type="number" step="0.01" name="prix" id="prix" required>
                        </div>
                        <div class="form-group">
                            <label for="stock">📦 Stock *</label>
                            <input type="number" name="stock" id="stock" value="1" required>
                        </div>
                        <div class="form-group">
                            <label for="annee">📅 Année de publication</label>
                            <input type="number" name="annee" id="annee" min="1000" max="<?= date('Y') ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="categorie">🏷️ Catégorie</label>
                            <input type="text" name="categorie" id="categorie" placeholder="Roman, Science-fiction...">
                        </div>
                        <div class="form-group">
                            <label for="image">🖼️ Image de couverture</label>
                            <input type="file" name="image" id="image" accept="image/*">
                            <small>Formats: JPG, PNG, GIF (Max 2 Mo)</small>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">📝 Description</label>
                        <textarea name="description" id="description" rows="4"></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">✅ Ajouter
                            <?php include '../partials/footer.php'; ?>