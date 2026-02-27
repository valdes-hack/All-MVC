<?php
class DashboardController extends Controller {
    public function __construct() {
        // Sécurité : Seuls Gérante (2) et Proprio (1) peuvent entrer
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] > 2) {
            header('location: ' . URLROOT . '/auth/login');
            exit();
        }
    }

    public function index() {
        $db = new Database();

        // 1. Stats pour les KPIs
        // Nombre de produits
        $db->query("SELECT COUNT(*) as total FROM produits WHERE actif = 1");
        $nb_produits = $db->single()->total;

        // Nombre de commandes
        $db->query("SELECT COUNT(*) as total FROM commandes");
        $nb_commandes = $db->single()->total;

        // Chiffre d'affaires total
        $db->query("SELECT SUM(total_ttc) as total FROM commandes WHERE statut != 'annulee'");
        $total_ventes = $db->single()->total ?? 0;

        // Alertes stock
        $db->query("SELECT COUNT(*) as total FROM produits WHERE stock_actuel <= seuil_alerte");
        $nb_alertes = $db->single()->total;

        // 2. Dernières commandes (avec le nom du client)
        $db->query("SELECT c.*, u.nom as nom_client 
                    FROM commandes c 
                    JOIN utilisateurs u ON c.id_client = u.id 
                    ORDER BY c.date_commande DESC LIMIT 5");
        $dernieresCommandes = $db->resultSet();

        $data = [
            'stats' => [
                'nb_produits' => $nb_produits,
                'nb_commandes' => $nb_commandes,
                'total_ventes' => $total_ventes,
                'nb_alertes'   => $nb_alertes
            ],
            'dernieresCommandes' => $dernieresCommandes
        ];

        $this->view('dashboard/index', $data);
    }
}