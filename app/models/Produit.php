<?php
class Produit extends Model {
    
    // Récupérer tous les produits actifs
    public function getProduits() {
        $this->db->query('SELECT p.*, c.libelle as categorie_nom 
                          FROM produits p 
                          LEFT JOIN categories c ON p.id_categorie = c.id 
                          WHERE p.actif = 1 
                          ORDER BY p.date_ajout DESC');
        return $this->db->resultSet();
    }

    // Récupérer un produit par son ID
    public function getProduitById($id) {
        $this->db->query('SELECT * FROM produits WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
}