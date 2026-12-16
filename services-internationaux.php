<?php
// services-internationaux.php : prestations publiées, regroupées par catégorie (tables services et categories)
declare(strict_types=1);

session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/securite.php';
require_once __DIR__ . '/parametres.php';
require_once __DIR__ . '/donnees.php';

$parametres = parametres_charger($pdo);
$categories = services_par_categorie($pdo);

$pageTitle  = 'Services internationaux – ' . $parametres['site_nom'];
$pageDesc   = 'Prestations internationales proposées par SHILO Global International Service.';
$pageActive = 'services';
require __DIR__ . '/header.php';
?>

    <section class="page-hero">
          <div class="container">
                  <h1>Services internationaux</h1>
                          <p class="page-hero-sub">Des prestations pour accompagner vos projets au-delà des frontières</p>
                                </div>
                                    </section>

                                        <section class="section container">
                                              <h2 class="section-title">Notre approche</h2>
                                                    <p class="section-text">
                                                            SHILO accompagne les particuliers et les entreprises dans leurs projets internationaux.
                                                                    Chaque demande est étudiée avec attention pour vous proposer la prestation la mieux adaptée.
                                                                          </p>
                                                                              </section>

                                                                                  <?php if (!$categories): ?>
                                                                                        <section class="section container">
                                                                                                <p class="section-text">Les prestations seront présentées ici prochainement.</p>
                                                                                                      </section>
                                                                                                          <?php endif; ?>

                                                                                                              <?php foreach ($categories as $categorie): ?>
                                                                                                                    <section class="section section-alt">
                                                                                                                            <div class="container">
                                                                                                                                      <h2 class="section-title"><?= e($categorie['nom']) ?></h2>
                                                                                                                                                <div class="grid grid-2">
                                                                                                                                                            <?php foreach ($categorie['services'] as $service): ?>
                                                                                                                                                                          <article class="card service-card">
                                                                                                                                                                                          <?php if (!empty($service['illustration'])): ?>
                                                                                                                                                                                                            <img src="<?= e($service['illustration']) ?>" alt="Illustration : <?= e($service['titre']) ?>" loading="lazy">
                                                                                                                                                                                                                            <?php endif; ?>
                                                                                                                                                                                                                                            <div class="service-body">
                                                                                                                                                                                                                                                              <p class="property-ref">Réf. <?= e($service['ref']) ?></p>
                                                                                                                                                                                                                                                                                <h3><?= e($service['titre']) ?></h3>
                                                                                                                                                                                                                                                                                                  <p><?= e($service['description'] ?? '') ?></p>
                                                                                                                                                                                                                                                                                                                    <a href="contact.php?service=<?= e($service['ref']) ?>" class="btn btn-small">Demander des informations</a>
                                                                                                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                                                                                                                  </article>
                                                                                                                                                                                                                                                                                                                                                              <?php endforeach; ?>
                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                                                                      </section>
                                                                                                                                                                                                                                                                                                                                                                                          <?php endforeach; ?>

                                                                                                                                                                                                                                                                                                                                                                                              <section class="cta-banner">
                                                                                                                                                                                                                                                                                                                                                                                                    <div class="container">
                                                                                                                                                                                                                                                                                                                                                                                                            <h2>Votre projet nécessite une prestation sur mesure ?</h2>
                                                                                                                                                                                                                                                                                                                                                                                                                    <a href="contact.php" class="btn btn-gold">Parlons de votre projet</a>
                                                                                                                                                                                                                                                                                                                                                                                                                          </div>
                                                                                                                                                                                                                                                                                                                                                                                                                              </section>

                                                                                                                                                                                                                                                                                                                                                                                                                              <?php require __DIR__ . '/footer.php'; ?>
                                                                                                                                                                                                                                                                                                                                                                                                                              