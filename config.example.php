<?php
// config.example.php
// MODÈLE de configuration. Copier ce fichier en config/config.php puis renseigner les vraies valeurs.
// config.php ne doit JAMAIS être versionné (ajouter au .gitignore) ni accessible depuis le navigateur.

return [
    // Connexion MySQL
        'host'    => 'localhost',
            'name'    => 'shilo_db',
                'user'    => 'shilo_user',
                    'pass'    => 'CHANGER_CE_MOT_DE_PASSE',
                        'charset' => 'utf8mb4',

                            // Coordonnées publiques (reprises par défaut si la table parametres est vide)
                                'site_nom'       => 'SHILO Global International Service',
                                    'whatsapp'       => '22900000000',
                                        'email_contact'  => 'contact@exemple.com',

                                            // Environnement : 'production' masque les erreurs techniques au visiteur
                                                'env'    => 'development',
                                                    'debug'  => false,
                                                    ];
