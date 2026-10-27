-- Schéma de la base du portfolio (MySQL / MariaDB). À importer dans une base vide.
-- Toutes les tables sont préfixées "portfolio_" : la base peut être partagée
-- avec d'autres projets sans risque de collision.
-- Le compte admin se crée ensuite avec : php bin/create-admin.php

CREATE TABLE portfolio_technologies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE portfolio_competences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    nom_en VARCHAR(255) NULL,        -- champs *_en : version anglaise, vide = repli sur le français
    description TEXT NULL,
    description_en TEXT NULL,
    ordre INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE portfolio_competences_technologies (
    competence_id INT NOT NULL,
    technologie_id INT NOT NULL,
    PRIMARY KEY (competence_id, technologie_id),
    FOREIGN KEY (competence_id) REFERENCES portfolio_competences(id) ON DELETE CASCADE,
    FOREIGN KEY (technologie_id) REFERENCES portfolio_technologies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE portfolio_realisations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    titre_en VARCHAR(255) NULL,
    description TEXT NOT NULL,
    description_en TEXT NULL,
    badge VARCHAR(60) NULL,          -- ex. "Stage · 2026"
    badge_en VARCHAR(60) NULL,
    date DATE NULL,
    image VARCHAR(255) NULL,
    lien_demo VARCHAR(255) NULL,
    lien_code VARCHAR(255) NULL,
    ordre INT NOT NULL DEFAULT 0     -- ordre d'affichage : 1, 2, 3… en premier ; 0 = automatique (par date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE portfolio_realisations_technologies (
    realisation_id INT NOT NULL,
    technologie_id INT NOT NULL,
    PRIMARY KEY (realisation_id, technologie_id),
    FOREIGN KEY (realisation_id) REFERENCES portfolio_realisations(id) ON DELETE CASCADE,
    FOREIGN KEY (technologie_id) REFERENCES portfolio_technologies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE portfolio_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    date_envoi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE portfolio_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL -- hash password_hash(), jamais en clair
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Limitation des tentatives (login, formulaire de contact)
CREATE TABLE portfolio_throttle (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(45) NOT NULL,
    action VARCHAR(30) NOT NULL,
    created_at DATETIME NOT NULL,
    INDEX idx_throttle (ip, action, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
