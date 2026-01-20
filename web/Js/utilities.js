/**
 * UTILITIES.JS - Système AJAX centralisé pour CERICar
 * 
 * Fonctionnalités:
 * - Gestion des requêtes AJAX
 * - Système de notifications unifié
 * - Gestion des boutons (disable/enable)
 * - Gestion des erreurs de validation
 * - Navigation AJAX automatique
 */

// ============================================================================
// 1. SYSTÈME DE NOTIFICATIONS
// ============================================================================

/**
 * Affiche une notification toast
 * @param {string} message - Message à afficher
 * @param {string} type - Type: success, danger, warning, info
 * @param {number} duration - Durée en ms (défaut: 5000)
 */
function showNotification(message, type, duration) {
    type = type || 'info';
    duration = duration || 5000;
    
    // Supprimer les anciennes notifications
    $('.app-notification').remove();
    
    // Icône selon le type
    const icons = {
        success: '<i class="fas fa-check-circle"></i>',
        danger: '<i class="fas fa-exclamation-circle"></i>',
        warning: '<i class="fas fa-exclamation-triangle"></i>',
        info: '<i class="fas fa-info-circle"></i>'
    };
    
    const icon = icons[type] || icons.info;
    
    // Créer la notification
    const $notification = $(`
        <div class="alert alert-${type} alert-dismissible fade show app-notification shadow-lg" 
             style="position: fixed; top: 80px; right: 20px; z-index: 9999; min-width: 320px; max-width: 500px;">
            <div class="d-flex align-items-start">
                <div class="me-3 fs-4">${icon}</div>
                <div class="flex-grow-1">${message}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    `);
    
    // Ajouter au DOM
    $('body').append($notification);
    
    // Auto-dismiss
    setTimeout(function() {
        $notification.fadeOut(400, function() {
            $(this).remove();
        });
    }, duration);
}

// ============================================================================
// 2. GESTION DES BOUTONS
// ============================================================================

/**
 * Désactive un bouton et change son texte
 * @param {jQuery} $button - Bouton jQuery
 * @param {string} text - Nouveau texte (défaut: "Chargement...")
 */
function disableButton($button, text) {
    text = text || 'Chargement...';
    
    // Sauvegarder le texte original
    if (!$button.data('original-text')) {
        $button.data('original-text', $button.html());
    }
    
    // Désactiver et changer le texte
    $button.prop('disabled', true)
           .html('<i class="fas fa-spinner fa-spin me-2"></i>' + text);
}

/**
 * Réactive un bouton et restaure son texte original
 * @param {jQuery} $button - Bouton jQuery
 */
function enableButton($button) {
    const originalText = $button.data('original-text');
    
    $button.prop('disabled', false)
           .html(originalText || 'Soumettre');
}

// ============================================================================
// 3. GESTION DES ERREURS DE VALIDATION
// ============================================================================

/**
 * Efface toutes les erreurs de validation d'un formulaire
 * @param {jQuery} $form - Formulaire jQuery (optionnel)
 */
function clearValidationErrors($form) {
    $form = $form || $('form');
    
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.invalid-feedback').remove();
}

/**
 * Affiche les erreurs de validation sur les champs
 * @param {Object} errors - Objet {fieldName: errorMessage}
 * @param {string} modelPrefix - Préfixe du modèle (ex: "loginform")
 */
function showValidationErrors(errors, modelPrefix) {
    modelPrefix = modelPrefix || '';
    
    $.each(errors, function(field, messages) {
        // Construire le sélecteur du champ
        let fieldId = field;
        if (modelPrefix) {
            fieldId = modelPrefix + '-' + field;
        }
        
        const $field = $('#' + fieldId);
        
        if (!$field.length) {
            console.warn('Champ non trouvé:', fieldId);
            return;
        }
        
        // Marquer comme invalide
        $field.addClass('is-invalid');
        
        // Préparer le message
        let errorText = Array.isArray(messages) ? messages[0] : messages;
        
        // Ajouter le message d'erreur
        if (!$field.next('.invalid-feedback').length) {
            $field.after('<div class="invalid-feedback"></div>');
        }
        $field.next('.invalid-feedback').text(errorText).show();
    });
}

// ============================================================================
// 4. REQUÊTES AJAX
// ============================================================================

