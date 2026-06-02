<?php
/**
 * Contrôleur pour la gestion des emprunts
 */
session_start();

require_once "../config/db_connect.php";
require_once "../models/Emprunt.php";
require_once "../models/EmpruntManager.php";
require_once "../models/LivreManager.php";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/auth/login.php");
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$empruntManager = new EmpruntManager($db);
$livreManager = new LivreManager($db);

if ($action === 'emprunter' && isset($_POST['livre_id'])) {
    $livreId = intval($_POST['livre_id']);
    $userId = $_SESSION['user_id'];
    
    // Vérifier si le livre existe et est disponible
    $livre = $livreManager->getLivreById($livreId);
    
    if (!$livre) {
        $_SESSION['error'] = "Livre introuvable";
    } elseif (!$livre->isDisponible()) {
        $_SESSION['error'] = "Ce livre n'est pas disponible";
    } elseif ($empruntManager->hasActiveLoan($userId, $livreId)) {
        $_SESSION['error'] = "Vous avez déjà emprunté ce livre";
    } else {
        // Créer l'emprunt
        if ($empruntManager->createEmprunt($userId, $livreId)) {
            // Diminuer le stock
            $livreManager->decrementStock($livreId);
            $_SESSION['success'] = "Livre emprunté avec succès ! Date de retour prévue : dans 14 jours";
        } else {
            $_SESSION['error'] = "Erreur lors de l'emprunt";
        }
    }
    
    header("Location: ../views/emprunts/panier.php");
    exit;
}

if ($action === 'retourner' && isset($_GET['id'])) {
    $empruntId = intval($_GET['id']);
    
    // Récupérer l'emprunt pour connaître le livre
    $sql = "SELECT livre_id FROM emprunts WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute([':id' => $empruntId]);
    $emprunt = $stmt->fetch();
    
    if ($emprunt && $empruntManager->retournerLivre($empruntId)) {
        // Augmenter le stock
        $livreManager->incrementStock($emprunt['livre_id']);
        $_SESSION['success'] = "Livre retourné avec succès !";
    } else {
        $_SESSION['error'] = "Erreur lors du retour";
    }
    
    header("Location: ../views/emprunts/panier.php");
    exit;
}

// Si aucune action valide
header("Location: ../views/livres/catalogue.php");
exit;
$db = Database::getInstance()->getConnection();
?>