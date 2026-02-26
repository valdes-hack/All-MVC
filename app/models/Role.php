<?php
class Role extends Model {
    public function getRoles() {
        $this->db->query('SELECT * FROM roles');
        return $this->db->resultSet();
    }
}