<?php
class UserController extends Controller {
    private $userModel;

    public function __construct() { $this->userModel = $this->model('User'); }

    public function profil() {
        $user = $this->userModel->findUserByEmail($_SESSION['user_email']);
        $this->view('users/profil', ['user' => $user]);
    }

    public function liste() {
        // Seul le propriétaire voit ça
        if($_SESSION['user_role'] != 1) header('location: '.URLROOT);
        $this->view('users/liste', ['users' => $this->userModel->getAll()]);
    }
}