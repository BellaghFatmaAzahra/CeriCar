<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Class Voyage
 * Représente un voyage proposé par un conducteur
 * @package app\models
 */
class Voyage extends ActiveRecord
{
    /**
     * Spécifie le nom de la table associée à cette classe
     * @return string
     */
    public static function tableName()
    {
        return 'fredouil.voyage';
    }

    /**
     * Définit les règles de validation pour les attributs du modèle
     * @return array
     */
    public function rules()
    {
        return [
            [['conducteur', 'trajet', 'idtypev', 'idmarquev', 'tarif', 'heuredepart'], 'required'],
            
            // Valeurs par défaut
            [['nbplacedispo'], 'default', 'value' => 1],
            [['nbbagage'], 'default', 'value' => 0],
            
            // Validation
            [['nbplacedispo', 'nbbagage'], 'integer', 'min' => 0],
            ['contraintes', 'string', 'max' => 500],
            [['conducteur', 'trajet', 'idtypev', 'idmarquev', 'heuredepart'], 'integer'],
            [['tarif'], 'number', 'min' => 0],
            ['heuredepart', 'integer', 'min' => 0, 'max' => 23],
            ['nbplacedispo', 'integer', 'min' => 1],
        ];
    }

 

    /**
     * Définit les labels des attributs pour l'interface utilisateur
     * @return array
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'conducteur' => 'Conducteur',
            'trajet' => 'Trajet',
            'idtypev' => 'Type de Véhicule',
            'idmarquev' => 'Marque du Véhicule',
            'tarif' => 'Tarif (€/km/personne)',
            'nbplacedispo' => 'Nombre de Places Disponibles',
            'nbbagage' => 'Nombre de Bagages Autorisés',
            'heuredepart' => 'Heure de Départ',
            'contraintes' => 'Contraintes Spéciales',
        ];
    }

  /**
     * Récupère tous les voyages pour un trajet spécifique
     * @param int $trajetId L'identifiant du trajet
     * @return Voyage[] Tableau des voyages correspondants
     */
    public static function getVoyagesByTrajetId($trajetId)
    {
        return self::findAll(['trajet' => $trajetId]);
    } 



     /**
     * Vérifie si l'utilisateur est le conducteur de ce voyage
     * @param int $userId ID de l'utilisateur
     * @return bool
     */
    public function estConducteur($userId)
    {
        return $this->conducteur == $userId;
    }



        /**
     * Relation avec le conducteur du voyage
     * Un voyage appartient à un seul conducteur
     * @return \yii\db\ActiveQuery
     */
    public function getConducteurRelation()
    {
        return $this->hasOne(Internaute::class, ['id' => 'conducteur']);
    }

    /**
     * Relation avec le trajet du voyage
     * Un voyage correspond à un seul trajet
     * @return \yii\db\ActiveQuery
     */
    public function getTrajetRelation()
    {
        return $this->hasOne(Trajet::class, ['id' => 'trajet']);
    }


    
    /**
     * Relation avec le type de véhicule
     * Un voyage utilise un seul type de véhicule
     * @return \yii\db\ActiveQuery
     */
    public function getTypeVehicule()
    {
        return $this->hasOne(TypeVehicule::class, ['id' => 'idtypev']);
    }

    /**
     * Relation avec la marque du véhicule
     * Un voyage utilise une seule marque de véhicule
     * @return \yii\db\ActiveQuery
     */
    public function getMarqueVehicule()
    {
        return $this->hasOne(MarqueVehicule::class, ['id' => 'idmarquev']);
    }

    /**
     * Relation avec les réservations du voyage
     * Un voyage peut avoir plusieurs réservations
     * @return \yii\db\ActiveQuery
     */
    public function getReservations()
    {
        return $this->hasMany(Reservation::class, ['voyage' => 'id']);
    }


     /**
     * Calcule le nombre de places encore disponibles
     * @return int Nombre de places disponibles
     */
    public function getPlacesRestantes()
    {
        $reservations = $this->getReservations()->sum('nbplaceresa') ?: 0;
        return $this->nbplacedispo - $reservations;
    }
 // ========== AJOUTS POUR L'ÉTAPE 5 ==========




       /**
     * Définit les valeurs par défaut avant sauvegarde
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if (empty($this->nbplacedispo)) {
                $this->nbplacedispo = 1;
            }
            
            if (empty($this->nbbagage) && $this->nbbagage !== '0') {
                $this->nbbagage = 0;
            }
            
            return true;
        }
        return false;
    }
  

    /**
     * Formate l'heure de départ
     * @return string Heure formatée
     */
    public function getHeureFormatee()
    {
        return sprintf('%02dh', $this->heuredepart);
    }

