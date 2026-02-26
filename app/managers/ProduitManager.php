<?php
class ProduitManager {
    private $produitModel;

    public function __construct() {
        $this->produitModel = new Produit();
    }

    public function saveProduit($data, $file) {
        // Logique de gestion d'image
        if (!empty($file['name'])) {
            $imageName = time() . '_' . $file['name'];
            $target = APPROOT . '/../public/assets/uploads/' . $imageName;
            
            if (move_uploaded_file($file['tmp_name'], $target)) {
                $data['photo'] = $imageName;
            }
        } else {
            $data['photo'] = 'default_product.png';
        }

        // Validation simple
        if (empty($data['nom']) || $data['prix_vente'] <= 0) {
            return false;
        }

        return $this->produitModel->create($data);
    }
}