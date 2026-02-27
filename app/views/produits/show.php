<?php 
$p = $data['produit'];
$title = $p->nom;
require APPROOT . '/views/layouts/header.php'; 
require APPROOT . '/views/layouts/navbar.php'; 
?>

<div class="product-container">
    <!-- Fil d'Ariane (Breadcrumbs) -->
    <div class="breadcrumb">
        <a href="<?= URLROOT ?>">Accueil</a> <span>&gt;</span> 
        <a href="<?= URLROOT ?>/produit">Catalogue</a> <span>&gt;</span> 
        <span class="current"><?= $p->nom ?></span>
    </div>

    <div class="product-main">
        <!-- COLONNE GAUCHE : IMAGES -->
        <div class="product-gallery">
            <div class="main-image-box">
                <img src="<?= URLROOT ?>/assets/uploads/<?= $p->photo ?>" id="mainImg" alt="<?= $p->nom ?>">
                <div class="image-actions">
                    <button class="action-btn"><i class="far fa-heart"></i></button>
                    <button class="action-btn"><i class="fas fa-share-alt"></i></button>
                </div>
            </div>
            <!-- Miniatures (Statique pour le design) -->
            <div class="thumbnails">
                <div class="thumb active"><img src="<?= URLROOT ?>/assets/uploads/<?= $p->photo ?>"></div>
                <div class="thumb"><img src="<?= URLROOT ?>/assets/uploads/<?= $p->photo ?>"></div>
                <div class="thumb"><img src="<?= URLROOT ?>/assets/uploads/<?= $p->photo ?>"></div>
            </div>
        </div>

        <!-- COLONNE DROITE : INFOS & PRIX -->
        <div class="product-details">
            <h1 class="product-title"><?= $p->nom ?></h1>
            
            <div class="price-section">
                <div class="price-item">
                    <span class="price-val"><?= number_format($p->prix_vente, 0, ',', ' ') ?> FCFA</span>
                    <span class="price-label">1-5 Pièces</span>
                </div>
                <div class="price-item border-left">
                    <span class="price-val"><?= number_format($p->prix_vente * 0.9, 0, ',', ' ') ?> FCFA</span>
                    <span class="price-label">6+ Pièces</span>
                </div>
            </div>

            <div class="action-buttons">
                <a href="<?= URLROOT ?>/commande/ajouterAuPanier/<?= $p->id ?>" class="btn-start-order">Démarrer une commande</a>
                <button class="btn-inquiry">Envoyer demande</button>
                <button class="btn-chat">💬 Discuter</button>
            </div>

            <div class="sample-info">
                Vous hésitez encore ? Obtenez des échantillons <strong>Contactez-nous</strong>
            </div>

            <!-- TABLE DES DÉTAILS -->
            <div class="details-table">
                <div class="table-header">Détails du Produit <i class="fas fa-chevron-right"></i></div>
                <div class="table-row">
                    <span class="label">Disponibilité :</span>
                    <span class="value"><?= ($p->stock_actuel > 0) ? 'En Stock ('.$p->stock_actuel.' dispos)' : 'Rupture de stock' ?></span>
                </div>
                <div class="table-row">
                    <span class="label">Service après-vente :</span>
                    <span class="value">Support technique en ligne</span>
                </div>
                <div class="table-row">
                    <span class="label">Garantie :</span>
                    <span class="value">12 Mois SmartTech</span>
                </div>
            </div>

            <!-- EXPÉDITION -->
            <div class="shipping-section">
                <div class="table-header">Expédition</div>
                <div class="table-row">
                    <span class="label">Frais de livraison :</span>
                    <span class="value">Calculés lors de la commande (Yaoundé/Douala)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- DESCRIPTION COMPLÈTE -->
    <div class="product-description-box">
        <h2 class="section-title">Description du produit</h2>
        <div class="description-content">
            <?= nl2br($p->description) ?>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>