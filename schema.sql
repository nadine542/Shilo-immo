-- ============================================================
-- schema.sql : base de données de SHILO Global International Service
-- Moteur InnoDB, jeu de caractères utf8mb4 (accents et caractères spéciaux)
-- ============================================================

CREATE DATABASE IF NOT EXISTS shilo_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE shilo_db;

SET NAMES utf8mb4;

-- ------------------------------------------------------------
-- Comptes administrateurs (mots de passe stockés sous forme de hachage)
-- ------------------------------------------------------------
CREATE TABLE administrateurs (
  id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  identifiant         VARCHAR(60)  NOT NULL UNIQUE,
  email               VARCHAR(190) NOT NULL UNIQUE,
  mot_de_passe_hash   VARCHAR(255) NOT NULL,
  actif               TINYINT(1)   NOT NULL DEFAULT 1,
  reset_token_hash    VARCHAR(255) NULL,
  reset_expire_le     DATETIME     NULL,
  derniere_connexion  DATETIME     NULL,
  cree_le             DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Paramètres généraux (nom, logo, WhatsApp, coordonnées, réseaux sociaux)
-- ------------------------------------------------------------
CREATE TABLE parametres (
  cle        VARCHAR(80)  PRIMARY KEY,
  valeur     TEXT         NULL,
  modifie_le DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Textes des pages (accueil, à propos, mission, vision, valeurs, pied de page)
-- ------------------------------------------------------------
CREATE TABLE contenus (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  cle        VARCHAR(80)  NOT NULL,            -- ex. 'histoire', 'mission', 'vision', 'valeur'
  titre      VARCHAR(190) NULL,
  texte      MEDIUMTEXT   NULL,
  ordre      INT          NOT NULL DEFAULT 0,
  publie     TINYINT(1)   NOT NULL DEFAULT 1,
  modifie_le DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_contenus_cle (cle, ordre)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Catégories de contenus (location, vente, autres catégories définies par l'entreprise)
-- ------------------------------------------------------------
CREATE TABLE categories (
  id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom     VARCHAR(100) NOT NULL,
  type    ENUM('immobilier','service','contenu') NOT NULL,
  ordre   INT          NOT NULL DEFAULT 0,
  UNIQUE KEY uq_categories (nom, type)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Annonces immobilières
-- ------------------------------------------------------------
CREATE TABLE biens_immobiliers (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ref             VARCHAR(30)  NOT NULL UNIQUE,          -- référence unique, ex. SHI-IMM-001
  titre           VARCHAR(190) NOT NULL,
  categorie_id    INT UNSIGNED NULL,
  description     TEXT         NULL,
  localisation    VARCHAR(190) NULL,
  prix            DECIMAL(14,2) NULL,
  prix_libelle    VARCHAR(60)  NULL,                     -- ex. '150 000 FCFA / mois'
  caracteristiques TEXT        NULL,                     -- liste séparée par des virgules
  disponibilite   ENUM('disponible','loue','vendu','reserve') NOT NULL DEFAULT 'disponible',
  publie          TINYINT(1)   NOT NULL DEFAULT 0,       -- 0 = brouillon, 1 = publié
  cree_le         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  modifie_le      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_biens_categorie FOREIGN KEY (categorie_id) REFERENCES categories(id)
    ON DELETE SET NULL,
  INDEX idx_biens_publie (publie, disponibilite)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Photos des biens
-- ------------------------------------------------------------
CREATE TABLE images_immobiliers (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  bien_id    INT UNSIGNED NOT NULL,
  chemin     VARCHAR(255) NOT NULL,
  ordre      INT          NOT NULL DEFAULT 0,
  alt        VARCHAR(190) NULL,
  cree_le    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_images_bien FOREIGN KEY (bien_id) REFERENCES biens_immobiliers(id)
    ON DELETE CASCADE,
  INDEX idx_images_bien (bien_id, ordre)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Offres publiées (espace candidats)
-- ------------------------------------------------------------
CREATE TABLE offres_emploi (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ref               VARCHAR(30)  NOT NULL UNIQUE,        -- ex. SHI-EMP-001
  soumission_id     INT UNSIGNED NULL,                   -- offre d'origine si elle vient d'une entreprise
  intitule          VARCHAR(190) NOT NULL,
  description       TEXT         NULL,
  profil            TEXT         NULL,
  competences       TEXT         NULL,
  lieu              VARCHAR(190) NULL,
  contrat           VARCHAR(40)  NULL,
  remuneration      VARCHAR(120) NULL,
  nombre_postes     INT UNSIGNED NOT NULL DEFAULT 1,
  date_publication  DATE         NULL,
  date_limite       DATE         NULL,
  statut            ENUM('publiee','depubliee','expiree') NOT NULL DEFAULT 'depubliee',
  cree_le           DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  modifie_le        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_offres_statut (statut, date_limite)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Offres reçues des entreprises (statut « en_attente » à l'envoi)
-- ------------------------------------------------------------
CREATE TABLE soumissions_entreprises (
  id                       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  entreprise_nom           VARCHAR(190) NOT NULL,
  responsable_nom          VARCHAR(190) NOT NULL,
  entreprise_tel           VARCHAR(25)  NOT NULL,
  entreprise_email         VARCHAR(190) NOT NULL,
  entreprise_localisation  VARCHAR(190) NULL,
  intitule                 VARCHAR(190) NOT NULL,
  nombre_postes            INT UNSIGNED NOT NULL DEFAULT 1,
  type_contrat             VARCHAR(40)  NOT NULL,
  description_poste        TEXT         NOT NULL,
  missions                 TEXT         NULL,
  profil                   TEXT         NULL,
  competences              TEXT         NULL,
  niveau_etudes            VARCHAR(60)  NULL,
  experience               VARCHAR(190) NULL,
  remuneration             VARCHAR(190) NULL,
  poste_localisation       VARCHAR(190) NOT NULL,
  date_limite              DATE         NOT NULL,
  statut                   ENUM('en_attente','acceptee','refusee','publiee','archivee') NOT NULL DEFAULT 'en_attente',
  date_soumission          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  adresse_ip               VARCHAR(45)  NULL,
  modifie_le               DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_soumissions_statut (statut, date_soumission)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Prestations internationales
-- ------------------------------------------------------------
CREATE TABLE services (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ref          VARCHAR(30)  NOT NULL UNIQUE,              -- ex. SRV-001
  categorie_id INT UNSIGNED NULL,
  titre        VARCHAR(190) NOT NULL,
  description  TEXT         NULL,
  illustration VARCHAR(255) NULL,
  ordre        INT          NOT NULL DEFAULT 0,
  publie       TINYINT(1)   NOT NULL DEFAULT 0,
  cree_le      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  modifie_le   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_services_categorie FOREIGN KEY (categorie_id) REFERENCES categories(id)
    ON DELETE SET NULL,
  INDEX idx_services_publie (publie, ordre)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Messages du formulaire de contact
-- ------------------------------------------------------------
CREATE TABLE messages_contact (
  id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom                VARCHAR(120) NOT NULL,
  email              VARCHAR(190) NOT NULL,
  telephone          VARCHAR(25)  NULL,
  objet              VARCHAR(60)  NOT NULL,
  message            TEXT         NOT NULL,
  reference_service  VARCHAR(30)  NULL,
  adresse_ip         VARCHAR(45)  NULL,
  date_envoi         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  lu                 TINYINT(1)   NOT NULL DEFAULT 0,
  INDEX idx_messages_date (date_envoi, lu)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Journal des opérations administratives et des envois reçus
-- ------------------------------------------------------------
CREATE TABLE historique_actions (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_id     INT UNSIGNED NULL,
  type_action  VARCHAR(60)  NOT NULL,                     -- ex. 'contact_recu', 'soumission_recue', 'bien_publie'
  description  VARCHAR(500) NULL,
  adresse_ip   VARCHAR(45)  NULL,
  date_action  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_historique_admin FOREIGN KEY (admin_id) REFERENCES administrateurs(id)
    ON DELETE SET NULL,
  INDEX idx_historique_date (date_action)
) ENGINE=InnoDB;

-- ============================================================
-- Données initiales (paramètres généraux, à compléter depuis l'administration)
-- ============================================================
INSERT INTO parametres (cle, valeur) VALUES
  ('site_nom',        'SHILO Global International Service'),
  ('whatsapp',        '22900000000'),
  ('telephone',       '+229 00 00 00 00'),
  ('email_contact',   'contact@exemple.com'),
  ('adresse',         'Cotonou, Bénin'),
  ('carte',           'Cotonou, Bénin'),
  ('logo',            'assets/logo-shilo.png')
ON DUPLICATE KEY UPDATE valeur = VALUES(valeur);
