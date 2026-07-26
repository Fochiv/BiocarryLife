-- ====================================================
-- BiocarryLife — Script SQL de création de la base de données
-- ====================================================

CREATE DATABASE IF NOT EXISTS biocarrylife CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE biocarrylife;

-- ===================== CATÉGORIES =====================
CREATE TABLE IF NOT EXISTS categories (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    parent_id   INT UNSIGNED DEFAULT NULL,
    name_fr     VARCHAR(100) NOT NULL,
    name_en     VARCHAR(100) NOT NULL,
    slug        VARCHAR(110) NOT NULL UNIQUE,
    sort_order  INT DEFAULT 0,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ===================== PRODUITS =====================
CREATE TABLE IF NOT EXISTS products (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id     INT UNSIGNED DEFAULT NULL,
    name_fr         VARCHAR(200) NOT NULL,
    name_en         VARCHAR(200) NOT NULL,
    description_fr  TEXT,
    description_en  TEXT,
    price           DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    promo_price     DECIMAL(10,2) DEFAULT NULL,
    image           VARCHAR(300) DEFAULT NULL,
    is_popular      TINYINT(1) DEFAULT 0,
    is_available    TINYINT(1) DEFAULT 1,
    views           INT DEFAULT 0,
    sort_order      INT DEFAULT 0,
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ===================== COMMANDES =====================
CREATE TABLE IF NOT EXISTS orders (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reference       VARCHAR(20) NOT NULL UNIQUE,
    client_name     VARCHAR(150),
    client_phone    VARCHAR(30),
    client_city     VARCHAR(100),
    total           DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status          ENUM('nouvelle','livree','annulee') DEFAULT 'nouvelle',
    whatsapp_sent   TINYINT(1) DEFAULT 0,
    notes           TEXT,
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ===================== LIGNES DE COMMANDE =====================
CREATE TABLE IF NOT EXISTS order_items (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id    INT UNSIGNED NOT NULL,
    product_id  INT UNSIGNED DEFAULT NULL,
    product_name VARCHAR(200) NOT NULL,
    unit_price  DECIMAL(10,2) NOT NULL,
    quantity    INT NOT NULL DEFAULT 1,
    subtotal    DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ===================== AVIS CLIENTS =====================
CREATE TABLE IF NOT EXISTS reviews (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id  INT UNSIGNED DEFAULT NULL,
    author      VARCHAR(150) NOT NULL,
    rating      TINYINT NOT NULL DEFAULT 5 CHECK (rating BETWEEN 1 AND 5),
    comment     TEXT,
    is_visible  TINYINT(1) DEFAULT 0,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ===================== MESSAGES DE CONTACT =====================
CREATE TABLE IF NOT EXISTS contacts (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    email       VARCHAR(200),
    phone       VARCHAR(30),
    subject     VARCHAR(200),
    message     TEXT NOT NULL,
    is_read     TINYINT(1) DEFAULT 0,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ===================== ADMINISTRATEURS =====================
CREATE TABLE IF NOT EXISTS admins (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username        VARCHAR(80) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ===================== TENTATIVES DE CONNEXION =====================
CREATE TABLE IF NOT EXISTS login_attempts (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ip          VARCHAR(45) NOT NULL,
    attempted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX (ip, attempted_at)
) ENGINE=InnoDB;

-- ===================== VISITES =====================
CREATE TABLE IF NOT EXISTS page_views (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    page        VARCHAR(200),
    ip          VARCHAR(45),
    viewed_at   DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ===================== PARAMÈTRES =====================
CREATE TABLE IF NOT EXISTS settings (
    `key`   VARCHAR(100) PRIMARY KEY,
    `value` TEXT
) ENGINE=InnoDB;

-- ===================== LOGS ADMIN =====================
CREATE TABLE IF NOT EXISTS admin_logs (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id    INT UNSIGNED,
    action      VARCHAR(300) NOT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ====================================================
-- DONNÉES INITIALES
-- ====================================================

-- Catégories
INSERT INTO categories (parent_id, name_fr, name_en, slug, sort_order) VALUES
(NULL, 'Produits Bio', 'Organic Products', 'produits-bio', 1),
(NULL, 'Restauration', 'Catering', 'restauration', 2),
(NULL, 'BiocarryLife', 'BiocarryLife', 'biocarrylife', 3),
(1, 'Produits alimentaires', 'Food Products', 'alimentaires', 1),
(1, 'Produits Cosmétiques', 'Cosmetic Products', 'cosmetiques', 2),
(1, 'Bien-être et thérapeutique', 'Wellness & Therapeutic', 'bien-etre', 3),
(2, 'Coffee Event', 'Coffee Event', 'coffee-event', 1),
(2, 'Location de Salle', 'Room Rental', 'location-salle', 2),
(3, 'Production Cacao', 'Cocoa Production', 'cacao', 1),
(3, 'Production Café', 'Coffee Production', 'cafe', 2);

-- Produits (images existantes)
INSERT INTO products (category_id, name_fr, name_en, description_fr, description_en, price, is_popular, is_available, image) VALUES
(5, 'Huile de Coco Bio', 'Organic Coconut Oil', 'Huile de coco 100% naturelle, idéale pour la peau et les cheveux.', '100% natural coconut oil, ideal for skin and hair.', 3500, 1, 1, 'huile_de_coco.jpg'),
(5, 'Huile de Ricin Bio', 'Organic Castor Oil', 'Huile de ricin pure pour stimuler la croissance des cheveux.', 'Pure castor oil to stimulate hair growth.', 4000, 1, 1, 'huile_de_ricin.jpg'),
(6, 'Huile de Fenugrec', 'Fenugreek Oil', 'Huile de fenugrec pour nourrir et renforcer les cheveux.', 'Fenugreek oil to nourish and strengthen hair.', 3800, 0, 1, 'huile_fenugrec.jpg'),
(5, 'Huile d\'Ail Bio', 'Organic Garlic Oil', 'Huile d\'ail aux propriétés antiseptiques et nourrissantes.', 'Garlic oil with antiseptic and nourishing properties.', 3200, 0, 1, 'huile_d\'ail.jpg'),
(5, 'Huile d\'Avocat Bio', 'Organic Avocado Oil', 'Huile d\'avocat riche en vitamines, idéale pour les soins de la peau.', 'Rich avocado oil, ideal for skin care.', 4500, 1, 1, 'huile_d\'avocat.jpg'),
(5, 'Huile de Café Bio', 'Organic Coffee Oil', 'Huile de café pour revitaliser et tonifier la peau.', 'Coffee oil to revitalize and tone the skin.', 3500, 0, 1, 'huile_de_cafe.jpg'),
(5, 'Huile de Cannelle Bio', 'Organic Cinnamon Oil', 'Huile de cannelle aux vertus réchauffantes et stimulantes.', 'Cinnamon oil with warming and stimulating properties.', 3000, 0, 1, 'huile_de_cannelle.jpg'),
(6, 'Huile de Chébé', 'Chebe Oil', 'Huile de chébé, secret africain pour des cheveux longs et forts.', 'Chebe oil, African secret for long and strong hair.', 5000, 1, 1, 'huile_de_chebe.jpg'),
(5, 'Huile de Citron Bio', 'Organic Lemon Oil', 'Huile de citron purifiante et éclaircissante.', 'Purifying and brightening lemon oil.', 2800, 0, 1, 'huile_de_citron.jpg'),
(5, 'Huile de Clou de Girofle', 'Clove Oil', 'Huile de clou de girofle aux propriétés antiseptiques puissantes.', 'Clove oil with powerful antiseptic properties.', 3200, 0, 1, 'huile_de_clou_de_girofle.jpg'),
(6, 'Huile de Curcuma', 'Turmeric Oil', 'Huile de curcuma anti-inflammatoire et éclat de teint.', 'Anti-inflammatory turmeric oil for radiant skin.', 3500, 0, 1, 'huile_de_curcuma.jpg'),
(6, 'Huile de Tisane Bio', 'Organic Herbal Tea Oil', 'Mélange d\'huiles aux herbes pour une relaxation profonde.', 'Blend of herbal oils for deep relaxation.', 4000, 0, 1, 'huile_de_tisane.jpg'),
(5, 'Huile d\'Orange Bio', 'Organic Orange Oil', 'Huile d\'orange tonifiante et anti-cellulite.', 'Toning and anti-cellulite orange oil.', 3000, 0, 1, 'huile_d\'orange.jpg'),
(5, 'Huile Eucalyptus Bio', 'Organic Eucalyptus Oil', 'Huile d\'eucalyptus purifiante pour la respiration.', 'Purifying eucalyptus oil for breathing.', 2800, 0, 1, 'huile_eucalyptus.jpg'),
(5, 'Huile Coco-Ail-Carotte', 'Coco-Garlic-Carrot Oil', 'Mélange synergique d\'huiles pour des cheveux brillants.', 'Synergistic blend of oils for shiny hair.', 4500, 1, 1, 'huile_coco_ail_carotte.jpg'),
(5, 'Gommage au Café', 'Coffee Scrub', 'Gommage corporel exfoliant à base de café et d\'huiles essentielles.', 'Exfoliating body scrub based on coffee and essential oils.', 3500, 1, 1, 'gommage_au_cafe.jpg'),
(4, 'Savon au Café Bio', 'Organic Coffee Soap', 'Savon artisanal au café, exfoliant naturel pour la peau.', 'Artisanal coffee soap, natural exfoliant for the skin.', 2500, 0, 1, 'savon_cafe.jpg'),
(5, 'Pack Toutes Huiles', 'All Oils Pack', 'Pack complet de toutes nos huiles biologiques.', 'Complete pack of all our organic oils.', 25000, 1, 1, 'tous_les_huiles_dispo.jpg');

-- Admin (Login: Biocarrylife / MDP: Biocarrylife@2026)
INSERT INTO admins (username, password_hash) VALUES
('Biocarrylife', '$2y$12$1/hjlqAfcqfKVxCkZ1/fNOgWMtWc.Tal0uSBWzg85ULh/bumRRpm.');

-- Paramètres
INSERT INTO settings (`key`, `value`) VALUES
('phone_1', '+237 690 316 041'),
('phone_2', '+237 674 493 242'),
('whatsapp', '237690316041'),
('facebook', 'https://www.facebook.com/profile.php?id=61589369042513'),
('tiktok', 'https://www.tiktok.com/@biocarrylife'),
('linkedin', 'https://www.linkedin.com/in/jean-aim%C3%A9-wokhui-03a1b2235/'),
('maps_boutique1', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d994.9797715151644!2d9.697431351593949!3d4.036934539878501!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x10611362da762491%3A0xe1e447e43a2ba8c8!2sBiocarrylife!5e0!3m2!1sfr!2scm!4v1784965553904!5m2!1sfr!2scm'),
('maps_boutique2', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d994.9797715151644!2d9.697431351593949!3d4.036934539878501!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x10611362da762491%3A0xe1e447e43a2ba8c8!2sBiocarrylife!5e0!3m2!1sfr!2scm!4v1784965553904!5m2!1sfr!2scm');

-- Avis fictifs initiaux
INSERT INTO reviews (product_id, author, rating, comment, is_visible) VALUES
(1, 'Marie K.', 5, 'Huile de coco exceptionnelle ! Ma peau est hydratée en permanence.', 1),
(2, 'Paul N.', 5, 'Mes cheveux ont vraiment poussé depuis que j\'utilise cette huile de ricin. Je recommande !', 1),
(8, 'Sophie D.', 4, 'L\'huile de chébé est incroyable, mes cheveux sont plus forts.', 1),
(16, 'Amina B.', 5, 'Le gommage au café est merveilleux ! Ma peau est douce comme jamais.', 1),
(5, 'Jean P.', 5, 'L\'huile d\'avocat est parfaite pour ma peau sèche. Excellent produit !', 1);
