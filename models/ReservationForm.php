<?php
namespace app\models;

use Yii;
use yii\base\Model;

/**
 * ReservationForm est le modèle pour le formulaire de réservation
 */
class ReservationForm extends Model
{
    public $voyage_id;
    public $nb_places;
    
    private $_voyage = false;

    /**
     * Règles de validation
     * @return array
     */
    public function rules()
    {
        return [
            [['voyage_id', 'nb_places'], 'required'],
            ['voyage_id', 'integer'],
            ['nb_places', 'integer', 'min' => 1],
            ['nb_places', 'validatePlaces'],
            ['voyage_id', 'validateVoyage'],
        ];
    }

    /**
     * Valide que le voyage existe
     * @param string $attribute L'attribut à valider
     * @param array $params Paramètres supplémentaires
     */
    public function validateVoyage($attribute, $params)
    {
         // Pour éviter de faire des vérifications inutiles
        if (!$this->hasErrors()) {
            $voyage = $this->getVoyage();
             // Première vérification : le voyage existe-t-il ?
            if (!$voyage) {
                
                $this->addError($attribute, 'Voyage introuvable.');
                 // Deuxième vérification : l'utilisateur est-il le conducteur ?
            } elseif ($voyage->conducteur == Yii::$app->user->id) {
                
                $this->addError($attribute, 'Vous ne pouvez pas réserver votre propre voyage.');
            }
        }
    }

    /**
     * Valide le nombre de places
     * @param string $attribute L'attribut à valider
     * @param array $params Paramètres supplémentaires
     */
    public function validatePlaces($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $voyage = $this->getVoyage();
            if ($voyage) {
                $placesRestantes = $voyage->getPlacesRestantes();
                if ($this->nb_places > $placesRestantes) {
                    $this->addError($attribute, "Il ne reste que {$placesRestantes} place(s) disponible(s).");
                }
            }
        }
    }

    /**
     * Trouve le voyage par ID
     * @return Voyage|null
     */
    public function getVoyage()
    {
        if ($this->_voyage === false) {
            $this->_voyage = Voyage::findOne($this->voyage_id);
        }
        return $this->_voyage;
    }

    /**
     * Crée la réservation - CORRIGÉ POUR MATCHER LA BDD
     * @return Reservation|null La réservation créée
     */
    public function reserver()
    {
        // Charge les données manuellement
        $post = Yii::$app->request->post('ReservationForm', []);
        
        if (isset($post['voyage_id'])) {
            $this->voyage_id = $post['voyage_id'];
        }
        if (isset($post['nb_places'])) {
            $this->nb_places = $post['nb_places'];
        }
        
        if ($this->validate()) {
            $reservation = new Reservation();
            $reservation->voyage = $this->voyage_id;     
            $reservation->voyageur = Yii::$app->user->id; 
            $reservation->nbplaceresa = $this->nb_places; 
            
            if ($reservation->save()) {
                return $reservation;
            } else {
               
                foreach ($reservation->errors as $attribute => $errors) {
                    foreach ($errors as $error) {
                        $this->addError('voyage_id', "Erreur réservation: $error");
                    }
                }
            }
        }
        return null;
    }
}