<?php
class HomeController extends Controller {
    private $produitModel;

    public function __construct() {
        $this->produitModel = $this->model('Produit');
    }

    public function index() {
        $data = [
            'title' => 'Accueil - SmartTech',
            'produits' => $this->produitModel->getProduits()
        ];
        $this->view('home/index', $data);
    }
}
// class HomeController extends Controller {

//     private $models = [];

//     public function __construct() {
//         // Chargement propre
//         $this->models['user'] = $this->model('User');
//         $this->models['cat'] = $this->model('Categorie');
//         $this->models['fourn'] = $this->model('Fournisseur');
//         $this->models['prod'] = $this->model('Produit');
//         $this->models['stock'] = $this->model('Stock');
//         $this->models['cmd'] = $this->model('Commande');
//         $this->models['detail'] = $this->model('DetailCommande');
//     }

//     public function index() {
//         echo "<h1>SmartShop prêt</h1>";
//         echo "<a href='".URLROOT."/home/testfull'>Lancer le test</a>";
//     }

//     public function testfull() {
//         try {
//             $db = new Database(); // Connexion directe pour le test

//             // 1. Catégorie (On vérifie si elle existe pour éviter l'erreur UNIQUE)
//             $libelle = "Smartphones_" . time(); // Nom unique à chaque test
//             $this->models['cat']->create($libelle);
//             $db->query("SELECT id FROM categories WHERE libelle = :l");
//             $db->bind(':l', $libelle);
//             $catId = $db->single()->id;
//             echo "✅ Catégorie créée ID: $catId <br>";

//             // 2. Utilisateur
//             $email = "test" . time() . "@test.com";
//             $this->models['user']->register([
//                 'nom' => 'Test User',
//                 'email' => $email,
//                 'password' => password_hash('123', PASSWORD_DEFAULT),
//                 'id_role' => 3
//             ]);
//             $userId = $this->models['user']->findUserByEmail($email)->id;
//             echo "✅ Utilisateur créé ID: $userId <br>";

//             // 3. Produit
//             $db->query("INSERT INTO produits (nom, prix_vente, id_categorie, stock_actuel) VALUES ('iPhone Test', 1000, :cat, 0)");
//             $db->bind(':cat', $catId);
//             $db->execute();
//             $db->query("SELECT LAST_INSERT_ID() as id");
//             $prodId = $db->single()->id;
//             echo "✅ Produit créé ID: $prodId <br>";

//             // 4. Ravitaillement (Déclenche le Trigger Entrée Stock)
//             $this->models['stock']->ajouterRavitaillement([
//                 'id_produit' => $prodId,
//                 'id_fournisseur' => null,
//                 'quantite' => 50,
//                 'prix_achat_unitaire' => 700
//             ]);
//             echo "✅ Ravitaillement fait (Stock doit être 50) <br>";

//             // 5. Commande (Déclenche la Procédure Stockée)
//             $cmdId = $this->models['cmd']->creerCommande($userId);
//             echo "✅ Commande créée ID: $cmdId <br>";

//             // 6. Détail Commande (Déclenche le Trigger Sortie Stock)
//             $this->models['detail']->ajouterLigne([
//                 'id_commande' => $cmdId,
//                 'id_produit' => $prodId,
//                 'quantite' => 5,
//                 'prix_unitaire' => 1000
//             ]);
//             echo "✅ Vente de 5 réalisée (Stock doit être 45) <br>";

//             // Vérification finale du stock
//             $db->query("SELECT stock_actuel FROM produits WHERE id = :id");
//             $db->bind(':id', $prodId);
//             $finalStock = $db->single()->stock_actuel;

//             echo "<h3>Résultat final du stock : $finalStock</h3>";
//             if($finalStock == 45) {
//                 echo "<h2 style='color:green'>SUCCESS : Tout fonctionne !</h2>";
//             } else {
//                 echo "<h2 style='color:orange'>WARNING : Les triggers n'ont pas répondu (Stock: $finalStock au lieu de 45)</h2>";
//             }

//         } catch (Exception $e) {
//             echo "❌ Erreur : " . $e->getMessage();
//         }
//     }
// }