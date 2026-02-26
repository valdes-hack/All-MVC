<?php
class FournisseurController extends Controller {
    private $fournModel;

    public function __construct() { $this->fournModel = $this->model('Fournisseur'); }

    public function index() {
        $this->view('fournisseurs/index', ['fournisseurs' => $this->fournModel->getAll()]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->fournModel->create($_POST);
            header('location: ' . URLROOT . '/fournisseur/index');
        }
    }
}