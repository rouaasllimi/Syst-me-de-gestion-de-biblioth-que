<?php
/**
 * LivreManager - Gère les opérations CRUD sur les livres
 */
class LivreManager {
    private PDO $db;
    
    public function __construct(PDO $db) {
        $this->db = $db;
    }
    
    /**
     * Récupère tous les livres
     */
    public function getAllLivres(): array {
        $query = "SELECT * FROM livres ORDER BY titre";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Livre');
    }
    
    /**
     * Récupère les livres disponibles (stock > 0)
     */
    public function getLivresDisponibles(): array {
        $query = "SELECT * FROM livres WHERE stock > 0 ORDER BY titre";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Livre');
    }
    
    /**
     * Recherche multicritères
     */
    public function search(string $titre = '', string $categorie = '', string $auteur = ''): array {
        $sql = "SELECT * FROM livres WHERE 1=1";
        $params = [];
        
        if (!empty($titre)) {
            $sql .= " AND titre LIKE :titre";
            $params[':titre'] = "%$titre%";
        }
        if (!empty($categorie)) {
            $sql .= " AND categorie = :categorie";
            $params[':categorie'] = $categorie;
        }
        if (!empty($auteur)) {
            $sql .= " AND auteur LIKE :auteur";
            $params[':auteur'] = "%$auteur%";
        }
        
        $sql .= " ORDER BY titre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Livre');
    }
    
    /**
     * Récupère un livre par son code
     */
    public function getLivreByCode(string $code): ?Livre {
        $stmt = $this->db->prepare("SELECT * FROM livres WHERE code = :code");
        $stmt->bindValue(':code', $code);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Livre');
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Récupère un livre par son ID
     */
    public function getLivreById(int $id): ?Livre {
        $stmt = $this->db->prepare("SELECT * FROM livres WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Livre');
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Récupère toutes les catégories distinctes
     */
    public function findAllCategories(): array {
        $stmt = $this->db->query("SELECT DISTINCT categorie FROM livres WHERE categorie IS NOT NULL ORDER BY categorie");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    /**
     * Insère un nouveau livre
     */
    public function insert(Livre $livre): bool {
        $sql = "INSERT INTO livres (code, titre, auteur, edition, annee_publication, categorie, description, prix, stock, image) 
                VALUES (:code, :titre, :auteur, :edition, :annee, :categorie, :description, :prix, :stock, :image)";
        
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':code' => $livre->getCode(),
            ':titre' => $livre->getTitre(),
            ':auteur' => $livre->getAuteur(),
            ':edition' => $livre->getEdition(),
            ':annee' => $livre->getAnneePublication(),
            ':categorie' => $livre->getCategorie(),
            ':description' => $livre->getDescription(),
            ':prix' => $livre->getPrix(),
            ':stock' => $livre->getStock(),
            ':image' => $livre->getImage()
        ]);
    }
    
    /**
     * Met à jour un livre
     */
    public function update(Livre $livre): bool {
        $sql = "UPDATE livres SET titre = :titre, auteur = :auteur, edition = :edition, 
                annee_publication = :annee, categorie = :categorie, description = :description, 
                prix = :prix, stock = :stock, image = :image 
                WHERE code = :code";
        
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':titre' => $livre->getTitre(),
            ':auteur' => $livre->getAuteur(),
            ':edition' => $livre->getEdition(),
            ':annee' => $livre->getAnneePublication(),
            ':categorie' => $livre->getCategorie(),
            ':description' => $livre->getDescription(),
            ':prix' => $livre->getPrix(),
            ':stock' => $livre->getStock(),
            ':image' => $livre->getImage(),
            ':code' => $livre->getCode()
        ]);
    }
    
    /**
     * Supprime un livre
     */
    public function delete(string $code): bool {
        $stmt = $this->db->prepare("DELETE FROM livres WHERE code = :code");
        return $stmt->execute([':code' => $code]);
    }
    
    /**
     * Met à jour le stock après un emprunt
     */
    public function decrementStock(int $livreId): bool {
        $sql = "UPDATE livres SET stock = stock - 1 WHERE id = :id AND stock > 0";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $livreId]);
    }
    
    /**
     * Met à jour le stock après un retour
     */
    public function incrementStock(int $livreId): bool {
        $sql = "UPDATE livres SET stock = stock + 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $livreId]);
    }
}
?>