<?php
// config.php : valeurs réelles de connexion. NE PAS partager ce fichier ni le publier.
// À remplir avec les informations fournies par Cloudpen (section base de données).

return [
    // Connexion MySQL (fournie par Cloudpen)
        'host'    => 'REMPLACER_PAR_L_HOTE',
            'name'    => 'REMPLACER_PAR_LE_NOM_DE_LA_BASE',
                'user'    => 'REMPLACER_PAR_L_UTILISATEUR',
                    'pass'    => 'REMPLACER_PAR_LE_MOT_DE_PASSE',
                        'charset' => 'utf8mb4',

                            // Coordonnées publiques (utilisées si la table parametres est vide)
                                'site_nom'      => 'SHILO Global International Service',
                                    'whatsapp'      => '22900000000',
                                        'email_contact' => 'contact@exemple.com',

                                            // 'production' masque les erreurs techniques au visiteur
                                                'env'   => 'development',
                                                    'debug' => false,
                                                    ];
                                                    