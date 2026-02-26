<?php
class Categorie extends Model {
    public function getAll() {
        $this->db->query('SELECT * FROM categories ORDER BY libelle ASC');
        return $this->db->resultSet();
    }

    public function create($libelle) {
        $this->db->query('INSERT INTO categories (libelle) VALUES (:libelle)');
        $this->db->bind(':libelle', $libelle);
        return $this->db->execute();
    }
}