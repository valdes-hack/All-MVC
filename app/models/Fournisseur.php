<?php
class Fournisseur extends Model {
    public function getAll() {
        $this->db->query('SELECT * FROM fournisseurs WHERE actif = 1');
        return $this->db->resultSet();
    }

    public function create($data) {
        $this->db->query('INSERT INTO fournisseurs (nom_entreprise, contact_nom, telephone, email, adresse) 
                          VALUES (:nom_entreprise, :contact_nom, :telephone, :email, :adresse)');
        $this->db->bind(':nom_entreprise', $data['nom_entreprise']);
        $this->db->bind(':contact_nom', $data['contact_nom']);
        $this->db->bind(':telephone', $data['telephone']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':adresse', $data['adresse']);
        return $this->db->execute();
    }
}