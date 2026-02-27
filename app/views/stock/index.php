<?php require APPROOT . '/views/layouts/header.php'; require APPROOT . '/views/layouts/navbar.php'; ?>

<div style="max-width:1200px;margin:30px auto;padding:0 24px;">
    <h2 style="font-size:22px;font-weight:800;color:#222;margin-bottom:24px;">Historique des Mouvements</h2>

    <div style="background:#fff;border-radius:14px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,0.06);">
        <table style="width:100%;border-collapse:collapse;font-size:14px;">
            <tr style="background:#f9f9f9;color:#888;font-size:11px;text-transform:uppercase;">
                <th style="padding:12px;text-align:left;">Date</th>
                <th style="padding:12px;text-align:left;">Produit</th>
                <th style="padding:12px;text-align:center;">Type</th>
                <th style="padding:12px;text-align:center;">Quantité</th>
                <th style="padding:12px;text-align:left;">Source</th>
            </tr>
            <?php foreach($data['mouvements'] as $m) : ?>
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:12px;color:#888;"><?= date('d/m H:i', strtotime($m->date_mouvement)) ?></td>
                <td style="padding:12px;font-weight:600;"><?= $m->produit_nom ?></td>
                <td style="padding:12px;text-align:center;">
                    <span style="color:<?= $m->type == 'entree' ? '#059669' : '#d97706' ?>; font-weight:800; font-size:10px; text-transform:uppercase;">
                        <?= $m->type ?>
                    </span>
                </td>
                <td style="padding:12px;text-align:center;font-weight:800;"><?= $m->type == 'entree' ? '+' : '-' ?><?= $m->quantite ?></td>
                <td style="padding:12px;color:#666;"><?= $m->source ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>