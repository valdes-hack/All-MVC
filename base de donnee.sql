DROP DATABASE smarttech_db;
CREATE DATABASE IF NOT EXISTS smarttech_db 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE smarttech_db;

-- =====================================================
-- 1. TABLE ROLES
-- =====================================================
CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

INSERT INTO roles (libelle) VALUES 
('Propriétaire'), 
('Gérante'), 
('Client');

-- =====================================================
-- 2. TABLE UTILISATEURS
-- =====================================================
CREATE TABLE utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    photo VARCHAR(255) DEFAULT 'default_user.png',
    id_role INT NOT NULL,
    actif BOOLEAN DEFAULT TRUE,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_role) REFERENCES roles(id),
    INDEX idx_user_role (id_role),
    INDEX idx_user_actif (actif)
) ENGINE=InnoDB;

-- =====================================================
-- 3. TABLE FOURNISSEURS
-- =====================================================
CREATE TABLE fournisseurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom_entreprise VARCHAR(150) NOT NULL,
    contact_nom VARCHAR(100),
    telephone VARCHAR(20),
    email VARCHAR(150),
    adresse TEXT,
    photo VARCHAR(255) DEFAULT 'default_supplier.png',
    actif BOOLEAN DEFAULT TRUE,
    INDEX idx_fournisseur_nom (nom_entreprise)
) ENGINE=InnoDB;

-- =====================================================
-- 4. TABLE CATEGORIES
-- =====================================================
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- =====================================================
-- 5. TABLE PRODUITS
-- =====================================================
CREATE TABLE produits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    description TEXT,
    prix_vente DECIMAL(10,2) NOT NULL,
    stock_actuel INT DEFAULT 0,
    seuil_alerte INT DEFAULT 5,
    photo VARCHAR(255) DEFAULT 'default_product.png',
    id_categorie INT,
    actif BOOLEAN DEFAULT TRUE,
    date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_categorie) REFERENCES categories(id),
    INDEX idx_prod_nom (nom),
    INDEX idx_prod_prix (prix_vente),
    INDEX idx_prod_stock (stock_actuel),
    INDEX idx_prod_date (date_ajout),
    INDEX idx_prod_cat_prix (id_categorie, prix_vente)
) ENGINE=InnoDB;

-- =====================================================
-- 6. TABLE RAVITAILLEMENTS
-- =====================================================
CREATE TABLE ravitaillements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_produit INT NOT NULL,
    id_fournisseur INT,
    quantite INT NOT NULL,
    prix_achat_unitaire DECIMAL(10,2),
    date_ravitaillement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_produit) REFERENCES produits(id) ON DELETE CASCADE,
    FOREIGN KEY (id_fournisseur) REFERENCES fournisseurs(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- 7. TABLE MOUVEMENTS STOCK
-- =====================================================
CREATE TABLE mouvements_stock (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_produit INT NOT NULL,
    type ENUM('entree','sortie') NOT NULL,
    quantite INT NOT NULL,
    source VARCHAR(50),
    date_mouvement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_produit) REFERENCES produits(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- 8. TABLE COMMANDES
-- =====================================================
CREATE TABLE commandes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_client INT NOT NULL,
    date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('en_attente','payee','livree','annulee') DEFAULT 'en_attente',
    total_ttc DECIMAL(10,2) DEFAULT 0,
    FOREIGN KEY (id_client) REFERENCES utilisateurs(id),
    INDEX idx_cmd_client (id_client),
    INDEX idx_cmd_statut (statut),
    INDEX idx_cmd_date (date_commande)
) ENGINE=InnoDB;

-- =====================================================
-- 9. TABLE DETAILS COMMANDES
-- =====================================================
CREATE TABLE details_commandes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_commande INT NOT NULL,
    id_produit INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_commande) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (id_produit) REFERENCES produits(id)
) ENGINE=InnoDB;

-- =====================================================
-- 10. TABLE ECHANGES
-- =====================================================
CREATE TABLE echanges (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_client INT NOT NULL,
    modele_propose VARCHAR(255) NOT NULL,
    etat_appareil TEXT,
    prix_estime_client DECIMAL(10,2),
    offre_magasin DECIMAL(10,2),
    statut ENUM('soumis','expertise','accepte','refuse') DEFAULT 'soumis',
    photo_appareil VARCHAR(255) DEFAULT 'default_exchange.png',
    date_demande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_client) REFERENCES utilisateurs(id)
) ENGINE=InnoDB;

-- =====================================================
-- 11. TABLE NOTIFICATIONS
-- =====================================================
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_utilisateur INT NOT NULL,
    titre VARCHAR(100),
    message TEXT,
    lu BOOLEAN DEFAULT FALSE,
    date_notif TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- TRIGGER : RAVITAILLEMENT (ENTREE STOCK)
-- =====================================================
DELIMITER //

CREATE TRIGGER after_ravitaillement_insert
AFTER INSERT ON ravitaillements
FOR EACH ROW
BEGIN
    UPDATE produits 
    SET stock_actuel = stock_actuel + NEW.quantite 
    WHERE id = NEW.id_produit;

    INSERT INTO mouvements_stock (id_produit, type, quantite, source)
    VALUES (NEW.id_produit, 'entree', NEW.quantite, 'ravitaillement');
END //

DELIMITER ;

-- =====================================================
-- TRIGGER : VENTE (SORTIE STOCK)
-- =====================================================
DELIMITER //

CREATE TRIGGER after_commande_detail_insert
AFTER INSERT ON details_commandes
FOR EACH ROW
BEGIN
    UPDATE produits 
    SET stock_actuel = stock_actuel - NEW.quantite 
    WHERE id = NEW.id_produit;

    INSERT INTO mouvements_stock (id_produit, type, quantite, source)
    VALUES (NEW.id_produit, 'sortie', NEW.quantite, 'vente');
END //

DELIMITER ;

-- =====================================================
-- TRIGGER : CALCUL AUTOMATIQUE TOTAL COMMANDE
-- =====================================================
DELIMITER //

CREATE TRIGGER after_detail_insert_total
AFTER INSERT ON details_commandes
FOR EACH ROW
BEGIN
    UPDATE commandes
    SET total_ttc = (
        SELECT SUM(quantite * prix_unitaire)
        FROM details_commandes
        WHERE id_commande = NEW.id_commande
    )
    WHERE id = NEW.id_commande;
END //

DELIMITER ;

-- =====================================================
-- PROCEDURE CREATION COMMANDE
-- =====================================================
DELIMITER //

CREATE PROCEDURE sp_creer_commande(
    IN p_client_id INT,
    OUT p_commande_id INT
)
BEGIN
    INSERT INTO commandes (id_client, total_ttc, statut)
    VALUES (p_client_id, 0, 'en_attente');

    SET p_commande_id = LAST_INSERT_ID();
END //

DELIMITER ;