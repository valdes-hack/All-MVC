<?php
class StockController extends Controller {
    private $stockManager;

    public function __construct() { $this->stockManager = new StockManager(); }

    public function index() {
        $stockModel = $this->model('Stock');
        $this->view('dashboard/stock', [
            'mouvements' => $stockModel->getHistoriqueMouvements(),
            'alertes' => $this->stockManager->getAlertesStock()
        ]);
    }

    public function ravitaillement() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->stockManager->traiterRavitaillement($_POST);
            header('location: ' . URLROOT . '/stock/index');
        }
    }
}