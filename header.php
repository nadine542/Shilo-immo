<?php
// header.php
// En-tête commun : ouvre le document HTML et la navigation. Ferme dans includes/footer.php.
// Variables attendues : $parametres (parametres_charger), $pageTitle, $pageDesc, $pageActive.

declare(strict_types=1);

require_once __DIR__ . '/securite.php';

$pageTitle  = $pageTitle  ?? $parametres['site_nom'];
$pageDesc   = $pageDesc   ?? 'Immobilier, placement de personnel et services internationaux.';
$pageActive = $pageActive ?? '';

$navItems = [
    'accueil'  => ['index.php', 'Accueil'],
        'a-propos' => ['a-propos.php', 'À propos'],
            'immobilier' => ['immobilier.php', 'Immobilier'],
                'placement'  => ['placement.php', 'Placement du personnel'],
                    'services'   => ['services-internationaux.php', 'Services internationaux'],
                        'contact'    => ['contact.php', 'Contact'],
                        ];
                        ?>
                        <!DOCTYPE html>
                        <html lang="fr">
                        <head>
                          <meta charset="UTF-8">
                            <meta name="viewport" content="width=device-width, initial-scale=1.0">
                              <meta name="description" content="<?= e($pageDesc) ?>">
                                <title><?= e($pageTitle) ?></title>
                                  <link rel="stylesheet" href="style.css">
                                  </head>
                                  <body>

                                    <header class="site-header">
                                        <nav class="navbar container">
                                              <a href="index.php" class="logo">
                                                      <img src="<?= e($parametres['logo']) ?>" alt="Logo <?= e($parametres['site_nom']) ?>" width="48" height="48">
                                                              <span>SHILO</span>
                                                                    </a>

                                                                          <button class="menu-toggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="menu">
                                                                                  <span></span><span></span><span></span>
                                                                                        </button>

                                                                                              <ul class="nav-links" id="menu">
                                                                                                      <?php foreach ($navItems as $cle => [$href, $libelle]): ?>
                                                                                                                <li><a href="<?= e($href) ?>"<?= $cle === $pageActive ? ' class="active" aria-current="page"' : '' ?>><?= e($libelle) ?></a></li>
                                                                                                                        <?php endforeach; ?>
                                                                                                                              </ul>
                                                                                                                                  </nav>
                                                                                                                                    </header>

                                                                                                                                      <main>
                                                                                                                                      