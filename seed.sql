-- ============================================================
-- seed.sql : données FICTIVES pour tester les pages
-- À exécuter après schema.sql et schema_complement.sql.
-- Ne pas utiliser en production.
-- ============================================================

USE shilo_db;

-- ---------- Catégories ----------
INSERT IGNORE INTO categories (nom, type, ordre) VALUES
  ('Location', 'immobilier', 1),
    ('Vente', 'immobilier', 2),
      ('Accompagnement administratif', 'service', 1),
        ('Conseil et mise en relation', 'service', 2);

        -- ---------- Biens immobiliers (5 annonces fictives) ----------
        INSERT INTO biens_immobiliers
          (ref, titre, categorie_id, description, localisation, prix, prix_libelle, caracteristiques, disponibilite, publie)
          VALUES
            ('SHI-IMM-001', 'Appartement 3 pièces avec balcon',
               (SELECT id FROM categories WHERE nom = 'Location' AND type = 'immobilier'),
                  'Appartement lumineux au deuxième étage, cuisine équipée, deux chambres et un salon ouvert. Quartier calme, proche des écoles et des commerces.',
                     'Cotonou, Fidjrossè', 150000, '150 000 FCFA / mois', '3 pièces, 95 m², Balcon, Eau courante, Gardien', 'disponible', 1),
                       ('SHI-IMM-002', 'Villa 5 pièces avec jardin',
                          (SELECT id FROM categories WHERE nom = 'Vente' AND type = 'immobilier'),
                             'Villa de plain-pied dans un quartier calme, jardin arboré, garage pour deux véhicules.',
                                'Abomey-Calavi, Godomey', 65000000, '65 000 000 FCFA', '5 pièces, 220 m², Jardin, Garage double, Titre foncier', 'disponible', 1),
                                  ('SHI-IMM-003', 'Studio meublé centre-ville',
                                     (SELECT id FROM categories WHERE nom = 'Location' AND type = 'immobilier'),
                                        'Studio entièrement meublé, idéal pour un séjour court ou un jeune professionnel.',
                                           'Cotonou, Centre-ville', 75000, '75 000 FCFA / mois', 'Studio, 32 m², Meublé, Climatisation', 'loue', 1),
                                             ('SHI-IMM-004', 'Terrain à bâtir 500 m²',
                                                (SELECT id FROM categories WHERE nom = 'Vente' AND type = 'immobilier'),
                                                   'Terrain plat viabilisé, accès par route goudronnée, proche des commodités.',
                                                      'Porto-Novo, Ouando', 12500000, '12 500 000 FCFA', '500 m², Viabilisé, Plat, Titre foncier', 'disponible', 1),
                                                        ('SHI-IMM-005', 'Local commercial en bordure de route',
                                                           (SELECT id FROM categories WHERE nom = 'Location' AND type = 'immobilier'),
                                                              'Local de 60 m² avec vitrine, adapté à un commerce de détail ou à un bureau.',
                                                                 'Cotonou, Cadjehoun', 200000, '200 000 FCFA / mois', '60 m², Vitrine, Sanitaires, Parking', 'disponible', 1);

                                                                 INSERT INTO images_immobiliers (bien_id, chemin, ordre, alt) VALUES
                                                                   ((SELECT id FROM biens_immobiliers WHERE ref = 'SHI-IMM-001'), 'fictif-001-a.jpg', 1, 'Salon de l\'appartement'),
                                                                     ((SELECT id FROM biens_immobiliers WHERE ref = 'SHI-IMM-001'), 'fictif-001-b.jpg', 2, 'Chambre de l\'appartement'),
                                                                       ((SELECT id FROM biens_immobiliers WHERE ref = 'SHI-IMM-002'), 'fictif-002-a.jpg', 1, 'Façade de la villa'),
                                                                         ((SELECT id FROM biens_immobiliers WHERE ref = 'SHI-IMM-003'), 'fictif-003-a.jpg', 1, 'Studio meublé'),
                                                                           ((SELECT id FROM biens_immobiliers WHERE ref = 'SHI-IMM-004'), 'fictif-004-a.jpg', 1, 'Terrain à bâtir'),
                                                                             ((SELECT id FROM biens_immobiliers WHERE ref = 'SHI-IMM-005'), 'fictif-005-a.jpg', 1, 'Local commercial');

                                                                             -- ---------- Offres d'emploi publiées (2 fictives) ----------
                                                                             INSERT INTO offres_emploi
                                                                               (ref, intitule, description, profil, competences, lieu, contrat, remuneration, nombre_postes, date_publication, date_limite, statut)
                                                                               VALUES
                                                                                 ('SHI-EMP-001', 'Assistant(e) administratif(ve)',
                                                                                    'Gestion du courrier, accueil de la clientèle et suivi des dossiers administratifs.',
                                                                                       'Personne rigoureuse, organisée et à l\'aise avec l\'outil informatique.',
                                                                                          'Bureautique (Word, Excel), Accueil, Organisation',
                                                                                             'Cotonou', 'CDI', NULL, 1, '2026-12-01', '2026-12-31', 'publiee'),
                                                                                               ('SHI-EMP-002', 'Agent(e) de maintenance bâtiment',
                                                                                                  'Entretien et petites réparations dans un immeuble de bureaux.',
                                                                                                     'Autonome, méthodique, avec une expérience en maintenance technique.',
                                                                                                        'Plomberie de base, Électricité générale, Travail en équipe',
                                                                                                           'Abomey-Calavi', 'CDD 6 mois', '90 000 FCFA / mois', 1, '2026-12-05', '2026-12-20', 'publiee');

                                                                                                           -- ---------- Prestations internationales (3 fictives) ----------
                                                                                                           INSERT INTO services (ref, categorie_id, titre, description, illustration, ordre, publie) VALUES
                                                                                                             ('SRV-001', (SELECT id FROM categories WHERE nom = 'Accompagnement administratif' AND type = 'service'),
                                                                                                                'Assistance aux démarches de voyage',
                                                                                                                   'Accompagnement dans la constitution des dossiers et le suivi des démarches.',
                                                                                                                      'fictif-001.jpg', 1, 1),
                                                                                                                        ('SRV-002', (SELECT id FROM categories WHERE nom = 'Accompagnement administratif' AND type = 'service'),
                                                                                                                           'Accompagnement à l\'installation',
                                                                                                                              'Aide à l\'installation dans un nouveau pays : recherche de logement, premiers contacts locaux.',
                                                                                                                                 'fictif-002.jpg', 2, 1),
                                                                                                                                   ('SRV-003', (SELECT id FROM categories WHERE nom = 'Conseil et mise en relation' AND type = 'service'),
                                                                                                                                      'Mise en relation d\'affaires',
                                                                                                                                         'Identification et introduction de partenaires potentiels selon votre secteur.',
                                                                                                                                            'fictif-003.jpg', 1, 1);

                                                                                                                                            -- ---------- Contenus des pages ----------
                                                                                                                                            INSERT INTO contenus (cle, titre, texte, ordre, publie) VALUES
                                                                                                                                              ('presentation', NULL, 'SHILO Global International Service accompagne particuliers et entreprises dans leurs projets immobiliers, leurs recrutements et leurs démarches internationales. Notre engagement : la crédibilité, la transparence et un service de proximité.', 1, 1),
                                                                                                                                                ('histoire', NULL, 'Texte fictif sur l\'histoire de l\'entreprise, à remplacer par le contenu validé par SHILO.', 1, 1),
                                                                                                                                                  ('mission', NULL, 'Texte fictif sur la mission de l\'entreprise.', 1, 1),
                                                                                                                                                    ('vision', NULL, 'Texte fictif sur la vision de l\'entreprise.', 1, 1),
                                                                                                                                                      ('valeur', 'Crédibilité', 'Des informations fiables et des engagements tenus.', 1, 1),
                                                                                                                                                        ('valeur', 'Transparence', 'Un accompagnement clair à chaque étape.', 2, 1),
                                                                                                                                                          ('valeur', 'Proximité', 'Une écoute attentive de chaque client et candidat.', 3, 1),
                                                                                                                                                            ('engagement', NULL, 'Traiter chaque demande avec sérieux et dans les délais annoncés.', 1, 1),
                                                                                                                                                              ('engagement', NULL, 'Publier uniquement des annonces et offres vérifiées.', 2, 1),
                                                                                                                                                                ('engagement', NULL, 'Protéger les données personnelles de nos clients et candidats.', 3, 1);

                                                                                                                                                                -- ---------- Équipe (1 fictive) ----------
                                                                                                                                                                INSERT INTO equipe (nom, fonction, photo, bio, ordre, publie) VALUES
                                                                                                                                                                  ('Nom du dirigeant', 'Directeur général', 'equipe-exemple.jpg', 'Courte présentation à compléter.', 1, 1);
