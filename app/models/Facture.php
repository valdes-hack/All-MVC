<?php
class Facture extends Model {
    public function getDonneesFacture($id_commande) {
        $this->db->query('SELECT c.*, u.nom, u.email, u.id as client_id 
                          FROM commandes c 
                          JOIN utilisateurs u ON c.id_client = u.id 
                          WHERE c.id = :id');
        $this->db->bind(':id', $id_commande);
        $commande = $this->db->single();

        if($commande) {
            $this->db->query('SELECT d.*, p.nom as produit_nom 
                              FROM details_commandes d 
                              JOIN produits p ON d.id_produit = p.id 
                              WHERE d.id_commande = :id');
            $this->db->bind(':id', $id_commande);
            $commande->items = $this->db->resultSet();
        }

        return $commande;
    }
}