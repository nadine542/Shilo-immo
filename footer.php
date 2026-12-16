<?php
// footer.php
// Pied de page commun. Ferme <main> ouvert dans includes/header.php.
// Variables attendues : $parametres, $navItems (défini dans header.php).
// Variable optionnelle : $pageJs = nom d'un fichier de assets/js/ à charger (sans l'extension).

declare(strict_types=1);
?>
  </main>

    <footer class="site-footer">
        <div class="container footer-grid">
              <div>
                      <img src="<?= e($parametres['logo']) ?>" alt="" width="40" height="40">
                              <p><?= e($parametres['site_nom']) ?></p>
                                    </div>
                                          <div>
                                                  <h4>Navigation</h4>
                                                          <ul>
                                                                    <?php foreach ($navItems as [$href, $libelle]): ?>
                                                                                <li><a href="<?= e($href) ?>"><?= e($libelle) ?></a></li>
                                                                                          <?php endforeach; ?>
                                                                                                  </ul>
                                                                                                        </div>
                                                                                                              <div>
                                                                                                                      <h4>Suivez-nous</h4>
                                                                                                                              <ul>
                                                                                                                                        <?php foreach ($parametres['reseaux'] as $nom => $url): ?>
                                                                                                                                                    <li><a href="<?= e($url) ?>" target="_blank" rel="noopener"><?= e($nom) ?></a></li>
                                                                                                                                                              <?php endforeach; ?>
                                                                                                                                                                      </ul>
                                                                                                                                                                            </div>
                                                                                                                                                                                </div>
                                                                                                                                                                                    <div class="footer-bottom">
                                                                                                                                                                                          <p>&copy; <?= date('Y') ?> <?= e($parametres['site_nom']) ?>. Tous droits réservés.</p>
                                                                                                                                                                                              </div>
                                                                                                                                                                                                </footer>

                                                                                                                                                                                                  <script>
                                                                                                                                                                                                      // Menu mobile
                                                                                                                                                                                                          const toggle = document.querySelector('.menu-toggle');
                                                                                                                                                                                                              const menu = document.getElementById('menu');
                                                                                                                                                                                                                  toggle.addEventListener('click', () => {
                                                                                                                                                                                                                        const open = menu.classList.toggle('open');
                                                                                                                                                                                                                              toggle.setAttribute('aria-expanded', open);
                                                                                                                                                                                                                                  });
                                                                                                                                                                                                                                    </script>
                                                                                                                                                                                                                                      <?php if (!empty($pageJs)): ?>
                                                                                                                                                                                                                                          <script src="<?= e($pageJs) ?>.js" ; defer></script>
                                                                                                                                                                                                                                            <?php endif; ?>
                                                                                                                                                                                                                                            </body>
                                                                                                                                                                                                                                            </html>
                                                                                                                                                                                                                                            