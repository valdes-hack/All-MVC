<?php
class Notification extends Model {
    public function add($id_user, $titre, $message) {
        $this->db->query('INSERT INTO notifications (id_utilisateur, titre, message) VALUES (:id_u, :t, :m)');
        $this->db->bind(':id_u', $id_user);
        $this->db->bind(':t', $titre);
        $this->db->bind(':m', $message);
        return $this->db->execute();
    }

    public function getByUser($id_user) {
        $this->db->query('SELECT * FROM notifications WHERE id_utilisateur = :id_u ORDER BY date_notif DESC');
        $this->db->bind(':id_u', $id_user);
        return $this->db->resultSet();
    }
}