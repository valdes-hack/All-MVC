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
        if(isset($_SESSION['user_role']) && $_SESSION['user_role'] <= 2) {
        $produits = $this->produitModel->getProduits(); // Avec jointure categorie
        $this->view('produits/index', ['produits' => $produits]);
    } else {
        // Sinon on montre le catalogue visiteur
        $produits = $this->produitModel->getProduitsActifs();
        $this->view('produits/catalogue', ['produits' => $produits]);
    }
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