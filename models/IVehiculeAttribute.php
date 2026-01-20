<?php
namespace app\models;

use yii\db\ActiveQuery;

/**
 * Interface IVehiculeAttribute
 * Définit le contrat commun pour TypeVehicule et MarqueVehicule
 * @package app\models
 */
interface IVehiculeAttribute
{
    /**
     * Retourne le nom de la table associée
     * @return string
     */
    public static function tableName();

    /**
     * Retourne les règles de validation
     * @return array
     */
    public function rules();

    /**
     * Retourne les labels des attributs
     * @return array
     */
    public function attributeLabels();

    /**
     * Relation avec les voyages utilisant cet attribut
     * @return ActiveQuery
     */
    public function getVoyages();
}