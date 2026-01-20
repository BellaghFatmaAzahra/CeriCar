<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Class Reservation
 * Représente une réservation de voyage par un utilisateur
 * @package app\models
 */
class Reservation extends ActiveRecord
{
    /**
     * Spécifie le nom de la table associée à cette classe
     * @return string
     */
    public static function tableName()
    {
        return 'fredouil.reservation';
    }

    /**
     * Définit les règles de validation pour les attributs du modèle
     * @return array
     */
   public function rules()
{
    return [
       
        [['voyage', 'voyageur'], 'required'],
        
        
        ['nbplaceresa', 'integer', 'min' => 1],
        
     
        [['voyage', 'voyageur'], 'integer'],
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
            'voyage' => 'Voyage',
            'voyageur' => 'Voyageur',
            'nbplaceresa' => 'Nombre de Places Réservées',
        ];
    }

    /**
     * Récupère toutes les réservations pour un voyage donné
     * @param int $voyageId ID du voyage
     * @return Reservation[] Tableau des réservations
     */
    public static function getReservationsByVoyageId($voyageId)
    {
        return self::findAll(['voyage' => $voyageId]);
    }

    /**
     * Relation avec le voyage associé à cette réservation
     * Une réservation appartient à UN voyage
     * @return \yii\db\ActiveQuery
     */
    public function getVoyageRelation()
    {
        return $this->hasOne(Voyage::class, ['id' => 'voyage']);
    }

    /**
     * Relation avec l'utilisateur qui a fait la réservation
     * Une réservation appartient à UN voyageur
     * @return \yii\db\ActiveQuery
     */
    public function getVoyageurRelation()
    {
        return $this->hasOne(Internaute::class, ['id' => 'voyageur']);
    }

    // ========== AJOUTS POUR L'ÉTAPE 5 ==========
    
   
    
    /**
     * Récupère les réservations d'un voyageur donné
     * @param int $voyageurId ID du voyageur
     * @return Reservation[] Tableau des réservations
     */
    public static function getReservationsByVoyageurId($voyageurId)
    {
        return self::find()
            ->where(['voyageur' => $voyageurId])
            ->orderBy(['dateresa' => SORT_DESC])
            ->all();
    }
    
    /**
     * Vérifie si une réservation existe pour un voyage et un voyageur donnés
     * @param int $voyageId ID du voyage
     * @param int $voyageurId ID du voyageur
     * @return bool
     */
    public static function reservationExists($voyageId, $voyageurId)
    {
        return self::find()
            ->where(['voyage' => $voyageId, 'voyageur' => $voyageurId])
            ->exists();
    }
    
    /**
     * Calcule le nombre total de places réservées pour un voyage
     * @param int $voyageId ID du voyage
     * @return int Nombre total de places réservées
     */
    public static function getTotalPlacesReservees($voyageId)
    {
        return (int) self::find()
            ->where(['voyage' => $voyageId])
            ->sum('nbplaceresa');
    }

    

/**
 * Récupère toutes les réservations d'un utilisateur avec les relations de voyage et trajet
 * @param int $userId ID de l'utilisateur
 * @return Reservation[] Tableau des réservations
 */
public static function getReservationsUtilisateur($userId)
{
    return self::find()
        ->where(['voyageur' => $userId])
        ->with([
            'voyageRelation' => function($query) {
                $query->with('trajetRelation');
            }
        ])
        // Trie par l'ID de réservation (le plus récent d'abord)
        ->orderBy(['id' => SORT_DESC])
        ->all();
}
}