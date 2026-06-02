<?php
/**
 * EmpruntManager - Gère les opérations sur les emprunts
 */
class EmpruntManager {
    private PDO $db;
    
    public function __construct(PDO $db) {
        $this->db = $db;
    }
    
    /**
     * Crée un nouvel emprunt
     */
    public function createEmprunt(int $utilisateurId, int $livreId): bool {
        $sql = "INSERT INTO emprunts (utilisateur_id, livre_id, date_emprunt, date_retour_prevue, statut) 
                VALUES (:user_id, :livre_id, NOW(), DATE_ADD(NOW(), INTERVAL 14 DAY), 'en_cours')";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id' => $utilisateurId,
            ':livre_id' => $livreId
        ]);
    }
    
    /**
     * Retourne un livre (met à jour l'emprunt)
     */
    public function retournerLivre(int $empruntId): bool {
        $sql = "UPDATE emprunts SET date_retour_reelle = NOW(), statut = 'rendu' 
                WHERE id = :id AND statut = 'en_cours'";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $empruntId]);
    }
    
    /**
     * Récupère tous les emprunts d'un utilisateur
     */
    public function getEmpruntsByUser(int $utilisateurId): array {
        $sql = "SELECT e.*, l.titre as livre_titre, l.auteur as livre_auteur 
                FROM emprunts e 
                JOIN livres l ON e.livre_id = l.id 
                WHERE e.utilisateur_id = :user_id 
                ORDER BY e.date_emprunt DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $utilisateurId]);
        return $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Emprunt');
    }
    
    /**
     * Récupère tous les emprunts actifs
     */
    public function getEmpruntsActifs(): array {
        $sql = "SELECT e.*, l.titre as livre_titre, l.auteur as livre_auteur, 
                       u.nom as utilisateur_nom
                FROM emprunts e 
                JOIN livres l ON e.livre_id = l.id 
                JOIN utilisateurs u ON e.utilisateur_id = u.id 
                WHERE e.statut = 'en_cours' 
                ORDER BY e.date_retour_prevue ASC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Emprunt');
    }
    
    /**
     * Vérifie et met à jour les emprunts en retard
     */
    public function updateRetards(): int {
        $sql = "UPDATE emprunts SET statut = 'en_retard' 
                WHERE statut = 'en_cours' AND date_retour_prevue < NOW()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->rowCount();
    }
    
    /**
     * Vérifie si un utilisateur a déjà emprunté un livre non retourné
     */
    public function hasActiveLoan(int $utilisateurId, int $livreId): bool {
        $sql = "SELECT COUNT(*) as total FROM emprunts 
                WHERE utilisateur_id = :user_id AND livre_id = :livre_id 
                AND statut IN ('en_cours', 'en_retard')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $utilisateurId, ':livre_id' => $livreId]);
        return $stmt->fetch()['total'] > 0;
    }
    
    /**
     * Compte les emprunts actifs d'un utilisateur
     */
    public function countActiveLoans(int $utilisateurId): int {
        $sql = "SELECT COUNT(*) as total FROM emprunts 
                WHERE utilisateur_id = :user_id AND statut IN ('en_cours', 'en_retard')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $utilisateurId]);
        return $stmt->fetch()['total'];
    }
}
?>