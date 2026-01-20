<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Class MarqueVehicule
 * Représente une marque de véhicule (Peugeot, Renault, BMW...)
 * @package app\models
 */
class MarqueVehicule extends ActiveRecord implements IVehiculeAttribute
{
    /**
     * Spécifie le nom de la table associée à cette classe
     * @return string
     */
    public static function tableName()
    {
        return 'fredouil.marquevehicule';
    }

    /**
     * Définit les règles de validation pour les attributs du modèle
     * @return array
     */
   public function rules()
{
    return [
       
        [['marquev'], 'required'],
       
        ['marquev', 'string', 'max' => 25],
        
        
        ['marquev', 'unique'],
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
            'marquev' => 'Marque du Véhicule',
        ];
    }

    /**
     * Relation avec les voyages utilisant cette marque de véhicule
     * Une marque de véhicule peut être utilisée par plusieurs voyages
     * @return \yii\db\ActiveQuery
     */
    public function getVoyages()
    {
        return $this->hasMany(Voyage::class, ['idmarquev' => 'id']);
    }

   

   
}