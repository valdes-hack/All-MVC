<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']; ?></title>
    <!-- CSS Bootstrap pour un look pro immédiat -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">SmartShop Admin Test</a>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Test du Catalogue (Données de la DB)</h3>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nom du Produit</th>
                                <th>Prix</th>
                                <th>Stock Actuel</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($data['produits'] as $produit) : ?>
                            <tr>
                                <td><?php echo $produit->nom; ?></td>
                                <td><?php echo $produit->prix_vente; ?> €</td>
                                <td>
                                    <span class="badge <?php echo $produit->stock_actuel > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo $produit->stock_actuel; ?> en stock
                                    </span>
                                </td>
                                <td><?php echo $produit->actif ? 'Actif' : 'Inactif'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-4 text-center">
        <p>Test des routes : 
            <a href="<?php echo URLROOT; ?>/auth/login" class="btn btn-outline-secondary btn-sm">Page Connexion</a>
            <a href="<?php echo URLROOT; ?>/produit/create" class="btn btn-outline-secondary btn-sm">Ajouter Produit</a>
        </p>
    </div>
</div>

</body>
</html>