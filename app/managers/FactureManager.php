<?php
class FactureManager {
    private $factureModel;

    public function __construct() {
        $this->factureModel = new Facture();
    }

    public function genererDonneesFacture($id_commande) {
        $donnees = $this->factureModel->getDonneesFacture($id_commande);
        
        if (!$donnees) return null;

        // Calculs supplémentaires si nécessaire (ex: TVA)
        $donnees->tva = $donnees->total_ttc * 0.18; // Exemple 18%
        $donnees->total_ht = $donnees->total_ttc - $donnees->tva;

        return $donnees;
    }
}