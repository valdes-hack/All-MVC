<?php
class User extends Model {
    
    // Trouver un utilisateur par son email
    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM utilisateurs WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        // Vérifier si l'email existe
        if ($this->db->rowCount() > 0) {
            return $row;
        } else {
            return false;
        }
    }

    // Inscription (exemple)
    public function register($data) {
        $this->db->query('INSERT INTO utilisateurs (nom, email, password, id_role) VALUES(:nom, :email, :password, :id_role)');
        $this->db->bind(':nom', $data['nom']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':id_role', $data['id_role']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
}