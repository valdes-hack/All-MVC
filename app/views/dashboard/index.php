<?php
/**
 * views/dashboard/index.php
 * Tableau de bord administrateur (Gérante / Propriétaire)
 */
$title       = 'SmartTech – Tableau de Bord';
$currentPage = 'dashboard';

// Récupération des données passées par le controller
$stats = $data['stats'];
$dernieresCommandes = $data['dernieresCommandes'];

require_once APPROOT . '/views/layouts/header.php';
require_once APPROOT . '/views/layouts/navbar.php';
?>

<div style="max-width:1200px;margin:30px auto;padding:0 24px;">

  <h2 style="font-size:22px;font-weight:800;color:#222;margin-bottom:24px;">
    Tableau de Bord <span style="font-weight: 400; color: #888; font-size: 16px;">— Bienvenue, <?= $_SESSION['user_nom'] ?></span>
  </h2>

  <!-- KPI Cards -->
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:32px;">
    <?php
    $kpis = [
      ['icon'=>'📦','label'=>'Produits actifs',   'value'=> $stats['nb_produits'],   'color'=>'#2563eb'],
      ['icon'=>'🛒','label'=>'Commandes totales',  'value'=> $stats['nb_commandes'],  'color'=>'#d97706'],
      ['icon'=>'💰','label'=>'Ventes (FCFA)',       'value'=> number_format($stats['total_ventes'], 0,',',' '), 'color'=>'#059669'],
      ['icon'=>'⚠️','label'=>'Alertes stock',       'value'=> $stats['nb_alertes'],   'color'=>'#E63228'],
    ];
    foreach ($kpis as $k):
    ?>
    <div style="background:#fff;border-radius:14px;padding:22px 20px;box-shadow:0 2px 12px rgba(0,0,0,0.06);">
      <div style="font-size:32px;margin-bottom:10px;"><?= $k['icon'] ?></div>
      <div style="font-size:26px;font-weight:800;color:<?= $k['color'] ?>;"><?= $k['value'] ?></div>
      <div style="font-size:13px;color:#888;margin-top:4px;"><?= $k['label'] ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Modules rapides -->
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:32px;">
    <?php
    $modules = [
      ['href'=> URLROOT.'/produit/create', 'icon'=>'➕','title'=>'Ajouter un produit',    'desc'=>'Créer un nouveau produit'],
      ['href'=> URLROOT.'/produit/index',  'icon'=>'📋','title'=>'Gérer les produits',    'desc'=>'Modifier ou désactiver'],
      ['href'=> URLROOT.'/commande/liste', 'icon'=>'🛒','title'=>'Gérer les commandes',   'desc'=>'Valider ou annuler'],
      ['href'=> URLROOT.'/echange/index',  'icon'=>'🔄','title'=>'Gérer les échanges',    'desc'=>'Traiter les reprises'],
      ['href'=> URLROOT.'/stock/index',    'icon'=>'🏭','title'=>'Stock & Fournisseurs',  'desc'=>'Ravitaillements'],
      ['href'=> '#',                       'icon'=>'📊','title'=>'Statistiques',          'desc'=>'Performances de vente'],
    ];
    foreach ($modules as $m):
    ?>
    <a href="<?= $m['href'] ?>"
       style="background:#fff;border-radius:14px;padding:22px;box-shadow:0 2px 12px rgba(0,0,0,0.06);text-decoration:none;display:block;transition:all .2s;"
       onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 8px 24px rgba(230,50,40,0.15)'"
       onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 12px rgba(0,0,0,0.06)'">
      <div style="font-size:30px;margin-bottom:10px;"><?= $m['icon'] ?></div>
      <div style="font-size:15px;font-weight:700;color:#222;margin-bottom:4px;"><?= $m['title'] ?></div>
      <div style="font-size:13px;color:#888;"><?= $m['desc'] ?></div>
    </a>
    <?php endforeach; ?>
  </div>

  <!-- Dernières commandes -->
  <div style="background:#fff;border-radius:14px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,0.06);">
    <div style="font-size:16px;font-weight:700;color:#222;margin-bottom:16px;">Dernières commandes</div>
    <table style="width:100%;border-collapse:collapse;font-size:14px;">
      <thead>
        <tr style="font-size:12px;text-transform:uppercase;color:#888;border-bottom:1px solid #f0f0f0;">
          <th style="padding:8px 0;text-align:left;">N°</th>
          <th style="padding:8px 12px;text-align:left;">Client</th>
          <th style="padding:8px 12px;text-align:left;">Date</th>
          <th style="padding:8px 12px;text-align:right;">Total</th>
          <th style="padding:8px 0;text-align:right;">Statut</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sc = [
            'en_attente'=>['#fff8e6','#d97706','En attente'],
            'payee'=>['#f0fdf4','#059669','Payée'],
            'livree'=>['#eff6ff','#2563eb','Livrée'],
            'annulee'=>['#fff5f5','#E63228','Annulée']
        ];
        foreach ($dernieresCommandes as $c):
          $s = $sc[$c->statut] ?? $sc['en_attente'];
        ?>
        <tr style="border-top:1px solid #f5f5f5;">
          <td style="padding:10px 0;font-weight:700;">#<?= str_pad($c->id, 6, '0', STR_PAD_LEFT) ?></td>
          <td style="padding:10px 12px;"><?= $c->nom_client ?></td>
          <td style="padding:10px 12px;color:#888;"><?= date('d/m/Y', strtotime($c->date_commande)) ?></td>
          <td style="padding:10px 12px;text-align:right;font-weight:700;color:#E63228;"><?= number_format($c->total_ttc,0,',',' ') ?> FCFA</td>
          <td style="padding:10px 0;text-align:right;">
            <span style="background:<?= $s[0] ?>;color:<?= $s[1] ?>;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;"><?= $s[2] ?></span>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once APPROOT . '/views/layouts/footer.php'; ?>