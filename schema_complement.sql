-- ============================================================
-- schema_complement.sql : ajouts au schéma initial
-- À exécuter après schema.sql
-- ============================================================

USE shilo_db;

-- Équipe (membres présentés sur la page À propos)
CREATE TABLE IF NOT EXISTS equipe (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom       VARCHAR(190) NOT NULL,
      fonction  VARCHAR(190) NULL,
        photo     VARCHAR(255) NULL,
          bio       TEXT         NULL,
            ordre     INT          NOT NULL DEFAULT 0,
              publie    TINYINT(1)   NOT NULL DEFAULT 1,
                modifie_le DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                  INDEX idx_equipe_publie (publie, ordre)
                  ) ENGINE=InnoDB;

                  -- Format des réseaux sociaux dans la table parametres (à compléter depuis l'administration) :
                  --   INSERT INTO parametres (cle, valeur) VALUES
                  --     ('reseau_facebook',  'https://www.facebook.com/...'),
                  --     ('reseau_instagram', 'https://www.instagram.com/...');
                  -- Une ligne vide ou absente n'apparaît pas sur le site.
                  