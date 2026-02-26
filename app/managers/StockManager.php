<?php
class StockManager {
    private $produitModel;
    private $stockModel;

    public function __construct() {
        $this->produitModel = new Produit();
        $this->stockModel = new Stock();
    }

    // Vérifier les produits en rupture ou stock bas
    public function getAlertesStock() {
        $produits = $this->produitModel->getProduits();
        $alertes = [];

        foreach ($produits as $p) {
            if ($p->stock_actuel <= $p->seuil_alerte) {
                $alertes[] = $p;
            }
        }
        return $alertes;
    }

    public function traiterRavitaillement($data) {
        // Logique métier : on pourrait vérifier ici si le fournisseur est actif
        return $this->stockModel->ajouterRavitaillement($data);
    }
}