<?php
// parametres.php
// Charge les paramètres généraux depuis la table `parametres` (paires clé / valeur).
// Les réseaux sociaux sont stockés sous forme de lignes `reseau_<nom>` (ex. reseau_facebook)
// et regroupés dans le tableau 'reseaux' (nom affiché => URL). Les lignes vides sont ignorées.

declare(strict_types=1);

function parametres_charger(PDO $pdo): array
{
    $brut = $pdo->query('SELECT cle, valeur FROM parametres')->fetchAll(PDO::FETCH_KEY_PAIR);

        $reseaux = [];
            foreach ($brut as $cle => $valeur) {
                    if (str_starts_with($cle, 'reseau_') && is_string($valeur) && trim($valeur) !== '') {
                                $nom = ucfirst(substr($cle, strlen('reseau_')));
                                            $reseaux[$nom] = trim($valeur);
                                                    }
                                                        }

                                                            return [
                                                                    'site_nom'      => $brut['site_nom']      ?? 'SHILO Global International Service',
                                                                            'whatsapp'      => preg_replace('/\D/', '', $brut['whatsapp'] ?? ''),
                                                                                    'telephone'     => $brut['telephone']     ?? '',
                                                                                            'email_contact' => $brut['email_contact'] ?? '',
                                                                                                    'adresse'       => $brut['adresse']       ?? '',
                                                                                                            'carte'         => $brut['carte']         ?? '',
                                                                                                                    'logo'          => $brut['logo']          ?? 'logo-shilo.png',
                                                                                                                            'reseaux'       => $reseaux,
                                                                                                                                ];
                                                                                                                                }
                                                                                                                                