<?php
namespace app\models;

use Yii;
use yii\base\Model;

/**
 * VoyageForm est le modèle pour proposer un nouveau voyage
 */
class VoyageForm extends Model
{
    public $trajet;
    public $heuredepart;
    public $idtypev;
    public $idmarquev;
    public $tarif;
    public $nbplacedispo;
    public $nbbagage;
    public $contraintes;
    
    /**
     * Règles de validation
     * @return array
     */
    public function rules()
    {
        return [
            [['trajet', 'heuredepart', 'idtypev', 'idmarquev', 'tarif', 'nbplacedispo'], 'required'],
            [['trajet', 'idtypev', 'idmarquev', 'nbplacedispo', 'nbbagage'], 'integer'],
            ['heuredepart', 'integer', 'min' => 0, 'max' => 23],
            ['tarif', 'number', 'min' => 0.01, 'max' => 10], // Ajoutez des limites selon votre contrainte BDD
            ['nbplacedispo', 'integer', 'min' => 1, 'max' => 30],
            ['nbbagage', 'integer', 'min' => 0],
            ['contraintes', 'string', 'max' => 255],
            ['contraintes', 'default', 'value' => ''],
        ];
    }

    /**
     * Labels des attributs
     * @return array
     */
    public function attributeLabels()
    {
        return [
            'trajet' => 'Trajet',
            'heuredepart' => 'Heure de départ',
            'idtypev' => 'Type de véhicule',
            'idmarquev' => 'Marque du véhicule',
            'tarif' => 'Tarif par km/personne (€)',
            'nbplacedispo' => 'Nombre de places disponibles',
            'nbbagage' => 'Nombre de bagages maximum',
            'contraintes' => 'Contraintes particulières',
        ];
    }

    /**
     * Crée un nouveau voyage
     * @return Voyage|null Le voyage créé
     */
    public function creerVoyage()
    {
        if ($this->validate()) {
            $voyage = new Voyage();
            $voyage->trajet = $this->trajet;
            $voyage->heuredepart = $this->heuredepart;
            $voyage->idtypev = $this->idtypev;
            $voyage->idmarquev = $this->idmarquev;
            $voyage->tarif = round($this->tarif, 2); // Arrondir à 2 décimales
            $voyage->nbplacedispo = $this->nbplacedispo;
            $voyage->nbbagage = $this->nbbagage ?: 0;
            $voyage->contraintes = $this->contraintes ?: '';
            $voyage->conducteur = Yii::$app->user->id;

            if ($voyage->save()) {
                return $voyage;
            } else {
                // Ajoute les erreurs de sauvegarde au modèle
                foreach ($voyage->errors as $attribute => $errors) {
                    foreach ($errors as $error) {
                        $this->addError('trajet', "Erreur création voyage: $error");
                    }
                }
            }
        }
        return null;
    }
    /**
 * Charge les données depuis un voyage existant
 * @param Voyage $voyage Le voyage à charger
 */
public function chargerDepuisVoyage($voyage)
{
    $this->trajet = $voyage->trajet;
    $this->heuredepart = $voyage->heuredepart;
    $this->idtypev = $voyage->idtypev;
    $this->idmarquev = $voyage->idmarquev;
    $this->tarif = $voyage->tarif;
    $this->nbplacedispo = $voyage->nbplacedispo;
    $this->nbbagage = $voyage->nbbagage;
    $this->contraintes = $voyage->contraintes;
}

/**
 * Modifie un voyage existant
 * @param Voyage $voyage Le voyage à modifier
 * @return Voyage|false
 */
public function modifierVoyage($voyage)
{
    if (!$this->validate()) {
        return false;
    }
    
    $voyage->trajet = $this->trajet;
    $voyage->heuredepart = $this->heuredepart;
    $voyage->idtypev = $this->idtypev;
    $voyage->idmarquev = $this->idmarquev;
    $voyage->tarif = $this->tarif;
    $voyage->nbplacedispo = $this->nbplacedispo;
    $voyage->nbbagage = $this->nbbagage;
    $voyage->contraintes = $this->contraintes;
    
    if ($voyage->save(false)) {
        return $voyage;
    }
    
    return false;
}
}