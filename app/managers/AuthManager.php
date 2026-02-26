<?php
class AuthManager {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    // Tentative de connexion
    public function login($email, $password) {
        $user = $this->userModel->findUserByEmail($email);

        if ($user && $user->actif) {
            if (password_verify($password, $user->password)) {
                $this->createUserSession($user);
                return true;
            }
        }
        return false;
    }

    // Inscription sécurisée
    public function register($data) {
        // Hashage du mot de passe
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        // Rôle par défaut : Client (ID 3 selon votre SQL)
        $data['id_role'] = 3; 
        
        return $this->userModel->register($data);
    }

    private function createUserSession($user) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_nom'] = $user->nom;
        $_SESSION['user_email'] = $user->email;
        $_SESSION['user_role'] = $user->id_role; // 1: Proprio, 2: Gérante, 3: Client
    }

    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public static function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_nom']);
        session_destroy();
    }
}