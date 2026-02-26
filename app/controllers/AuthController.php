<?php
class AuthController extends Controller {
    private $authManager;

    public function __construct() {
        $this->authManager = new AuthManager();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->authManager->login($_POST['email'], $_POST['password'])) {
                header('location: ' . URLROOT . '/dashboard');
            } else {
                $this->view('auth/login', ['error' => 'Email ou mot de passe incorrect']);
            }
        } else {
            $this->view('auth/login');
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->authManager->register($_POST)) {
                header('location: ' . URLROOT . '/auth/login');
            }
        } else {
            $this->view('auth/register');
        }
    }

    public function logout() {
        AuthManager::logout();
        header('location: ' . URLROOT . '/auth/login');
    }
}