/**
 * Envoie une requête AJAX standardisée
 * @param {Object} options - Options de la requête
 */
function sendAjaxRequest(options) {
    const defaults = {
        type: 'POST',
        dataType: 'json',
        beforeSend: function() {
            // Callback optionnel
            if (options.beforeSend) {
                options.beforeSend();
            }
        },
        success: function(response) {
            console.log('Réponse AJAX:', response);
            
            if (options.success) {
                options.success(response);
            }
        },
        error: function(xhr, status, error) {
            console.error('Erreur AJAX:', status, error);
            
            let message = 'Erreur de connexion au serveur';
            
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            } else if (xhr.status === 0) {
                message = 'Pas de connexion internet';
            } else if (xhr.status === 403) {
                message = 'Accès refusé';
            } else if (xhr.status === 404) {
                message = 'Page non trouvée';
            } else if (xhr.status === 500) {
                message = 'Erreur serveur (500)';
            }
            
            showNotification(message, 'danger');
            
            if (options.error) {
                options.error(xhr, status, error);
            }
        },
        complete: function() {
            if (options.complete) {
                options.complete();
            }
        }
    };
    
    // Fusionner les options
    const settings = $.extend({}, defaults, options);
    
    // Envoyer la requête
    $.ajax(settings);
}

// ============================================================================
// 5. NAVIGATION AJAX
// ============================================================================

/**
 * Charge une page via AJAX
 * @param {string} url - URL à charger
 * @param {jQuery} $activeLink - Lien actif (optionnel)
 */
function loadPageAjax(url, $activeLink) {
    
    // Afficher le loader
    $('#page-loader').fadeIn(200);
    
    // Mettre à jour la navigation active
    if ($activeLink) {
        $('.nav-link').removeClass('active');
        $activeLink.addClass('active');
    }
    
    $.ajax({
        url: url,
        type: 'GET',
        dataType: 'html',
        success: function(response) {
            const $response = $(response);
            
            // Extraire le contenu
            let newContent = $response.find('#page-content').html();
            const newTitle = $response.filter('title').text();
            
            if (!newContent) {
                newContent = $response.find('main').html() || response;
            }
            
            // Mettre à jour le contenu avec animation
            $('#page-content').fadeOut(200, function() {
                $(this).html(newContent).fadeIn(200);
                
                // Mettre à jour le titre
                document.title = newTitle || 'CERICar';
                
                // Réinitialiser les scripts
                initPageScripts();
                
                // Cacher le loader
                $('#page-loader').fadeOut(200);
            });
            
            // Scroll vers le haut
            $('html, body').animate({ scrollTop: 0 }, 300);
        },
        error: function(xhr, status, error) {
            $('#page-loader').fadeOut(200);
            showNotification('Erreur lors du chargement de la page', 'danger');
            console.error('Erreur AJAX:', error);
            
            // Fallback : rechargement normal
            window.location.href = url;
        }
    });
}

/**
 * Réinitialise les scripts après chargement AJAX
 */
function initPageScripts() {
    console.log('Réinitialisation des scripts...');
    
    // Nettoyer les anciens gestionnaires
    $(document).off('submit', 'form');
    $(document).off('click', '.btn-reserver');
    $(document).off('click', '.btn-reserver-correspondance');
    $(document).off('click', '.btn-supprimer');
    
    // Recharger les scripts spécifiques selon la page
    const pathname = window.location.pathname;
    
    if (pathname.includes('/recherche')) {
        initRechercheForm();
    } else if (pathname.includes('/inscription')) {
        initInscriptionForm();
    } else if (pathname.includes('/connexion')) {
        initConnexionForm();
    } else if (pathname.includes('/proposer-voyage')) {
        initProposerVoyageForm();
    }
    
    // Réinitialiser les boutons de réservation (toujours)
    initReservations();
}

// ============================================================================
// 6. INITIALISATION
// ============================================================================

