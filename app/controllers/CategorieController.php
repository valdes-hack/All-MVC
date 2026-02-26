<?php
class CategorieController extends Controller {
    private $catModel;

    public function __construct() { $this->catModel = $this->model('Categorie'); }

    public function index() {
        $this->view('produits/categories', ['categories' => $this->catModel->getAll()]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->catModel->create($_POST['libelle']);
            header('location: ' . URLROOT . '/categorie/index');
        }
    }
}