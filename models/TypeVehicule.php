<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Class TypeVehicule
 * Représente un type de véhicule (Citadine, Berline, SUV...)
 * @package app\models
 */
class TypeVehicule extends ActiveRecord implements IVehiculeAttribute
{
    const TYPE_CITADINE = 'Citadine';
    const TYPE_BERLINE_COMPACTE = 'Berline compacte';
    const TYPE_BREAK = 'Break';
    const TYPE_ROUTIERE = 'Routière';
    const TYPE_MONOSPACE = 'Monospace';
    const TYPE_SUV = 'SUV';

    /**
     * Spécifie le nom de la table associée à cette classe
     * @return string
     */
    public static function tableName()
    {
        return 'typevehicule';
    }

    /**
     * Définit les règles de validation pour les attributs du modèle
     * @return array
     */
   public function rules()
{
    return [
       
        [['typev'], 'required'],
        
      
        ['typev', 'string', 'max' => 25],
        
      
        ['typev', 'unique'],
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
            'typev' => 'Type de Véhicule',
        ];
    }

    /**
     * Relation avec les voyages utilisant ce type de véhicule
     * Un type de véhicule peut être utilisé par plusieurs voyages
     * @return \yii\db\ActiveQuery
     */
    public function getVoyages()
    {
        return $this->hasMany(Voyage::class, ['idtypev' => 'id']);
    }

  
}