$(document).ready(function() {
    console.log('Utilities.js chargé');
    
    // Intercepter les liens AJAX
    $(document).on('click', 'a.ajax-link', function(e) {
        e.preventDefault();
        
        const $link = $(this);
        const url = $link.attr('href');
        
        // Ne pas recharger si déjà sur la même page
        if (window.location.pathname === new URL(url, window.location.origin).pathname) {
            return false;
        }
        
        // Charger la page
        loadPageAjax(url, $link);
        
        // Mettre à jour l'historique
        history.pushState({ url: url }, '', url);
        
        return false;
    });
    
    // Gestion du bouton retour/avant
    $(window).on('popstate', function(event) {
        if (event.originalEvent.state && event.originalEvent.state.url) {
            loadPageAjax(event.originalEvent.state.url);
        }
    });
    
    // Marquer le lien actif au chargement
    const currentPath = window.location.pathname;
    $('.nav-link').each(function() {
        const linkHref = $(this).attr('href');
        if (linkHref && currentPath === linkHref) {
            $(this).addClass('active');
        }
    });
    
    // Nettoyer les erreurs quand l'utilisateur tape
    $(document).on('input change', '.form-control', function() {
        $(this).removeClass('is-invalid');
        $(this).next('.invalid-feedback').remove();
    });
});

// ============================================================================
// 7. FONCTIONS D'INITIALISATION DES FORMULAIRES
// ============================================================================

function initInscriptionForm() {
    const $form = $('#inscription-form');
    if (!$form.length) return;
    
    $form.off('submit').on('submit', function(e) {
        e.preventDefault();
        
        const $btn = $(this).find('button[type="submit"]');
        disableButton($btn, 'Inscription...');
        clearValidationErrors($form);
        
        sendAjaxRequest({
            url: $(this).attr('action'),
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function(response) {
                enableButton($btn);
                
                if (response.success) {
                    showNotification(response.message, 'success');
                    setTimeout(function() {
                        window.location.href = response.data.redirectUrl;
                    }, 1500);
                } else {
                    showNotification(response.message, 'danger');
                    if (response.data && response.data.errors) {
                        showValidationErrors(response.data.errors, 'internaute');
                    }
                }
            },
            error: function() {
                enableButton($btn);
            }
        });
    });
}

function initConnexionForm() {
    const $form = $('#connexion-form');
    if (!$form.length) return;
    
    $form.off('submit').on('submit', function(e) {
        e.preventDefault();
        
        const $btn = $(this).find('button[type="submit"]');
        disableButton($btn, 'Connexion...');
        clearValidationErrors($form);
        
        sendAjaxRequest({
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(response) {
                enableButton($btn);
                
                if (response.success) {
                    showNotification(response.message, 'success');
                    setTimeout(function() {
                        window.location.href = response.data.redirectUrl;
                    }, 1000);
                } else {
                    showNotification(response.message, 'danger');
                    if (response.data && response.data.errors) {
                        showValidationErrors(response.data.errors, 'loginform');
                    }
                }
            },
            error: function() {
                enableButton($btn);
            }
        });
    });
}

function initRechercheForm() {
    const $form = $('#form-recherche');
    if (!$form.length) return;
    
    $form.off('submit').on('submit', function(e) {
        e.preventDefault();
        
        const $btn = $(this).find('button[type="submit"]');
        const $resultats = $('#resultats');
        
        disableButton($btn, 'Recherche...');
        $resultats.html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x"></i></div>');
        
        sendAjaxRequest({
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(response) {
                enableButton($btn);
                
                if (response.success && response.data && response.data.html) {
                    $resultats.html(response.data.html);
                    showNotification(response.message, response.notification.type);
                    
                    // Scroll vers les résultats
                    $('html, body').animate({
                        scrollTop: $resultats.offset().top - 100
                    }, 500);
                } else {
                    $resultats.html('<div class="alert alert-warning">' + response.message + '</div>');
                    showNotification(response.message, 'warning');
                }
            },
            error: function() {
                enableButton($btn);
                $resultats.html('<div class="alert alert-danger">Erreur de connexion</div>');
            }
        });
    });
}

function initProposerVoyageForm() {
    const $form = $('#proposer-voyage-form');
    if (!$form.length) return;
    
    $form.off('submit').on('submit', function(e) {
        e.preventDefault();
        
        const $btn = $(this).find('button[type="submit"]');
        disableButton($btn, 'Création...');
        clearValidationErrors($form);
        
        sendAjaxRequest({
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(response) {
                enableButton($btn);
                
                if (response.success) {
                    showNotification(response.message, 'success', 3000);
                    
                    // Réinitialiser le formulaire
                    $form[0].reset();
                    
                    // Optionnel : Réinitialiser les selects
                    $form.find('select').val('');
                    
                    // Optionnel : Vider les champs texte
                    $form.find('input[type="text"], input[type="number"], textarea').val('');
                    
                } else {
                    showNotification(response.message, 'danger', 5000);
                    if (response.data && response.data.errors) {
                        showValidationErrors(response.data.errors, 'voyageform');
                    }
                }
            },
            error: function() {
                enableButton($btn);
                showNotification('Erreur de connexion au serveur', 'danger');
            }
        });
    });
}

