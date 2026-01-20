<?php
namespace app\assets;

use yii\web\AssetBundle;

/**
 * Asset principal de l'application
 * IMPORTANT: L'ordre de chargement des fichiers JS est crucial
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    
    public $css = [
        'css/site.css',
    ];
    
    public $js = [
        // ORDRE IMPORTANT: utilities.js DOIT être en premier
        'Js/utilities.js',        // Fonctions communes (showNotification, etc.)
        'Js/navigation.js',  
        'Js/reservations.js',     // Gestion des réservations
        'Js/recherche.js',        // Recherche de voyages
        'Js/connexion.js',        // Formulaire de connexion
         'Js/deconnexion.js',          // Page de profil
        'Js/inscription.js',      // Formulaire d'inscription
        'Js/proposer-voyage.js',  // Proposition de voyage
        'Js/mes-voyages.js',      // Gestion des voyages conducteur
        'Js/modifier-voyage.js',  // Modification de voyage
        'Js/profile.js',          // Page de profil
       
        
    ];
    
    public $depends = [
        'yii\web\YiiAsset',                    // jQuery
        'yii\bootstrap5\BootstrapAsset',       // Bootstrap CSS
        'yii\bootstrap5\BootstrapPluginAsset', // Bootstrap JS
    ];
    
    public $jsOptions = [
        'position' => \yii\web\View::POS_END,
    ];
    
    /**
     * Ajoute un timestamp aux fichiers JS pour forcer le rechargement
     */
    public function init()
    {
        parent::init();
        
        // Ajouter un timestamp à tous les fichiers JS
        $timestamp = time();
        foreach ($this->js as $key => $file) {
            $this->js[$key] = $file . '?v=' . $timestamp;
        }
    }
}