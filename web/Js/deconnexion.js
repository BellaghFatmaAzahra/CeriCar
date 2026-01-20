/**
 * DECONNEXION.JS - Gestion de la déconnexion
 * Dépend de: utilities.js
 */

$(document).ready(function() {
    
    // Gestionnaire de déconnexion
    $(document).on('click', '.logout-link', function(e) {
        e.preventDefault();
        
        const $link = $(this);
        const logoutUrl = $link.attr('href');
        
        // Désactiver le lien
        disableButton($link, 'Déconnexion...');
        
        // Envoyer la requête
        sendAjaxRequest({
            url: logoutUrl,
            data: {
                _csrf: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    showNotification(response.message || 'Déconnexion réussie !', 'success');
                    
                    // Redirection après 900ms
                    setTimeout(function() {
                        window.location.href = response.data.redirectUrl || '/site/index';
                    }, 900);
                } else {
                    enableButton($link);
                    showNotification(response.message, 'danger');
                }
            },
            error: function() {
                enableButton($link);
            }
        });
        
        return false;
    });
    
});