function initReservations() {
    // Bouton réservation directe
    $(document).off('click', '.btn-reserver').on('click', '.btn-reserver', function(e) {
        e.preventDefault();
        
        const $btn = $(this);
        const voyageId = $btn.data('voyage-id');
        const nbPlaces = $btn.data('nb-places') || 1;
        
        if (!voyageId) return;
        if (!confirm('Confirmer la réservation de ' + nbPlaces + ' place(s) ?')) return;
        
        disableButton($btn, 'Réservation...');
        
        sendAjaxRequest({
            url: '../site/reserver',
            data: {
                'ReservationForm[voyage_id]': voyageId,
                'ReservationForm[nb_places]': nbPlaces
            },
            success: function(response) {
                if (response.success) {
                    showNotification(response.message, 'success');
                    setTimeout(function() {
                        window.location.href = '../site/profil';
                    }, 2000);
                } else {
                    enableButton($btn);
                    showNotification(response.message, 'danger');
                }
            },
            error: function() {
                enableButton($btn);
            }
        });
    });
    
    // Bouton réservation avec correspondance
    $(document).off('click', '.btn-reserver-correspondance').on('click', '.btn-reserver-correspondance', function(e) {
        e.preventDefault();
        
        const $btn = $(this);
        const voyageIdsData = $btn.data('voyage-ids');
        const nbPlaces = $btn.data('nb-places') || 1;
        
        let voyageIds = [];
        
        if (Array.isArray(voyageIdsData)) {
            voyageIds = voyageIdsData;
        } else if (typeof voyageIdsData === 'string') {
            try {
                voyageIds = JSON.parse(voyageIdsData);
            } catch (e) {
                showNotification('Format des données invalide', 'danger');
                return;
            }
        }
        
        if (voyageIds.length < 2) {
            showNotification('Il faut au moins 2 voyages pour une correspondance', 'danger');
            return;
        }
        
        const nbCorrespondances = voyageIds.length - 1;
        const message = nbCorrespondances === 1 
            ? 'Confirmer la réservation avec 1 correspondance ?'
            : 'Confirmer la réservation avec ' + nbCorrespondances + ' correspondances ?';
        
        if (!confirm(message)) return;
        
        disableButton($btn, 'Réservation...');
        
        const formData = new FormData();
        formData.append('ReservationForm[voyage_ids]', JSON.stringify(voyageIds));
        formData.append('ReservationForm[nb_places]', nbPlaces);
        
        sendAjaxRequest({
            url: '../site/reserver-correspondance',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showNotification(response.message, 'success');
                    setTimeout(function() {
                        window.location.href = '../site/profil';
                    }, 2000);
                } else {
                    enableButton($btn);
                    showNotification(response.message, 'danger');
                }
            },
            error: function() {
                enableButton($btn);
            }
        });
    });
    
    // Bouton suppression
    $(document).off('click', '.btn-supprimer').on('click', '.btn-supprimer', function(e) {
        e.preventDefault();
        
        const $btn = $(this);
        const reservationId = $btn.data('id');
        
        if (!reservationId) return;
        if (!confirm('Supprimer cette réservation ?')) return;
        
        disableButton($btn, 'Suppression...');
        
        sendAjaxRequest({
            url: '../site/supprimer-reservation',
            data: { reservation_id: reservationId },
            success: function(response) {
                if (response.success) {
                    showNotification(response.message, 'success');
                    $btn.closest('tr').fadeOut(300, function() {
                        $(this).remove();
                    });
                } else {
                    enableButton($btn);
                    showNotification(response.message, 'danger');
                }
            },
            error: function() {
                enableButton($btn);
            }
        });
    });
}

// Initialiser les scripts au chargement
$(document).ready(function() {
    initPageScripts();
});