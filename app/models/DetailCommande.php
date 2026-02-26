<?php
class DetailCommande extends Model {
    public function ajouterLigne($data) {
        // Le trigger SQL 'after_commande_detail_insert' mettra à jour le stock et le total automatiquement
        $this->db->query('INSERT INTO details_commandes (id_commande, id_produit, quantite, prix_unitaire) 
                          VALUES (:id_cmd, :id_prod, :qty, :prix)');
        $this->db->bind(':id_cmd', $data['id_commande']);
        $this->db->bind(':id_prod', $data['id_produit']);
        $this->db->bind(':qty', $data['quantite']);
        $this->db->bind(':prix', $data['prix_unitaire']);
        return $this->db->execute();
    }

    public function getDetailsByCommande($id_commande) {
        $this->db->query('SELECT d.*, p.nom FROM details_commandes d 
                          JOIN produits p ON d.id_produit = p.id 
                          WHERE d.id_commande = :id_cmd');
        $this->db->bind(':id_cmd', $id_commande);
        return $this->db->resultSet();
    }
}