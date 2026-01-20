<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Class Internaute
 * Représente un utilisateur de l'app CERICar
 * @package app\models
 */
class Internaute extends ActiveRecord implements IdentityInterface
{
    public $confirm_pass; // Champ temporaire pour la validation
    
    /**
     * Spécifie le nom de la table associée à cette classe
     * @return string
     */
    public static function tableName()
    {
        return 'fredouil.internaute'; 
    }

 
    /**
     * Définit les règles de validation pour les attributs du modèle
     * @return array
     */
    public function rules()
    {
        return [
            // Règles pour l'inscription
            [['pseudo', 'pass', 'confirm_pass', 'nom', 'prenom', 'mail'], 'required', 'on' => 'inscription'],
            ['confirm_pass', 'compare', 'compareAttribute' => 'pass', 'on' => 'inscription'],
            
            // Règles générales
            [['pseudo', 'pass', 'nom', 'prenom', 'mail'], 'required'],
            ['photo', 'safe'],
            ['permis', 'safe'],
            ['mail', 'email'],
            ['pseudo', 'unique'],
            ['permis', 'match', 'pattern' => '/^\d{1,12}$/'],
            ['pass', 'string', 'min' => 6],
            [['pseudo', 'pass', 'nom', 'prenom', 'mail'], 'string', 'max' => 45],
            ['photo', 'string', 'max' => 200],
        ];
    }

    /**
     * Définit les labels des attributs pour l'interface utilisateur pour que ca soit  user-friendly
     * @return array
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'pseudo' => 'Pseudo',
            'pass' => 'Mot de Passe', 
            'confirm_pass' => 'Confirmer le mot de passe',
            'nom' => 'Nom',
            'prenom' => 'Prénom',
            'mail' => 'Adresse Email', 
            'photo' => 'Photo de Profil', 
            'permis' => 'Numéro de Permis',
        ];
    }



        /**
     * Récupère un utilisateur par son pseudo unique
     * @param string $pseudo Le pseudo de l'utilisateur à rechercher
     * @return Internaute|null L'utilisateur trouvé ou null si non trouvé
     */
    public static function getUserByIdentifiant($pseudo)
    {
        return self::findOne(['pseudo' => $pseudo]);
    }

    /**
     * Vérifie si l'internaute est un conducteur
     * Un conducteur est défini par la présence d'un numéro de permis
     * @return bool true si l'utilisateur a un permis, false sinon
     */
    public function estConducteur()
    {
        return !empty($this->permis);
    }

    /**
     * Relation avec les voyages proposés par cet internaute
     * Un internaute (conducteur) peut proposer plusieurs voyages
     * @return \yii\db\ActiveQuery
     */
    public function getVoyagesProposes()
    {
        return $this->hasMany(Voyage::class, ['conducteur' => 'id']);
    }



     /**
     * Relation avec les réservations faites par cet internaute
     * Un internaute (voyageur) peut avoir plusieurs réservations
     * @return \yii\db\ActiveQuery
     */
    public function getReservations()
    {
        return $this->hasMany(Reservation::class, ['voyageur' => 'id']);
    }


 // ========== AJOUTS POUR L'ÉTAPE 5 ==========


       /**
     * Définit les scénarios
     * // confirm_pass requis SEULEMENT pour inscription
     * CE QUE FAIT parent::scenarios(): recupere  Tous les attributs marqués 'safe' dans rules()
     * @return array
     */
    public function scenarios()
    {
        $scenarios = parent::scenarios();
         // 2. AJOUTE ou MODIFIE les scénarios
        $scenarios['inscription'] = ['nom', 'prenom', 'pseudo', 'pass', 'confirm_pass', 'mail', 'photo', 'permis'];
        // REMPLACE le scénario 'default' du parent
        $scenarios['default'] = ['pseudo', 'pass', 'nom', 'prenom', 'mail', 'photo', 'permis'];
        return $scenarios;
    }


    /**
     * Hash le mot de passe avant de sauvegarder
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Vérifier si le mot de passe est déjà hashé (un hash SHA1 fait 40 caractères)
            $isAlreadyHashed = (strlen($this->pass) === 40 && preg_match('/^[a-f0-9]{40}$/i', $this->pass));
            
            if (($this->isNewRecord || $this->isAttributeChanged('pass')) && !$isAlreadyHashed) {
                // Hash avec SHA1 (40 caractères) pour tenir dans varchar(45)
                $this->pass = hash('sha1', $this->pass);
            }
            return true;
        }
        return false;
    }



   

    // ========== MÉTHODES POUR IDENTITYINTERFACE ==========

    /**
     * Trouve un utilisateur par son ID (pour IdentityInterface)
     */
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }
    
   
    
    /**
     * Retourne l'ID de l'utilisateur
     */
    public function getId()
    {
        return $this->id;
    }
    
    /**
     * Retourne la clé d'authentification
     */
    public function getAuthKey()
    {
        return md5($this->id . $this->pseudo . 'cericar_salt');
    }
    
    /**
     * Valide la clé d'authentification
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }
    
    /**
     * Validation du mot de passe
     * @param string $password Le mot de passe à valider
     * @return bool true si le mot de passe est correct
     */
    public function validatePassword($password)
    {
        // Hash avec SHA1 (même algorithme que beforeSave)
        $hashedPassword = hash('sha1', $password);
        return $hashedPassword === $this->pass;
    }

    /**
     * Crée un nouvel utilisateur avec les données fournies
     * @param array $attributes Les attributs de l'utilisateur
     * @return bool true si l'inscription a réussi
     */
    public static function inscrire($attributes)
    {
        $user = new Internaute();
        $user->scenario = 'inscription';
        $user->attributes = $attributes;
         // save() valide automatiquement grâce aux règles de validation
        return $user->save();
    }

    /**
     * Vérifie si l'utilisateur existe par son pseudo
     * @param string $pseudo Le pseudo de l'utilisateur
     * @return Internaute|null L'utilisateur ou null
     */
    public static function findByUsername($pseudo)
    {
        return self::findOne(['pseudo' => $pseudo]);
    }

    /**
     * Retourne le nom complet de l'utilisateur
     * @return string
     */
    public function getNomComplet()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    
 /**
     * Trouve un utilisateur par son token (non utilisé ici)
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }
}
































