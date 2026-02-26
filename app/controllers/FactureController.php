<?php
class FactureController extends Controller {
    public function show($id_commande) {
        $factureManager = new FactureManager();
        $donnees = $factureManager->genererDonneesFacture($id_commande);
        $this->view('factures/facture', ['facture' => $donnees]);
    }
}