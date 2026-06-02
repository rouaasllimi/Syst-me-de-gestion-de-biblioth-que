<?php
// This header is used by all front-end pages.
// It expects that the session is already started.
?>
<header class="library-header">
    <div class="logo">
        <h1>📚 Bibliothèque</h1>
    </div>
    <nav class="library-nav">
        <a href="../livres/catalogue.php">Accueil</a>
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="../admin/AdminController.php?action=list">Gérer les livres</a>
        <?php endif; ?>
        <a href="../emprunts/panier.php">📖 Mes emprunts</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <span class="user-info">👤 <?= htmlspecialchars($_SESSION['user_nom']) ?></span>
            <a href="../../controllers/logoutController.php">Déconnexion</a>
        <?php else: ?>
            <a href="../auth/login.php">Connexion</a>
        <?php endif; ?>
    </nav>
</header>