    /**
     * Calcule le coût total pour un nombre de personnes
     * @param int $nbPersonnes Nombre de personnes
     * @param int $distance Distance du trajet (optionnel)
     * @return float Coût total
     */
    public function getCoutTotal($nbPersonnes = 1, $distance = null)
    {
        if ($distance === null && $this->trajetRelation) {
            $distance = $this->trajetRelation->distance;
        }
        
        return $this->tarif * $distance * $nbPersonnes;
    }

    /**
     * Vérifie si le voyage peut accueillir un certain nombre de personnes
     * @param int $nbPersonnes Nombre de personnes
     * @return bool true si possible
     */
    public function peutAccueillir($nbPersonnes)
    {
        return $this->getPlacesRestantes() >= $nbPersonnes;
    }




   
    /**
     * Vérifie si le voyage est complet
     * @return bool true si complet, false sinon
     */
    public function estComplet()
    {
        return $this->getPlacesRestantes() <= 0;
    }

    /**
     * Vérifie si le voyage peut être modifié
     * (vérifie s'il a des réservations)
     * @return bool
     */
    public function peutEtreModifie()
    {
        // On peut modifier si pas de réservations
        return $this->getReservations()->count() === 0;
    }

    /**
     * Vérifie si le voyage peut être annulé
     * (toujours possible sauf si déjà passé)
     * @return bool
     */
    public function peutEtreAnnule()
    {
        // On peut toujours annuler un voyage qu'on a proposé
        // (dans la réalité, vérifier la date/heure)
        return true;
    }

    /**
     * Annule le voyage
     * @return bool true si réussi
     */
    public function annuler()
    {
        // Supprimer d'abord toutes les réservations
        foreach ($this->reservations as $reservation) {
            if (!$reservation->delete()) {
                return false;
            }
        }
        
        // Puis supprimer le voyage
        return $this->delete();
    }

    /**
     * Met à jour le voyage avec les nouvelles données
     * @param array $data Les nouvelles données
     * @return bool true si réussi
     */
    public function mettreAJour($data)
    {
        $this->attributes = $data;
        
        if ($this->validate()) {
            return $this->save(false);
        }
        
        return false;
    }

   

    /**
     * Récupère les détails formatés du voyage
     * @return array
     */
    public function getDetails()
    {
        $trajet = $this->trajetRelation;
        $distance = $trajet ? $trajet->distance : 0;
        
        return [
            'id' => $this->id,
            'trajet' => $trajet ? "{$trajet->depart} → {$trajet->arrivee}" : 'N/A',
            'distance' => $distance,
            'heure' => $this->getHeureFormatee(),
            'tarif' => $this->tarif,
            'places' => $this->nbplacedispo,
            'places_restantes' => $this->getPlacesRestantes(),
            'bagages' => $this->nbbagage,
            'contraintes' => $this->contraintes,
            'prix_par_personne' => $this->getCoutTotal(1, $distance),
            'conducteur' => $this->conducteurRelation ? $this->conducteurRelation->pseudo : 'N/A',
            'type_vehicule' => $this->typeVehicule ? $this->typeVehicule->typev : 'N/A',
            'marque_vehicule' => $this->marqueVehicule ? $this->marqueVehicule->marquev : 'N/A',
            'reservations_count' => count($this->reservations),
            'complet' => $this->estComplet(),
            'modifiable' => $this->peutEtreModifie(),
            'annulable' => $this->peutEtreAnnule(),
        ];
    }

    /**
     * Récupère les voyages d'un conducteur
     * @param int $conducteurId ID du conducteur
     * @return Voyage[] Tableau de voyages
     */
    public static function getVoyagesByConducteur($conducteurId)
    {
        return self::find()
            ->where(['conducteur' => $conducteurId])
            ->with(['trajetRelation', 'reservations', 'typeVehicule', 'marqueVehicule'])
            ->orderBy(['heuredepart' => SORT_ASC])
            ->all();
    }

    /**
     * Récupère un voyage avec toutes ses relations
     * @param int $id ID du voyage
     * @return Voyage|null
     */
    public static function getVoyageAvecRelations($id)
    {
        return self::find()
            ->where(['id' => $id])
            ->with(['trajetRelation', 'conducteurRelation', 'typeVehicule', 'marqueVehicule', 'reservations'])
            ->one();
    }

    
/**
 * Récupère les voyages proposés par un conducteur avec toutes les relations nécessaires
 * @param int $conducteurId ID du conducteur
 * @return Voyage[] Tableau de voyages proposés
 */
public static function getVoyagesProposes($conducteurId)
{
    return self::find()
        ->where(['conducteur' => $conducteurId])
        ->with([
            'trajetRelation',
            'reservations' => function($query) {
                $query->with('voyageurRelation');
            },
            'typeVehicule',
            'marqueVehicule'
        ])
        ->orderBy(['heuredepart' => SORT_ASC])
        ->all();
}
}