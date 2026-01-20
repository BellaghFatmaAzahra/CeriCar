?r=controleur/action
  ↑   ↑         ↑
  |   |         └── Nom de l'action (sans "action")
  |   └──────────── Nom du contrôleur (sans "Controller")  
  └──────────────── Paramètre de routage Yii

*******************************************************************
  views/
├── layouts/
│   └── main.php           ← 📐 LAYOUT PRINCIPAL (header/footer)
├── site/                  ← 📂 DOSSIER = CONTROLEUR
│   ├── index.php          ← 📄 VUE = ACTION  
│   ├── contact.php
│   └── about.php
├── recherche/             ← 📂 DOSSIER RechercheController
│   ├── index.php          ← 📄 VUE actionIndex()
│   └── rechercher.php     ← 📄 VUE actionRechercher()
└── utilisateur/           ← 📂 DOSSIER UtilisateurController
    ├── profil.php
    └── reservations.php
*******************************************************************
    https://pedago.univ-avignon.fr/~uapv2400392/CeriCar/


******************************************************************

    CeriCar/
├── 📁 web/               ← 🌐 DOSSIER PUBLIC (accessible via URL)
│   ├── index.php         ← 🚪 POINT D'ENTRÉE
│   ├── css/
│   ├── js/
│   └── images/
├── 📁 controllers/        ← 🔒 DOSSIER PRIVÉ (pas accessible)
├── 📁 models/            ← 🔒 DOSSIER PRIVÉ  
├── 📁 views/             ← 🔒 DOSSIER PRIVÉ
└── 📁 config/            ← 🔒 DOSSIER PRIVÉ

/web/ = seul dossier accessible par les visiteurs

Les autres dossiers = protégés contre l'accès direct

index.php = seul fichier PHP exécutable publiquement

https://pedago.univ-avignon.fr/~uapv2400392/CeriCar/web/index.php?r=recherche/index
                                ↑                              ↑         ↑
                                |                              |         |
                Votre compte utilisateur        Dossier public   Point d'entrée

Toutes vos URLs commenceront par :

https://pedago.univ-avignon.fr/~uapv2400392/CeriCar/web/index.php?r=...
C'est normal et sécurisé ! 🔒

attention lorsqu ejai nommé le dossier de vue Ceri avec majescule ca passe pas il faut en miniscule
****************************

1. LES CLASSES - 🏗️ TOUJOURS MAJUSCULE
php
// ✅ CORRECT - Première lettre MAJUSCULE
class Trajet
class Internaute  
class Voyage

// ❌ FAUX - minuscule
class trajet
class internaute

2. LES FICHIERS - 📁 CORRESPONDENT AUX CLASSES
php
// Fichier : models/Trajet.php
class Trajet  // ← Même nom que le fichier

// Fichier : controllers/CeriController.php  
class CeriController  // ← Même nom que le fichier

3. LES MÉTHODES - 🎯 "action" + MAJUSCULE
php
// ✅ CORRECT - "action" minuscule + Majuscule suivante
public function actionRecherche()
public function actionIndex()
public function actionVoirProfil()

// ❌ FAUX
public function ActionRecherche()  // ← A majuscule
public function actionrecherche()   // ← r minuscule

********************************

$this->render('recherche', [ ... ]);
//         ↑           ↑        ↑
//         |           |        └── Tableau de données à passer
//         |           └──────────── Nom de la vue (sans .php)
//         └─────────────────────── Méthode Yii pour afficher une vue
🔗 CE QUI SE PASSE :
Yii cherche le fichier : views/ceri/recherche.php

Yii passe les données : $trajet et $voyages à la vue

La vue s'affiche avec accès aux données

******************

<?php foreach ($voyages as $voyage): ?>
    <!-- HTML ici -->
<?php endforeach; ?>

************
2. <?= ... ?> - AFFICHAGE RAPIDE

<?= $voyage->id ?>  =  <?php echo $voyage->id; ?>

************************************************************************
<?php
#les deux la tjr obligatoires
namespace app\controllers;
use yii\web\Controller;

#les imports
use app\models\Internaute;
use app\models\Voyage;
use app\models\Reservation;
use app\models\Trajet;

#il faut tjr extends controller snn yii ne va pas reconnaitre la classe pour quelle agit comme controller et donc si controllelr on aura acces a render ettt
class CeriController extends Controller 
{
   #a linterir on definit tjr des actions ActionNom
   public function actionRecherche($dep, $arriv){#attention en yii la casse est importante si en A en majescule ne fonctionera pas 
   #mon controlleur sapelle ceri donc tjr dans lurl ?r=ceri/actionName
   


     /*$tr= new trajet();
      tr->Voyages($depart,$arrivee);
       echo $tr;  ma faute*/

  // 1. Trouver le trajet
    $trajet = Trajet::getTrajet($dep, $arriv);
    
    if ($trajet) {
        // 2. Récupérer TOUS les voyages sur ce trajet
        $voyages = $trajet->voyages;  // ← Utilise getVoyages() automatiquement
        
        // 3. Passer à la vue
        return $this->render('recherche', [
            'trajet' => $trajet,
            'voyages' => $voyages
        ]);
    }

   // ❌ FAUX - vous avez inversé la flèche
            #return render->("recherche");

  // ✅ CORRECT - c'est $this->render()
        #return $this->render('recherche');

   }
}**************************************************************************************

1. \Yii::$app->request
php
// Accède à l'objet "Request" de Yii qui gère les données HTTP
$request = \Yii::$app->request;
// C'est comme $_GET et $_POST mais plus sécurisé

*****
2. $request->get('nom', 'valeur_par_défaut')
php
$depart = $request->get('depart', '');
//            ↑        ↑          ↑
//            |        |          └── Valeur par défaut si paramètre absent
//            |        └───────────── Nom du paramètre dans l'URL
//            └────────────────────── Méthode pour récupérer les données GET

🌐 EXEMPLE AVEC URL :
text
https://.../index.php?r=ceri/recherche&depart=Paris&arrivee=Lyon&nbPersonnes=2
php
$depart = $request->get('depart', '');      // → "Paris"
$arrivee = $request->get('arrivee', '');    // → "Lyon"  
$nbPersonnes = $request->get('nbPersonnes', 1); // → 2

********************
✅ 1. Dans le contrôleur (CeriController)

👉 Objectif : recevoir la demande de l’utilisateur, traiter les données, envoyer les résultats à une vue.

La première étape dans actionRecherche() est de récupérer les données envoyées par l’utilisateur (GET ou POST), puis exécuter une requête pour chercher les voyages.

********************
action="<?= Url::to(['ceri/recherche']) ?>"
et pas autre chose ?
Voici l’explication claire et simple, version Yii2.

✅ 1. Parce que Yii utilise un système de routes basé sur :
css
Copier le code
[ 'nomController/action' ]






bordeux toulouse/ paris lyon


Oui, il faut absolument garder ce bloc de notification globale dans le layout, même si tu utilises AJAX pour la recherche.

Explications :

Le #global-notification sert de bandeau centralisé pour toutes les notifications AJAX.

Quand ton code JS côté recherche.php fait un $.ajax() et reçoit le résultat, il va injecter le message dans ce div et l’afficher.

Sans ce div, le JS n’a aucun endroit où afficher le message, donc tes notifications “🎉 Félicitations !” ou “😔 Pas de chance !” ne fonctionneront pas.