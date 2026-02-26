<?php
class Stock extends Model {
    // Ajouter un ravitaillement (le trigger SQL s'occupera du stock_actuel et du mouvement)
    public function ajouterRavitaillement($data) {
        $this->db->query('INSERT INTO ravitaillements (id_produit, id_fournisseur, quantite, prix_achat_unitaire) 
                          VALUES (:id_produit, :id_fournisseur, :quantite, :prix_achat_unitaire)');
        $this->db->bind(':id_produit', $data['id_produit']);
        $this->db->bind(':id_fournisseur', $data['id_fournisseur']);
        $this->db->bind(':quantite', $data['quantite']);
        $this->db->bind(':prix_achat_unitaire', $data['prix_achat_unitaire']);
        return $this->db->execute();
    }

    public function getHistoriqueMouvements() {
        $this->db->query('SELECT m.*, p.nom as produit_nom FROM mouvements_stock m 
                          JOIN produits p ON m.id_produit = p.id 
                          ORDER BY m.date_mouvement DESC');
        return $this->db->resultSet();
    }
}