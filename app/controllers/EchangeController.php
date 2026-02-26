<?php
class EchangeController extends Controller {
    private $echangeModel;

    public function __construct() { $this->echangeModel = $this->model('Echange'); }

    public function index() {
        $this->view('echanges/liste', ['echanges' => $this->echangeModel->getAll()]);
    }

    public function demande() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST['id_client'] = $_SESSION['user_id'];
            $this->echangeModel->soumettreDemande($_POST);
            header('location: ' . URLROOT . '/echange/index');
        } else {
            $this->view('echanges/demande');
        }
    }
}