<?php
class ProduitController extends Controller {
    private $produitModel;
    private $produitManager;

    public function __construct() {
        $this->produitModel = $this->model('Produit');
        $this->produitManager = new ProduitManager();
    }

    public function index() {
        $this->view('produits/index', ['produits' => $this->produitModel->getProduits()]);
    }

    public function show($id) {
        $this->view('produits/show', ['produit' => $this->produitModel->getProduitById($id)]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->produitManager->saveProduit($_POST, $_FILES['photo'])) {
                header('location: ' . URLROOT . '/produit/index');
            }
        } else {
            $catModel = $this->model('Categorie');
            $this->view('produits/create', ['categories' => $catModel->getAll()]);
        }
    }
}