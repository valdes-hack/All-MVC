<?php
/**
 * views/layouts/navbar.php
 */
$cartCount = isset($_SESSION['panier']) ? count($_SESSION['panier']) : 0;
?>

<!-- ── Barre d'annonce ── -->
<div class="k-topbar">
  Appelez-nous :
  <a href="tel:+237695740643">695 74 06 43</a> /
  <a href="tel:+237671771990">671 77 19 90</a>
</div>

<!-- ── Navigation principale ── -->
<nav class="k-nav">

  <!-- Logo -->
  <a class="k-logo" href="<?php echo URLROOT; ?>/home">
    <div class="k-logo-icon">ST</div>
    <span class="k-logo-text">SMARTTECH</span>
  </a>

  <!-- Liens -->
  <div class="k-nav-links">
    <a href="<?php echo URLROOT; ?>/home">Accueil</a>
    <a href="<?php echo URLROOT; ?>/produit">Nos Produits ▾</a>
    <a href="#">Blog</a>
    <a href="#">À propos</a>
    <a href="#">FAQ</a>
    <a href="#">Contact</a>
  </div>

  <!-- Icônes droite -->
  <div class="k-nav-icons">

    <!-- Recherche -->
    <div class="k-nav-icon" title="Rechercher">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="11" cy="11" r="8"/>
        <path d="m21 21-4.35-4.35"/>
      </svg>
    </div>

    <!-- Compte (Dynamique selon connexion) -->
    <div class="k-nav-icon" title="Mon compte" onclick="window.location='<?php echo isset($_SESSION['user_id']) ? URLROOT.'/dashboard' : URLROOT.'/auth/login'; ?>'">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
        <circle cx="12" cy="7" r="4"/>
      </svg>
    </div>

    <!-- Panier -->
    <div class="k-nav-icon" title="Mon panier" onclick="window.location='<?php echo URLROOT; ?>/commande/panier'">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
        <line x1="3" y1="6" x2="21" y2="6"/>
        <path d="M16 10a4 4 0 0 1-8 0"/>
      </svg>
      <?php if ($cartCount > 0): ?>
        <div class="k-cart-badge"><?= $cartCount ?></div>
      <?php endif; ?>
    </div>

  </div>
</nav>