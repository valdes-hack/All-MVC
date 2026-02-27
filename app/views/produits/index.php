<?php require APPROOT . '/views/layouts/header.php'; require APPROOT . '/views/layouts/navbar.php'; ?>

<div style="max-width:1200px;margin:30px auto;padding:0 24px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <h2 style="font-size:22px;font-weight:800;color:#222;">Gestion du Catalogue</h2>
        <a href="<?= URLROOT ?>/produit/create" class="k-btn-primary" style="text-decoration:none;">+ Nouveau Produit</a>
    </div>

    <div style="background:#fff;border-radius:14px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,0.06);">
        <table style="width:100%;border-collapse:collapse;font-size:14px;">
            <thead>
                <tr style="font-size:12px;text-transform:uppercase;color:#888;border-bottom:1px solid #f0f0f0;">
                    <th style="padding:12px 0;text-align:left;">Image</th>
                    <th style="padding:12px;text-align:left;">Produit</th>
                    <th style="padding:12px;text-align:left;">Catégorie</th>
                    <th style="padding:12px;text-align:right;">Prix</th>
                    <th style="padding:12px;text-align:center;">Stock</th>
                    <th style="padding:12px;text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data['produits'] as $p) : ?>
                <tr style="border-bottom:1px solid #f5f5f5;">
                    <td style="padding:10px 0;"><img src="<?= URLROOT ?>/assets/uploads/<?= $p->photo ?>" style="width:40px;height:40px;border-radius:6px;object-fit:cover;"></td>
                    <td style="padding:10px 12px;font-weight:600;"><?= $p->nom ?></td>
                    <td style="padding:10px 12px;color:#666;"><?= $p->categorie_nom ?></td>
                    <td style="padding:10px 12px;text-align:right;font-weight:700;"><?= number_format($p->prix_vente,0,'',' ') ?> F</td>
                    <td style="padding:10px 12px;text-align:center;">
                        <span style="background:<?= $p->stock_actuel <= $p->seuil_alerte ? '#fff5f5' : '#f0fdf4' ?>; color:<?= $p->stock_actuel <= $p->seuil_alerte ? '#E63228' : '#059669' ?>; padding:4px 10px; border-radius:12px; font-weight:700; font-size:11px;">
                            <?= $p->stock_actuel ?> units
                        </span>
                    </td>
                    <td style="padding:10px 0;text-align:right;">
                        <a href="<?= URLROOT ?>/produit/edit/<?= $p->id ?>" style="color:#2563eb;margin-right:10px;"><i class="fas fa-edit"></i></a>
                        <a href="<?= URLROOT ?>/produit/delete/<?= $p->id ?>" style="color:#E63228;" onclick="return confirm('Supprimer ce produit ?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>