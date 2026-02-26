genere un dossier contenant tout les fichier de cette structure smarttech/
│
├── app/
│   ├── controllers/
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── ProduitController.php
│   │   ├── CategorieController.php
│   │   ├── FournisseurController.php
│   │   ├── StockController.php
│   │   ├── CommandeController.php
│   │   ├── FactureController.php
│   │   ├── EchangeController.php
│   │   ├── UserController.php
│   │   └── NotificationController.php
│   │
│   ├── models/
│   │   ├── Database.php
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Produit.php
│   │   ├── Categorie.php
│   │   ├── Fournisseur.php
│   │   ├── Stock.php
│   │   ├── Commande.php
│   │   ├── DetailCommande.php
│   │   ├── Facture.php
│   │   ├── Echange.php
│   │   └── Notification.php
│   │
│   ├── managers/   ← logique métier (important)
│   │   ├── AuthManager.php
│   │   ├── ProduitManager.php
│   │   ├── CommandeManager.php
│   │   ├── FactureManager.php
│   │   ├── StockManager.php
│   │   └── UserManager.php
│   │
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── header.php
│   │   │   ├── footer.php
│   │   │   └── navbar.php
│   │   │
│   │   ├── home/
│   │   │   └── index.php
│   │   │
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   └── register.php
│   │   │
│   │   ├── produits/
│   │   │   ├── index.php
│   │   │   ├── create.php
│   │   │   ├── edit.php
│   │   │   └── show.php
│   │   │
│   │   ├── commandes/
│   │   │   ├── panier.php
│   │   │   ├── liste.php
│   │   │   └── detail.php
│   │   │
│   │   ├── factures/
│   │   │   └── facture.php
│   │   │
│   │   ├── echanges/
│   │   │   ├── liste.php
│   │   │   └── demande.php
│   │   │
│   │   └── dashboard/
│   │       └── index.php
│   │
│   └── core/
│       ├── Router.php
│       ├── Controller.php
│       ├── Model.php
│       ├── Session.php
│       └── Auth.php
│
├── public/
│   ├── index.php  ← point d’entrée unique
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   ├── images/
│   │   └── uploads/
│
├── config/
│   └── config.php
│
├── .htaccess
└── README.md