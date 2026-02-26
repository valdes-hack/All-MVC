<?php
class CommandeController extends Controller {
    private $cmdManager;

    public function __construct() { $this->cmdManager = new CommandeManager(); }

    public function list() {
        $cmdModel = $this->model('Commande');
        $commandes = $cmdModel->getCommandesByClient($_SESSION['user_id']);
        $this->view('commandes/liste', ['commandes' => $commandes]);
    }

    public function detail($id) {
        $detailModel = $this->model('DetailCommande');
        $this->view('commandes/detail', ['details' => $detailModel->getDetailsByCommande($id)]);
    }

    public function panier() { $this->view('commandes/panier'); }
}