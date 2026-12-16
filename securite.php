<?php
// securite.php
// Outils communs aux formulaires : jeton CSRF et messages flash (erreurs et confirmations).
// À inclure après session_start().

declare(strict_types=1);

/**
 * Renvoie le jeton CSRF de la session, en le créant si nécessaire.
  * À placer dans un champ caché : <input type="hidden" name="csrf_token" value="...">
   */
   function csrf_token(): string
   {
       if (empty($_SESSION['csrf_token'])) {
               $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                   }
                       return $_SESSION['csrf_token'];
                       }

                       /**
                        * Vérifie le jeton CSRF reçu en POST. Renvoie false si le jeton est absent ou invalide.
                         * Le jeton est supprimé après vérification : il ne sert qu'une fois.
                          */
                          function csrf_verifier(?string $recu): bool
                          {
                              $attendu = $_SESSION['csrf_token'] ?? '';
                                  unset($_SESSION['csrf_token']);
                                      return $attendu !== '' && is_string($recu) && hash_equals($attendu, $recu);
                                      }

                                      /**
                                       * Enregistre un message flash (erreurs ou saisie) pour la prochaine page affichée.
                                        */
                                        function flash_definir(string $cle, mixed $valeur): void
                                        {
                                            $_SESSION['flash'][$cle] = $valeur;
                                            }

                                            /**
                                             * Lit puis supprime un message flash. Renvoie $defaut si absent.
                                              */
                                              function flash_lire(string $cle, mixed $defaut = null): mixed
                                              {
                                                  $valeur = $_SESSION['flash'][$cle] ?? $defaut;
                                                      unset($_SESSION['flash'][$cle]);
                                                          return $valeur;
                                                          }

                                                          /**
                                                           * Échappe une valeur pour l'affichage HTML.
                                                            */
                                                            function e(?string $valeur): string
                                                            {
                                                                return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
                                                                }
                                                                