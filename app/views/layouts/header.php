<?php
/**
 * views/layouts/header.php
 * Entête HTML commun à toutes les pages
 */
$title = $data['title'] ?? 'SmartTech – Téléphonie & Accessoires';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Utilisation de URLROOT pour le CSS -->
  <link rel="stylesheet" href="<?php echo URLROOT; ?>/assets/css/style.css">
</head>
<body>