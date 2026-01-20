<?php
namespace app\models;

use Yii;
use yii\base\Model;
use app\models\Internaute;

/**
 * DevenirConducteurForm est le modèle pour le formulaire de demande 
 * de statut conducteur.
 * 
 * Ce formulaire permet à un internaute de devenir conducteur en fournissant
 * les informations nécessaires sur son permis de conduire.
 * 
 * @package app\models
 */
class DevenirConducteurForm extends Model
{
    /**
     * @var string $nom Nom de l'utilisateur
     */
    public $nom;
    
    /**
     * @var string $prenom Prénom de l'utilisateur
     */
    public $prenom;
    
    /**
     * @var string $email Adresse email de l'utilisateur
     */
    public $email;
    
    /**
     * @var string $numero_permis Numéro du permis de conduire
     */
    public $numero_permis;
    
    /**
     * @var string $date_obtention Date d'obtention du permis (format Y-m-d)
     */
    public $date_obtention;
    
    /**
     * @var bool $accepte_reglement Acceptation du règlement (doit être true)
     */
    public $accepte_reglement;
    
    /**
     * Retourne les règles de validation pour les attributs du modèle.
     * 
     * Les règles incluent :
     * - Champs requis pour les informations essentielles
     * - Validation du format de l'email
     * - Validation du format du numéro de permis (jusqu'à 12 chiffres)
     * - Validation du format de la date
     * - Obligation d'accepter le règlement
     * - Longueur maximale pour les champs texte
     * 
     * @return array Tableau des règles de validation
     */
    public function rules()
    {
        return [
            // Champs requis
            [['nom', 'prenom', 'email', 'numero_permis', 'date_obtention'], 'required'],
            
            // Validation de l'email
            ['email', 'email'],
            
            // Le numéro de permis doit contenir uniquement des chiffres (1 à 12 chiffres)
            ['numero_permis', 'match', 'pattern' => '/^\d{1,12}$/'],
            
            // Validation du format de date (YYYY-MM-DD)
            ['date_obtention', 'date', 'format' => 'php:Y-m-d'],
            
            // L'acceptation du règlement est obligatoire
            ['accepte_reglement', 'required', 'requiredValue' => 1, 
                'message' => 'Vous devez accepter le règlement'],
            
            // Longueur maximale pour les champs texte
            [['nom', 'prenom'], 'string', 'max' => 45],
        ];
    }
    
    /**
     * Retourne les labels personnalisés pour les attributs du formulaire.
     * 
     * Ces labels sont utilisés pour l'affichage dans les vues.
     * 
     * @return array Tableau des labels des attributs
     */
    public function attributeLabels()
    {
        return [
            'nom' => 'Nom',
            'prenom' => 'Prénom',
            'email' => 'Email',
            'numero_permis' => 'Numéro de permis',
            'date_obtention' => 'Date d\'obtention',
            'accepte_reglement' => 'Acceptation du règlement',
        ];
    }
    
    /**
     * Traite la demande pour devenir conducteur.
     * 
     * Cette méthode :
     * 1. Valide les données du formulaire
     * 2. Trouve l'utilisateur correspondant à l'ID
     * 3. Met à jour le numéro de permis de l'utilisateur
     * 4. Sauvegarde les modifications
     * 
     * @param int $userId ID de l'utilisateur qui fait la demande
     * @return bool true si l'opération réussit, false sinon
     */
    public function devenirConducteur($userId)
    {
        // Validation des données du formulaire
        if (!$this->validate()) {
            return false;
        }
        
        // Recherche de l'utilisateur dans la base de données
        $user = Internaute::findOne($userId);
        if (!$user) {
            $this->addError('email', 'Utilisateur non trouvé');
            return false;
        }
        
        // Mise à jour du numéro de permis de l'utilisateur
        $user->permis = $this->numero_permis;
        
        // Sauvegarde des modifications
        if ($user->save()) {
            return true;
        } else {
            $this->addError('numero_permis', 'Erreur lors de la mise à jour');
            return false;
        }
    }
}