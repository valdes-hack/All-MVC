📘 CAHIER DES CHARGES
Projet : Plateforme E-Commerce Multi-Rôles « SmartTech »
1️⃣ PRÉSENTATION GÉNÉRALE
1.1 Contexte

Dans un contexte de digitalisation du commerce, les magasins spécialisés dans la vente et l’échange de téléphones mobiles ont besoin d’une solution numérique permettant :

La vente en ligne des produits

La gestion automatisée du stock

Le suivi des commandes

La gestion des fournisseurs

La génération automatique de factures

Une administration multi-rôles sécurisée

Le projet SmartTech consiste à développer une plateforme web e-commerce moderne, sécurisée, évolutive et professionnelle.

1.2 Objectifs du projet

Concevoir une application web e-commerce complète

Implémenter une architecture MVC claire et maintenable

Automatiser la gestion du stock

Permettre la génération automatique de factures

Gérer les échanges de téléphones

Garantir la sécurité des données

Préparer le système à l’évolutivité future

2️⃣ PÉRIMÈTRE DU PROJET
2.1 Fonctionnalités incluses

Vente de téléphones et accessoires

Gestion du panier

Validation des commandes

Génération automatique de facture

Gestion des produits et catégories

Gestion des fournisseurs

Gestion des ravitaillements

Historique des mouvements de stock

Gestion des échanges

Gestion des utilisateurs et rôles

Système de notifications (base prête)

Tableau de bord administratif

2.2 Fonctionnalités non incluses

Paiement en ligne réel (Mobile Money, carte bancaire)

Livraison automatisée

Application mobile native

3️⃣ TYPES D’UTILISATEURS
3.1 Visiteur

Consulter les produits

Rechercher et filtrer

Ajouter au panier (session)

Créer un compte

3.2 Client

Gérer son profil

Passer des commandes

Suivre ses commandes

Télécharger sa facture

Soumettre une demande d’échange

3.3 Gérante

Gérer produits et catégories

Gérer fournisseurs

Enregistrer les ravitaillements

Valider ou annuler les commandes

Valider ou refuser les échanges

Consulter les statistiques

Visualiser les factures générées

3.4 Propriétaire

Accès total

Gestion des utilisateurs

Supervision des ventes

Consultation des bénéfices

Supervision complète du stock

4️⃣ FONCTIONNALITÉS DÉTAILLÉES
4.1 Authentification & Sécurité

Inscription client

Connexion sécurisée

Hashage des mots de passe

Sessions sécurisées

Protection CSRF

Contrôle d’accès par rôle

Désactivation de compte

Protection contre injection SQL

4.2 Gestion des Produits

CRUD complet

Catégorisation

Image par défaut

Activation/désactivation

Recherche avancée

Pagination

4.3 Gestion des Images

Upload sécurisé

Dossier dédié

Validation type MIME

Image par défaut automatique

4.4 Gestion du Stock

Stock en temps réel

Décrémentation automatique à la vente

Incrémentation automatique au ravitaillement

Seuil d’alerte

Historique complet des mouvements

4.5 Gestion des Commandes

Panier dynamique

Création de commande

Ajout de détails commande

Calcul automatique du total TTC

Statuts :

en_attente

payee

livree

annulee

4.6 Génération de Facture (Nouvelle amélioration)

La plateforme doit permettre :

Génération automatique de facture lorsque la commande est payée

Numéro de facture unique

Affichage :

Informations client

Détails produits

Quantité

Prix unitaire

Sous-total

Total TTC

Export PDF

Téléchargement par le client

Historique des factures

4.7 Gestion des Échanges

Soumission de demande

Description appareil

Estimation client

Offre magasin

Validation ou refus

Suivi du statut

4.8 Notifications (Préparé pour futur)

Notifications en base de données

Architecture compatible AJAX

Évolution future vers email

5️⃣ ARCHITECTURE TECHNIQUE
5.1 Architecture Logicielle

MVC (Modèle – Vue – Contrôleur)

Couche Manager pour logique métier

Séparation stricte des responsabilités

5.2 Technologies

Backend : PHP (MVC)

Base de données : MySQL

Frontend : HTML5, CSS3, Bootstrap

JavaScript : AJAX

Serveur : Apache

Versioning : Git

6️⃣ BASE DE DONNÉES
Tables principales

roles

utilisateurs

categories

produits

fournisseurs

ravitaillements

mouvements_stock

commandes

details_commandes

echanges

notifications

Optimisation

Index stratégiques

Triggers pour stock

Trigger calcul total commande

Procédure création commande

7️⃣ PERFORMANCE

Requêtes optimisées

Indexation

Pagination

Chargement AJAX

Images compressées

8️⃣ ERGONOMIE & INTERFACE
Front Office

Design responsive

Navigation intuitive

Panier visible

Facture téléchargeable

Back Office

Dashboard

Statistiques

Gestion par module

Accès selon rôle

9️⃣ PLAN DE RÉALISATION
Étape	Description
1	Analyse
2	Base de données
3	Architecture MVC
4	Authentification
5	Produits & stock
6	Commandes & factures
7	Échanges
8	Tests
9	Déploiement
🔟 LIVRABLES

Cahier des charges

Base de données MySQL

Code source PHP MVC

Documentation technique

Manuel utilisateur

Script d’installation

1️⃣1️⃣ CRITÈRES DE RÉUSSITE

Application fonctionnelle

Architecture respectée

Sécurité assurée

Base optimisée

Génération facture opérationnelle

Interface professionnelle

Code maintenable

✅ CONCLUSION

Le projet SmartTech est une solution e-commerce complète intégrant :

Vente

Échange

Gestion avancée du stock

Administration multi-rôles

Génération automatique de factures

Architecture évolutive et sécurisée