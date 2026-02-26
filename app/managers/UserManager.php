<?php
class UserManager {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function suspendreUtilisateur($id) {
        // On ne supprime pas, on désactive (actif = 0)
        return $this->userModel->updateStatus($id, 0);
    }

    public function changerRole($id, $id_role) {
        // Seul le propriétaire peut faire ça (Logique à vérifier dans le Controller)
        return $this->userModel->updateRole($id, $id_role);
    }
}