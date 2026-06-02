<?php
require_once "../../controllers/livreController.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque - Catalogue des livres</title>
    <link rel="stylesheet" href="../../assets/style/style.css">
</head>
<body>
    <div class="library-container">
        
<?php include '../partials/header.php'; ?>

        <main>
            <!-- Section Recherche -->
            <div class="search-section">
                <h2>🔍 Rechercher un livre</h2>
                <form method="GET" action="catalogue.php" class="search-form">
                    <div class="form-group">
                        <input type="text" name="search" placeholder="Titre du livre" value="<?= htmlspecialchars($searchTitre) ?>">
                    </div>
                    <div class="form-group">
                        <input type="text" name="auteur" placeholder="Nom de l'auteur" value="<?= htmlspecialchars($searchAuteur) ?>">
                    </div>
                    <div class="form-group">
                        <select name="categorie">
                            <option value="">Toutes les catégories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat) ?>" <?= $searchCategorie === $cat ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Rechercher</button>
                    <a href="catalogue.php" class="btn btn-secondary">Réinitialiser</a>
                </form>
            </div>

            <!-- Catalogue des livres -->
            <div class="catalogue">
                <h2>📖 Notre catalogue</h2>
                
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert success">✓ Livre ajouté avec succès !</div>
                <?php endif; ?>

                <?php if (empty($livres)): ?>
                    <div class="alert info">Aucun livre trouvé.</div>
                <?php else: ?>
                    <div class="livres-grid">
                        <?php foreach ($livres as $livre): ?>
                            <div class="livre-card">
                                <div class="card-img-wrapper">
                                    <img src="<?= $livre->getImageUrl() ?>" alt="<?= htmlspecialchars($livre->getTitre()) ?>">
                                </div>
                                <div class="card-content">
                                    <span class="badge-cat"><?= htmlspecialchars($livre->getCategorie() ?? 'Non catégorisé') ?></span>
                                    <h3 class="card-title"><?= htmlspecialchars($livre->getTitre()) ?></h3>
                                    <p class="card-author">✍️ <?= htmlspecialchars($livre->getAuteur()) ?></p>
                                    <p class="card-year">📅 <?= $livre->getAnneePublication() ?? 'Année inconnue' ?></p>
                                    <p class="card-price">💰 <?= $livre->getPrixFormate() ?></p>
                                    
                                    <?php if ($livre->isDisponible()): ?>
                                        <p class="stock-disponible">✓ Disponible (<?= $livre->getStock() ?> ex.)</p>
                                        <form action="../../controllers/empruntController.php" method="POST">
                                            <input type="hidden" name="livre_id" value="<?= $livre->getId() ?>">
                                            <button type="submit" name="action" value="emprunter" class="btn btn-success">📖 Emprunter</button>
                                        </form>
                                    <?php else: ?>
                                        <p class="stock-indisponible">✗ Indisponible</p>
                                        <button class="btn btn-disabled" disabled>Indisponible</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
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