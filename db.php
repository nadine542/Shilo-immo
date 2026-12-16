<?php
// db.php
// Crée la connexion PDO à MySQL. Les identifiants sont lus dans config/config.php,
// placé HORS du dossier public (il ne doit jamais être accessible depuis le navigateur).

declare(strict_types=1);

$configPath = dirname(__DIR__) . '/config.php';
if (!is_file($configPath)) {
    error_log('[db] Fichier de configuration introuvable : ' . $configPath);
        http_response_code(500);
            exit('Le site est temporairement indisponible.');
            }

            /** @var array{host:string,name:string,user:string,pass:string,charset?:string} $config */
            $config = require $configPath;

            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                    $config['host'],
                        $config['name'],
                            $config['charset'] ?? 'utf8mb4'
                            );

                            try {
                                $pdo = new PDO($dsn, $config['user'], $config['pass'], [
                                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // erreurs sous forme d'exceptions
                                                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // tableaux associatifs par défaut
                                                        PDO::ATTR_EMULATE_PREPARES   => false,                  // vraies requêtes préparées (anti-injection)
                                                            ]);
                                                            } catch (PDOException $e) {
                                                                // On journalise sans exposer les identifiants ni le détail technique au visiteur
                                                                    error_log('[db] Connexion impossible : ' . $e->getMessage());
                                                                        http_response_code(500);
                                                                            exit('Le site est temporairement indisponible.');
                                                                            }
                                                                            