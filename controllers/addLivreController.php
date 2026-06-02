<?php
/**
 * Contrôleur pour l'ajout d'un livre
 */
session_start();

require_once "../config/db_connect.php";
require_once "../models/Livre.php";
require_once "../models/LivreManager.php";
require_once "../models/FileUploader.php";

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Validation des champs
    $code = trim($_POST['code'] ?? '');
    $titre = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $prix = floatval($_POST['prix'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $categorie = trim($_POST['categorie'] ?? '');
    $edition = trim($_POST['edition'] ?? '');
    $annee = !empty($_POST['annee']) ? intval($_POST['annee']) : null;
    $description = trim($_POST['description'] ?? '');
    
    $errors = [];
    
    if (empty($code)) $errors[] = "Le code du livre est obligatoire";
    if (empty($titre)) $errors[] = "Le titre est obligatoire";
    if (empty($auteur)) $errors[] = "L'auteur est obligatoire";
    if ($prix <= 0) $errors[] = "Le prix doit être positif";
    if ($stock < 0) $errors[] = "Le stock ne peut pas être négatif";
    
    // Gestion de l'upload d'image
    $imageName = 'default.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploader = new FileUploader('../public/uploads/livres/');
        $result = $uploader->upload($_FILES['image']);
        
        if ($result !== false) {
            $imageName = $result;
        } else {
            $errors = array_merge($errors, $uploader->getErrors());
        }
    }
    
    if (empty($errors)) {
        $livre = new Livre($code, $titre, $auteur, $prix, $stock, $categorie, $edition, $annee, $description, $imageName);
        $manager = new LivreManager($db);
        
        // Vérifier si le code existe déjà
        $existing = $manager->getLivreByCode($code);
        if ($existing) {
            $error = "Un livre avec ce code existe déjà!";
        } else {
            if ($manager->insert($livre)) {
                $message = "Livre ajouté avec succès !";
                // Redirection après succès
                header("Location: ../views/livres/catalogue.php?success=1");
                exit;
            } else {
                $error = "Erreur lors de l'ajout du livre";
            }
        }
    } else {
        $error = implode("<br>", $errors);
    }
}

// Stocker les messages pour la vue
$GLOBALS['message'] = $message;
$GLOBALS['error'] = $error;
$db = Database::getInstance()->getConnection();
?>
