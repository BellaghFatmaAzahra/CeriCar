<?php
namespace app\models;

use Yii;
use yii\base\Model;
use app\models\Internaute;

/**
 * LoginForm est le modèle pour le formulaire de connexion
 */
class LoginForm extends Model
{
    public $pseudo;
    public $pass; 
    public $rememberMe = true;

    private $_user = false;

    /**
     * Règles de validation
     * @return array
     */
    public function rules()
    {
        return [
            [['pseudo', 'pass'], 'required'],
            ['rememberMe', 'boolean'],
            ['pass', 'validatePassword'],
        ];
    }

    /**
     * Valide le mot de passe
     * @param string $attribute L'attribut à valider
     * @param array $params Paramètres supplémentaires
     */
    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            
            if (!$user || !$user->validatePassword($this->pass)) {
                $this->addError($attribute, 'Pseudo ou mot de passe incorrect.');
            }
        }
    }

    /**
     * Trouve l'utilisateur par pseudo
     * @return Internaute|null
     */
    public function getUser()
    {
        if ($this->_user === false) {
            $this->_user = Internaute::findOne(['pseudo' => $this->pseudo]);
        }
        return $this->_user;
    }

    /**
     * Labels des attributs
     * @return array
     */
    public function attributeLabels()
    {
        return [
            'pseudo' => 'Pseudo',
            'pass' => 'Mot de passe',
            'rememberMe' => 'Se souvenir de moi',
        ];
    }

    /**
     * Connecte l'utilisateur
     * @return bool true si la connexion réussit
     */
    public function login()
    {
        //30 jours dans cookie si "se souvenir de moi" est coché
       // login a deux param: L'objet utilisateur à connecter et la durée de la session en secondes
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600*24*30 : 0);
        }
        return false;
    }
}