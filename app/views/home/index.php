<?php
/**
 * views/home/index.php
 * Page d'accueil visiteur (style KmerPhone)
 */
$title       = 'SmartTech – Accueil';
$currentPage = 'home';
$cartCount   = isset($_SESSION['panier']) ? count($_SESSION['panier']) : 0;

require_once APPROOT . '/views/layouts/header.php';
require_once APPROOT . '/views/layouts/navbar.php';
?>

<!-- ══════════════════════════════════════════
     HERO SLIDER
══════════════════════════════════════════ -->
<div class="k-hero">

  <!-- Slide 1 -->
  <div class="k-slide active">
    <div class="k-slide-bg"
         style="background-image:url('https://images.unsplash.com/photo-1556656793-08538906a9f8?w=1400&h=600&fit=crop')">
    </div>
    <div class="k-slide-overlay"></div>
    <div class="k-slide-content">
      <span class="k-slide-tag">Offre Spéciale</span>
      <div class="k-slide-title">Promotions<br>Smartphones</div>
      <div class="k-slide-subtitle">Meilleur prix smartphone au Cameroun – Livraison rapide</div>
      <div class="k-slide-btns">
        <button class="k-btn-primary" onclick="window.location='<?php echo URLROOT; ?>/produit'">Voir les offres</button>
        <button class="k-btn-secondary" onclick="window.location='#'">En savoir plus</button>
      </div>
    </div>
  </div>

  <!-- Slide 2 -->
  <div class="k-slide">
    <div class="k-slide-bg"
         style="background-image:url('https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=1400&h=600&fit=crop')">
    </div>
    <div class="k-slide-overlay"></div>
    <div class="k-slide-content">
      <span class="k-slide-tag">Nouveautés</span>
      <div class="k-slide-title">Accessoires<br>Tendance</div>
      <div class="k-slide-subtitle">Sélection d'accessoires premium pour tous vos appareils</div>
      <div class="k-slide-btns">
        <button class="k-btn-primary" onclick="window.location='<?php echo URLROOT; ?>/produit'">Découvrir</button>
        <button class="k-btn-secondary">En savoir plus</button>
      </div>
    </div>
  </div>

  <!-- Slide 3 -->
  <div class="k-slide">
    <div class="k-slide-bg"
         style="background-image:url('https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?w=1400&h=600&fit=crop')">
    </div>
    <div class="k-slide-overlay"></div>
    <div class="k-slide-content">
      <span class="k-slide-tag">Service Échange</span>
      <div class="k-slide-title">Échangez<br>Votre Téléphone</div>
      <div class="k-slide-subtitle">Reprise de votre ancien appareil avec estimation immédiate</div>
      <div class="k-slide-btns">
        <button class="k-btn-primary" onclick="window.location='<?php echo URLROOT; ?>/echange/demande'">Soumettre un échange</button>
        <button class="k-btn-secondary">En savoir plus</button>
      </div>
    </div>
  </div>

  <!-- Flèches navigation -->
  <button class="k-slide-nav prev" onclick="changeSlide(-1)">&#8249;</button>
  <button class="k-slide-nav next" onclick="changeSlide(1)">&#8250;</button>

  <!-- Points -->
  <div class="k-slide-dots">
    <div class="k-dot active" onclick="goSlide(0)"></div>
    <div class="k-dot"        onclick="goSlide(1)"></div>
    <div class="k-dot"        onclick="goSlide(2)"></div>
  </div>

  <!-- Popup commande récente (Exemple statique gardé) -->
  <div class="k-order-popup">
    <div class="k-popup-img-box">
      📱
      <span class="k-popup-badge">NOUVEAU</span>
    </div>
    <div class="k-popup-text">
      <p>À Douala, Cameroun vient de commander un</p>
      <strong>Tecno Pop 10C – 64GB ROM</strong>
      <span>il y a 25 minutes</span>
    </div>
  </div>

</div>


<!-- ══════════════════════════════════════════
     CATÉGORIES
══════════════════════════════════════════ -->
<div class="k-categories-section">
  <div class="k-section-title">Nos Catégories</div>
  <div class="k-cats">
    <div class="k-cat" onclick="window.location='<?php echo URLROOT; ?>/produit'">
      <div class="k-cat-icon">📱</div><div class="k-cat-label">Smartphones</div>
    </div>
    <div class="k-cat" onclick="window.location='<?php echo URLROOT; ?>/produit'">
      <div class="k-cat-icon">🎧</div><div class="k-cat-label">Écouteurs</div>
    </div>
    <div class="k-cat" onclick="window.location='<?php echo URLROOT; ?>/produit'">
      <div class="k-cat-icon">⌚</div><div class="k-cat-label">Montres</div>
    </div>
    <div class="k-cat" onclick="window.location='<?php echo URLROOT; ?>/echange/demande'">
      <div class="k-cat-icon">🔄</div><div class="k-cat-label">Échanges</div>
    </div>
    <!-- Les autres catégories peuvent être ajoutées ici -->
  </div>
</div>


<!-- ══════════════════════════════════════════
     PRODUITS POPULAIRES (DYNAMIQUES)
══════════════════════════════════════════ -->
<div class="k-products-section">

  <div class="k-products-header">
    <div class="k-section-title" style="flex:1;margin-bottom:0">Produits Populaires</div>
    <a href="<?php echo URLROOT; ?>/produit" class="k-view-all">Voir tout →</a>
  </div>
  <div style="height:20px"></div>

  <div class="k-prod-grid">

    <?php foreach ($data['produits'] as $p): ?>
    <div class="k-prod-card">
      <div class="k-prod-img">
        <!-- Image dynamique venant du dossier uploads -->
        <img src="<?php echo URLROOT; ?>/assets/uploads/<?= $p->photo ?>"
             alt="<?= htmlspecialchars($p->nom) ?>"
             loading="lazy">
        
        <?php if ($p->stock_actuel <= 0): ?>
          <span class="k-prod-promo" style="background: #333;">Rupture</span>
        <?php elseif ($p->stock_actuel <= 5): ?>
          <span class="k-prod-promo">Stock Limité</span>
        <?php endif; ?>

        <div class="k-prod-wishlist" onclick="toggleWish(this)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l7.78-7.78a5.5 5.5 0 0 0 0-7.78z"/>
          </svg>
        </div>
      </div>
      <div class="k-prod-body">
        <div class="k-prod-cat">Téléphonie</div>
        <div class="k-prod-name"><?= htmlspecialchars($p->nom) ?></div>
        <div class="k-prod-stars">
          <span class="k-stars-filled">★★★★★</span>
          <span class="k-stars-count">(4.9)</span>
        </div>
        <div class="k-prod-pricing">
          <span class="k-prod-price"><?php echo number_format($p->prix_vente, 0, ',', ' '); ?> FCFA</span>
        </div>
        <div class="k-prod-footer">
          <!-- Lien vers l'ajout au panier -->
          <a href="<?php echo URLROOT; ?>/commande/ajouterAuPanier/<?= $p->id ?>" class="k-btn-cart" style="text-decoration: none; text-align: center;">
            Ajouter au panier
          </a>
          <button class="k-btn-quick"
                  onclick="window.location='<?php echo URLROOT; ?>/produit/show/<?= $p->id ?>'"
                  title="Voir le produit">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>
      </div>
    </div>
    <?php endforeach; ?>

  </div>
</div>

<?php require_once APPROOT . '/views/layouts/footer.php'; ?>