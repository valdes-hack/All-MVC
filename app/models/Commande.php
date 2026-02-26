<?php
class Commande extends Model {
    // Créer une commande vide via la procédure stockée
    public function creerCommande($id_client) {
        $this->db->query('CALL sp_creer_commande(:client_id, @p_commande_id)');
        $this->db->bind(':client_id', $id_client);
        $this->db->execute();
        
        // Récupérer l'ID généré
        $this->db->query('SELECT @p_commande_id as id');
        return $this->db->single()->id;
    }

    public function getCommandesByClient($id_client) {
        $this->db->query('SELECT * FROM commandes WHERE id_client = :id_client ORDER BY date_commande DESC');
        $this->db->bind(':id_client', $id_client);
        return $this->db->resultSet();
    }

    public function updateStatut($id, $statut) {
        $this->db->query('UPDATE commandes SET statut = :statut WHERE id = :id');
        $this->db->bind(':statut', $statut);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}