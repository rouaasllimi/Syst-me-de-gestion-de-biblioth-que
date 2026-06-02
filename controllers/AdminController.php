<?php
session_start();
require_once '../config/Database.php';
require_once '../models/Livre.php';
require_once '../models/LivreManager.php';
require_once '../models/FileUploader.php';

// Protect access – only admins allowed
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../views/auth/login.php");
    exit;
}

$db = Database::getInstance()->getConnection();
$manager = new LivreManager($db);

$action = $_GET['action'] ?? $_POST['action'] ?? 'list';

switch ($action) {
    case 'list':
        // Show all books
        $livres = $manager->getAllLivres();
        // Store in a variable for the view
        $GLOBALS['livres'] = $livres;
        include '../views/admin/livres_list.php';
        break;

    case 'edit':
        // Display edit form for a given code
        $code = $_GET['code'] ?? '';
        $livre = $manager->getLivreByCode($code);
        if (!$livre) {
            $_SESSION['error'] = "Livre introuvable.";
            header("Location: AdminController.php?action=list");
            exit;
        }
        $GLOBALS['livre'] = $livre;
        include '../views/admin/edit_livre.php';
        break;

    case 'update':
        // Process the update form
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: AdminController.php?action=list");
            exit;
        }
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
        if (empty($code)) $errors[] = "Le code est obligatoire";
        if (empty($titre)) $errors[] = "Le titre est obligatoire";
        if (empty($auteur)) $errors[] = "L'auteur est obligatoire";
        if ($prix <= 0) $errors[] = "Le prix doit être positif";
        if ($stock < 0) $errors[] = "Le stock ne peut pas être négatif";

        // Image handling
        $imageName = $_POST['image_actuelle'] ?? 'default.jpg';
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
            // Create a Livre object with updated data
            $livre = new Livre($code, $titre, $auteur, $prix, $stock, $categorie, $edition, $annee, $description, $imageName);
            if ($manager->update($livre)) {
                $_SESSION['success'] = "Livre modifié avec succès.";
            } else {
                $_SESSION['error'] = "Erreur lors de la modification.";
            }
        } else {
            $_SESSION['error'] = implode("<br>", $errors);
        }
        header("Location: AdminController.php?action=list");
        exit;

    case 'delete':
        $code = $_GET['code'] ?? '';
        if ($code) {
            // Possibly remove image file (optional)
            $livre = $manager->getLivreByCode($code);
            if ($livre) {
                $manager->delete($code);
                $_SESSION['success'] = "Livre supprimé.";
            } else {
                $_SESSION['error'] = "Livre introuvable.";
            }
        }
        header("Location: AdminController.php?action=list");
        exit;

    default:
        header("Location: AdminController.php?action=list");
        exit;
}