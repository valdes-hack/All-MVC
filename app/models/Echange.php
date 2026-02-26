<?php
class Echange extends Model {
    public function soumettreDemande($data) {
        $this->db->query('INSERT INTO echanges (id_client, modele_propose, etat_appareil, prix_estime_client) 
                          VALUES (:id_client, :modele, :etat, :prix)');
        $this->db->bind(':id_client', $data['id_client']);
        $this->db->bind(':modele', $data['modele']);
        $this->db->bind(':etat', $data['etat']);
        $this->db->bind(':prix', $data['prix']);
        return $this->db->execute();
    }

    public function getAll() {
        $this->db->query('SELECT e.*, u.nom FROM echanges e JOIN utilisateurs u ON e.id_client = u.id');
        return $this->db->resultSet();
    }
}