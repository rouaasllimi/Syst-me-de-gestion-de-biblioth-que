<?php
/**
 * Contrôleur pour l'affichage du catalogue
 */
session_start();

require_once "../config/db_connect.php";
require_once "../models/Livre.php";
require_once "../models/LivreManager.php";

$manager = new LivreManager($db);

// Gestion de la recherche
$searchTitre = $_GET['search'] ?? '';
$searchCategorie = $_GET['categorie'] ?? '';
$searchAuteur = $_GET['auteur'] ?? '';

if (!empty($searchTitre) || !empty($searchCategorie) || !empty($searchAuteur)) {
    $livres = $manager->search($searchTitre, $searchCategorie, $searchAuteur);
} else {
    $livres = $manager->getAllLivres();
}

$categories = $manager->findAllCategories();

// Stocker les résultats dans une variable accessible par la vue
$GLOBALS['livres'] = $livres;
$GLOBALS['categories'] = $categories;
$db = Database::getInstance()->getConnection();
?>