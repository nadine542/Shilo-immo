/*placement.js : candidatures via WhatsApp (aucune donnée n'est envoyée au serveur) */
(function () {
  'use strict';

    // Pré-sélection de l'offre quand on clique sur « Postuler via WhatsApp »
      document.querySelectorAll('[data-offre]').forEach(function (btn) {
          btn.addEventListener('click', function () {
                var select = document.getElementById('cand_offre');
                      if (select) {
                              select.value = btn.dataset.offre;
                                    }
                                        });
                                          });

                                            var form = document.getElementById('form-candidature');
                                              if (!form) {
                                                  return;
                                                    }
                                                      var statut = document.getElementById('cand-status');
                                                        var numero = form.dataset.whatsapp;

                                                          form.addEventListener('submit', function (event) {
                                                              event.preventDefault();
                                                                  if (!form.reportValidity()) {
                                                                        return;
                                                                            }

                                                                                var data = new FormData(form);
                                                                                    var select = document.getElementById('cand_offre');
                                                                                        var intitule = select.options[select.selectedIndex].text;

                                                                                            var lignes = [
                                                                                                  'Bonjour SHILO, je souhaite postuler.',
                                                                                                        '',
                                                                                                              'Référence de l\'offre : ' + data.get('offre'),
                                                                                                                    'Intitulé : ' + intitule,
                                                                                                                          '',
                                                                                                                                'Nom et prénom : ' + data.get('nom'),
                                                                                                                                      'Téléphone : ' + data.get('telephone'),
                                                                                                                                            'E-mail : ' + (data.get('email') || 'non renseigné'),
                                                                                                                                                  'Niveau d\'études : ' + (data.get('niveau_etudes') || 'non renseigné'),
                                                                                                                                                        'Expérience : ' + (data.get('experience') || 'non renseignée'),
                                                                                                                                                              '',
                                                                                                                                                                    'Message : ' + (data.get('message') || '—')
                                                                                                                                                                        ];

                                                                                                                                                                            var url = 'https://wa.me/' + numero + '?text=' + encodeURIComponent(lignes.join('\n'));
                                                                                                                                                                                window.open(url, '_blank', 'noopener');

                                                                                                                                                                                    statut.textContent = 'WhatsApp s\'ouvre avec votre message. Votre candidature n\'est transmise qu\'une fois ce message envoyé.';
                                                                                                                                                                                      });
                                                                                                                                                                                      })();
                                                                                                                                                                                      