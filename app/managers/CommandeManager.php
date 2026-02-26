<?php
class CommandeManager {
    private $commandeModel;
    private $detailModel;
    private $notifModel;

    public function __construct() {
        $this->commandeModel = new Commande();
        $this->detailModel = new DetailCommande();
        $this->notifModel = new Notification();
    }

    public function passerCommande($id_client, $panier) {
        if (empty($panier)) return false;

        // 1. Créer la commande (via procédure stockée)
        $id_commande = $this->commandeModel->creerCommande($id_client);

        if ($id_commande) {
            // 2. Ajouter chaque produit du panier
            foreach ($panier as $item) {
                $detailData = [
                    'id_commande' => $id_commande,
                    'id_produit'  => $item['id'],
                    'quantite'    => $item['qty'],
                    'prix_unitaire' => $item['prix']
                ];
                $this->detailModel->ajouterLigne($detailData);
            }

            // 3. Notifier l'utilisateur
            $this->notifModel->add($id_client, "Commande confirmée", "Votre commande #$id_commande a été enregistrée.");
            
            return $id_commande;
        }
        return false;
    }
}