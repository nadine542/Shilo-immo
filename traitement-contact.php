<?php
// traitement-contact.php
// Reçoit le formulaire de la page Contact, valide les données côté serveur,
// vérifie le jeton CSRF, enregistre le message dans `messages_contact` (requête préparée PDO)
// puis redirige vers la page Contact avec un message de confirmation.

declare(strict_types=1);

session_start();
require_once __DIR__ . '/db.php';   // fournit $pdo (PDO configuré avec ERRMODE_EXCEPTION)

// 1. N'accepter que la méthode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
        header('Allow: POST');
            exit('Méthode non autorisée.');
            }

            // 2. Vérification du jeton CSRF
            $csrfAttendu = $_SESSION['csrf_token'] ?? '';
            $csrfRecu    = $_POST['csrf_token'] ?? '';
            if ($csrfAttendu === '' || !hash_equals($csrfAttendu, $csrfRecu)) {
                http_response_code(403);
                    exit('Requête refusée : jeton de sécurité invalide. Rechargez la page et réessayez.');
                    }
                    // Le jeton est renouvelé après chaque envoi réussi
                    unset($_SESSION['csrf_token']);

                    // 3. Champ piège anti-robots (invisible pour les humains, rempli par les robots)
                    if (!empty($_POST['website'] ?? '')) {
                        // On fait semblant de réussir pour ne pas renseigner le robot
                            header('Location: contact.php?envoi=ok');
                                exit;
                                }

                                // 4. Lecture et nettoyage des données
                                $nom       = trim($_POST['nom'] ?? '');
                                $email     = trim($_POST['email'] ?? '');
                                $telephone = trim($_POST['telephone'] ?? '');
                                $objet     = trim($_POST['objet'] ?? '');
                                $message   = trim($_POST['message'] ?? '');
                                $serviceRef = trim($_POST['service_ref'] ?? '');

                                // 5. Validation côté serveur
                                $erreurs = [];

                                if ($nom === '' || mb_strlen($nom) > 120) {
                                    $erreurs[] = 'Le nom est obligatoire (120 caractères maximum).';
                                    }

                                    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
                                        $erreurs[] = 'Une adresse e-mail valide est obligatoire.';
                                        }

                                        if ($telephone !== '' && !preg_match('/^\+?[0-9 ()\-.]{6,25}$/', $telephone)) {
                                            $erreurs[] = 'Le numéro de téléphone n\'est pas valide.';
                                            }

                                            $objetsAutorises = [
                                                'Demande d\'information',
                                                    'Immobilier',
                                                        'Placement du personnel',
                                                            'Services internationaux',
                                                                'Autre',
                                                                ];
                                                                if (!in_array($objet, $objetsAutorises, true)) {
                                                                    $erreurs[] = 'L\'objet choisi n\'est pas valide.';
                                                                    }

                                                                    if ($message === '' || mb_strlen($message) < 10 || mb_strlen($message) > 5000) {
                                                                        $erreurs[] = 'Le message doit contenir entre 10 et 5000 caractères.';
                                                                        }

                                                                        // Référence de service : uniquement lettres, chiffres et tirets (ex. SRV-001)
                                                                        if ($serviceRef !== '' && !preg_match('/^[A-Z0-9\-]{3,20}$/', $serviceRef)) {
                                                                            $serviceRef = '';
                                                                            }

                                                                            // 6. En cas d'erreur, on renvoie l'utilisateur vers le formulaire avec les messages
                                                                            if (!empty($erreurs)) {
                                                                                $_SESSION['contact_erreurs'] = $erreurs;
                                                                                    $_SESSION['contact_saisie']  = ['nom' => $nom, 'email' => $email, 'telephone' => $telephone, 'objet' => $objet, 'message' => $message];
                                                                                        header('Location: contact.php?envoi=erreur');
                                                                                            exit;
                                                                                            }

                                                                                            // 7. Enregistrement en base avec une requête préparée
                                                                                            try {
                                                                                                $stmt = $pdo->prepare(
                                                                                                        'INSERT INTO messages_contact
                                                                                                                    (nom, email, telephone, objet, message, reference_service, adresse_ip, date_envoi)
                                                                                                                             VALUES
                                                                                                                                         (:nom, :email, :telephone, :objet, :message, :reference_service, :ip, NOW())'
                                                                                                                                             );

                                                                                                                                                 $stmt->execute([
                                                                                                                                                         ':nom'               => mb_substr($nom, 0, 120),
                                                                                                                                                                 ':email'             => mb_substr($email, 0, 190),
                                                                                                                                                                         ':telephone'         => $telephone !== '' ? mb_substr($telephone, 0, 25) : null,
                                                                                                                                                                                 ':objet'             => $objet,
                                                                                                                                                                                         ':message'           => $message,
                                                                                                                                                                                                 ':reference_service' => $serviceRef !== '' ? $serviceRef : null,
                                                                                                                                                                                                         ':ip'                => $_SERVER['REMOTE_ADDR'] ?? null,
                                                                                                                                                                                                             ]);

                                                                                                                                                                                                                 // Journal des opérations (table historique_actions)
                                                                                                                                                                                                                     $journal = $pdo->prepare(
                                                                                                                                                                                                                             'INSERT INTO historique_actions (type_action, description, date_action)
                                                                                                                                                                                                                                      VALUES (:type, :description, NOW())'
                                                                                                                                                                                                                                          );
                                                                                                                                                                                                                                              $journal->execute([
                                                                                                                                                                                                                                                      ':type'        => 'contact_recu',
                                                                                                                                                                                                                                                              ':description' => 'Nouveau message de contact : ' . $objet,
                                                                                                                                                                                                                                                                  ]);
                                                                                                                                                                                                                                                                  } catch (PDOException $e) {
                                                                                                                                                                                                                                                                      // On journalise l'erreur côté serveur sans l'afficher à l'utilisateur
                                                                                                                                                                                                                                                                          error_log('[traitement-contact] ' . $e->getMessage());
                                                                                                                                                                                                                                                                              $_SESSION['contact_erreurs'] = ['Une erreur technique est survenue. Veuillez réessayer dans quelques instants.'];
                                                                                                                                                                                                                                                                                  $_SESSION['contact_saisie']  = ['nom' => $nom, 'email' => $email, 'telephone' => $telephone, 'objet' => $objet, 'message' => $message];
                                                                                                                                                                                                                                                                                      header('Location: contact.php?envoi=erreur');
                                                                                                                                                                                                                                                                                          exit;
                                                                                                                                                                                                                                                                                          }

                                                                                                                                                                                                                                                                                          // 8. Succès : on vide la saisie et on redirige avec confirmation
                                                                                                                                                                                                                                                                                          unset($_SESSION['contact_saisie'], $_SESSION['contact_erreurs']);
                                                                                                                                                                                                                                                                                          header('Location: contact.php?envoi=ok');
                                                                                                                                                                                                                                                                                          exit;
                                                                                                                                                                                                                                                                                          