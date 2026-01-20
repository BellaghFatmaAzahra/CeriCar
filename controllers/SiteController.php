<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use app\models\Trajet;
use app\models\Voyage;
use app\models\Reservation;
use app\models\Internaute;
use app\models\LoginForm;
use app\models\ReservationForm;
use app\models\VoyageForm;
use app\models\MarqueVehicule;
use app\models\TypeVehicule;



/**
 * SiteController gère les principales fonctionnalités de l'application CERICar
 * 
 * @package app\controllers
 */
class SiteController extends Controller
{



    // ============================================================================
    // PART 2 : ACTION DE TEST DU MODÈLE
    // ============================================================================
 
    /**
     * Action pour tester le modèle (étape 2)
     * pour faciliter les tests
     * 
     * @return string Informations de l'utilisateur "Fourmi"
     */


    public function actionTestModel()
    {

        
        $internaute = Internaute::getUserByIdentifiant('Fourmi');
        
        if (!$internaute) {
            return "Utilisateur 'Fourmi' non trouvé";
        }
        
        $output = "<h2>Informations de l'internaute</h2>";
        $output .= "<p>Pseudo: " . $internaute->pseudo . "</p>";
        $output .= "<p>Nom complet: " . $internaute->nom . " " . $internaute->prenom . "</p>";
        $output .= "<p>Email: " . $internaute->mail . "</p>";
        
        if ($internaute->estConducteur()) {
            $output .= "<h3>Voyages proposés:</h3>";
            $voyages = $internaute->getVoyagesProposes()->all();
            foreach ($voyages as $voyage) {
                $output .= "<p>Voyage ID: " . $voyage->id . " - Trajet: " . 
                          $voyage->trajetRelation->depart . " → " . 
                          $voyage->trajetRelation->arrivee . "</p>";
            }
        }
        
        $output .= "<h3>Réservations:</h3>";
        $reservations = $internaute->getReservations()->all();
        foreach ($reservations as $reservation) {
            $output .= "<p>Réservation ID: " . $reservation->id . 
                      " - Voyage: " . $reservation->voyage . 
                      " - Places: " . $reservation->nbplaceresa . "</p>";
        }
        
        return $output;
    }

    // ============================================================================
    // PART 3 : CONFIGURATION DES COMPORTEMENTS (ACCESS CONTROL + VERBS)
    // ============================================================================
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => [
                    'profil', 
                    'deconnexion', 
                    'reserver', 
                    'reserver-correspondance',
                    'proposer-voyage', 
                    'mes-voyages',
                    'supprimer-reservation',
                    'devenir-conducteur',
                    'annuler-voyage',
                    'modifier-voyage'
                ],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => [
                            'profil', 
                            'deconnexion', 
                            'reserver',
                            'reserver-correspondance',
                            'proposer-voyage', 
                            'mes-voyages',
                            'supprimer-reservation',
                            'devenir-conducteur',
                            'annuler-voyage',
                            'modifier-voyage'
                        ],
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'deconnexion' => ['post'],
                    'reserver' => ['post'],
                    'reserver-correspondance' => ['post'],
                    'test-simple' => ['post'],
                    'supprimer-reservation' => ['post'],
                    'annuler-voyage' => ['post'],
                ],
            ],
        ];
    }
    
    // ======================================================================
    // ACTIONS PUBLIQUES (ACCESSIBLES SANS CONNEXION)
    // ======================================================================

     // ============================================================================
    // PART 4 : ACTIONS PUBLIQUES (PAGES ACCESSIBLES SANS CONNEXION)
    // ============================================================================
    
    /**
     * Page d'accueil - Présentation de l'application
     * 
     * @return string HTML de la page d'accueil
     */
    public function actionIndex()
    {
          if (Yii::$app->request->isAjax && !Yii::$app->request->isPost) {
        // Pour AJAX GET, retourner seulement le contenu
        return $this->renderPartial('index');
    }
        return $this->render('index');
    }
    


 // ============================================================================
    // PART 5 : MÉTHODES UTILITAIRES POUR LES RÉPONSES JSON
    // ============================================================================
/**
 * Méthode à ajouter dans SiteController.php
 * Cette version corrigée simplifie les erreurs automatiquement
 */

/**
 * Prépare une réponse JSON standardisée avec notification
 * 
 * @param bool $success Succès ou échec de l'action
 * @param string $message Message principal à afficher
 * @param string $type Type de notification : success | info | warning | danger
 * @param array $data Données supplémentaires
 * @param int $duration Durée d'affichage en ms
 * @return array Réponse JSON standardisée
 */
protected function notify(
    bool $success,
    string $message,
    string $type = 'info',
    array $data = [],
    int $duration = 4000
): array {
    // Auto-simplifier les erreurs de validation si présentes
    if (isset($data['errors']) && is_array($data['errors'])) {
        $data['errors'] = $this->simplifyErrors($data['errors']);
    }
    
    return [
        'success' => $success,
        'message' => $message,
        'notification' => [
            'type' => $type,
            'title' => $success ? 'Succès' : 'Erreur',
            'duration' => $duration,
        ],
        'data' => $data
    ];
}

/**
 * Simplifie les erreurs de validation pour le frontend
 * 
 * @param array $errors Erreurs brutes du modèle
 * @return array Erreurs simplifiées {field: message}
 */
private function simplifyErrors(array $errors): array
{
    $simplified = [];
    
    foreach ($errors as $attribute => $messages) {
        if (is_array($messages)) {
            // Prendre seulement le premier message
            $simplified[$attribute] = reset($messages);
        } else {
            $simplified[$attribute] = $messages;
        }
    }
    
    return $simplified;
}

    // ============================================================================
    // PART 6 : ACTION RECHERCHE DE VOYAGES (DIRECTS ET CORRESPONDANCES)
    // ============================================================================

public function actionRecherche()
{
    $depart = Yii::$app->request->post('depart', '');
    $arrivee = Yii::$app->request->post('arrivee', '');
    $nbPersonnes = (int)Yii::$app->request->post('nbPersonnes', 1);
    $avecCorrespondance = (bool)Yii::$app->request->post('avecCorrespondance', false);

    $voyagesDirects = [];
    $voyagesCorrespondance = [];
    $totalVoyages = 0;

    // POST AJAX : recherche
    if (Yii::$app->request->isPost) {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        if (empty($depart) || empty($arrivee)) {
            return $this->notify(false, 'Ville de départ ou d\'arrivée manquante', 'danger');
        }

        $trajet = Trajet::getTrajet($depart, $arrivee);
        
        if (!$trajet) {
            return $this->notify(false, "Trajet $depart → $arrivee introuvable", 'danger');
        }

        // Voyages directs
        $voyagesDirects = $trajet->rechercherVoyagesDirects($nbPersonnes);
        $countDirects = count($voyagesDirects);

        // Voyages avec correspondances
        if ($avecCorrespondance) {
            $voyagesCorrespondance = Trajet::rechercherCorrespondances($depart, $arrivee, $nbPersonnes);
        }
        $countCorrespondances = count($voyagesCorrespondance);
        
        $totalVoyages = $countDirects + $countCorrespondances;

        // Déterminer le type de notification
        $notificationType = 'info';
        if ($totalVoyages === 0) {
            $notificationType = 'warning';
        } elseif ($countDirects > 0) {
            $notificationType = 'success';
        } elseif ($countCorrespondances > 0) {
            $notificationType = 'info';
        }

        // Rendu HTML des résultats
        $html = $this->renderPartial('_resultats', [
            'voyagesDirects' => $voyagesDirects,
            'voyagesCorrespondance' => $voyagesCorrespondance,
            'nbPersonnes' => $nbPersonnes,
        ]);

        $message = $totalVoyages > 0
            ? " $totalVoyages voyage(s) trouvé(s)"
            : ($avecCorrespondance 
                ? "Aucun voyage trouvé (direct ou correspondance)"
                : " Aucun voyage direct trouvé");

        return $this->notify(
            $totalVoyages > 0,
            $message,
            $notificationType,
            [
                'countDirects' => $countDirects,
                'countCorrespondances' => $countCorrespondances,
                'totalCount' => $totalVoyages,
                'html' => $html,
            ]
        );
    }

    // GET : afficher page
    return $this->render('recherche', [
        'depart' => $depart,
        'arrivee' => $arrivee,
        'nbPersonnes' => $nbPersonnes > 0 ? $nbPersonnes : 1,
        'voyagesDirects' => $voyagesDirects,
        'voyagesCorrespondance' => $voyagesCorrespondance,
        'avecCorrespondance' => $avecCorrespondance,
    ]);
}


     // ============================================================================
    // PART 7 : ACTION INSCRIPTION D'UN NOUVEL UTILISATEUR
    // ============================================================================

public function actionInscription()
{
    // Si déjà connecté, rediriger
    if (!Yii::$app->user->isGuest) {
        if (Yii::$app->request->isAjax) {
            return $this->notify(true, 'Déjà connecté', 'info', [
                'redirectUrl' => Yii::$app->urlManager->createUrl(['site/profil'])
            ]);
        }
        return $this->redirect(['site/profil']);
    }

    $model = new Internaute();
    $model->scenario = 'inscription';

    // POST AJAX : soumission du formulaire
    if (Yii::$app->request->isPost) {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $model->load(Yii::$app->request->post());

        if ($model->validate()) {
            if ($model->save(false)) {
                return $this->notify(true, 'Inscription réussie ! Vous pouvez maintenant vous connecter.', 'success', [
                    'redirectUrl' => Yii::$app->urlManager->createUrl(['site/connexion'])
                ]);
            } else {
                // REMPLACER l'appel à simplifyErrors()
                $errors = [];
                foreach ($model->errors as $attribute => $errorMessages) {
                    if (is_array($errorMessages)) {
                        $errors[$attribute] = reset($errorMessages);
                    } else {
                        $errors[$attribute] = $errorMessages;
                    }
                }
                
                return $this->notify(false, 'Erreur lors de l\'enregistrement en base de données', 'danger', [
                    'errors' => $errors
                ]);
            }
        } else {
            // REMPLACER l'appel à simplifyErrors()
            $errors = [];
            $errorCount = 0;
            
            foreach ($model->errors as $attribute => $errorMessages) {
                if (is_array($errorMessages)) {
                    $errors[$attribute] = reset($errorMessages);
                    $errorCount++;
                } else {
                    $errors[$attribute] = $errorMessages;
                    $errorCount++;
                }
            }
            
            return $this->notify(false, "$errorCount erreur" . ($errorCount > 1 ? 's' : '') . " dans le formulaire", 'danger', [
                'errors' => $errors,
                'errorCount' => $errorCount
            ]);
        }
    }

    // GET ou AJAX GET : afficher le formulaire
    return $this->render('inscription', ['model' => $model]);
}


     // ============================================================================
    // PART 8 : ACTION CONNEXION
    // ============================================================================

 public function actionConnexion()
{
    // SI DÉJÀ CONNECTÉ
    if (!Yii::$app->user->isGuest) {
        return $this->redirect(['site/profil']);
    }

    $model = new LoginForm();
    
    // SIMPLIFIE pour tester
    if (Yii::$app->request->isPost) {
        // Charge les données
        if ($model->load(Yii::$app->request->post())) {
            // Tente la connexion
            if ($model->login()) {
                // Succès
                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                    return [
                        'success' => true,
                        'message' => 'Connexion réussie !',
                        'data' => ['redirectUrl' => \yii\helpers\Url::to(['site/profil'])]
                    ];
                }
                return $this->redirect(['site/profil']);
            } else {
                // Échec
                if (Yii::$app->request->isAjax) {
                    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                    return [
                        'success' => false,
                        'message' => 'Pseudo ou mot de passe incorrect',
                        'data' => ['errors' => $model->errors]
                    ];
                }
            }
        }
    }
    
    // GET request ou échec
    return $this->render('connexion', ['model' => $model]);
}

     // ============================================================================
    // PART 9 : ACTION DÉCONNEXION
    // ============================================================================
public function actionDeconnexion()
{
    Yii::$app->user->logout();

    if (Yii::$app->request->isAjax) {
        return $this->notify(true, 'Déconnexion réussie ! À bientôt.', 'success', [
            'redirectUrl' => Yii::$app->urlManager->createUrl(['site/index'])
        ]);
    }

    return $this->goHome();
}


     // ============================================================================
    // PART 10 : ACTION PROFIL UTILISATEUR
    // ============================================================================
public function actionProfil()
{
    $user = Yii::$app->user->identity;

    // Vérification simple (sécurité)
    if (!$user) {
        if (Yii::$app->request->isAjax) {
            // Pour AJAX, retourner un JSON avec redirection
            Yii::$app->response->format = Response::FORMAT_JSON;
            return $this->notify(false, 'Utilisateur non connecté', 'danger', [
                'redirectUrl' => Yii::$app->urlManager->createUrl(['site/connexion'])
            ]);
        }
        return $this->redirect(['site/connexion']);
    }

    // Récupération des données
    $reservations = Reservation::getReservationsUtilisateur($user->id);
    
    $voyagesProposes = [];
    if ($user->estConducteur()) {
        $voyagesProposes = Voyage::getVoyagesProposes($user->id);
    }

    // SI C'EST UNE REQUÊTE AJAX (navigation), retourner le HTML complet
    if (Yii::$app->request->isAjax && !Yii::$app->request->isPost) {
        // Retourner seulement le contenu HTML, pas de JSON
        return $this->renderPartial('profil', [
            'reservations' => $reservations,
            'voyagesProposes' => $voyagesProposes,
        ]);
    }

    // GET classique (premier chargement de page)
    return $this->render('profil', [
        'reservations' => $reservations,
        'voyagesProposes' => $voyagesProposes,
    ]);
}

    // ============================================================================
    // PART 11 : ACTION DEVENIR CONDUCTEUR
    // ============================================================================
/**
 * Page pour devenir conducteur
 * 
 * @return string|array|Response
 */
public function actionDevenirConducteur()
{
    $user = Yii::$app->user->identity;

    // Déjà conducteur
    if ($user->permis) {
        if (Yii::$app->request->isAjax) {
            return $this->notify(true, 'Vous êtes déjà conducteur !', 'info', [
                'redirectUrl' => Yii::$app->urlManager->createUrl(['site/profil'])
            ]);
        }
        return $this->redirect(['site/profil']);
    }

    // POST form
    if (Yii::$app->request->isPost) {
        $permis = Yii::$app->request->post('permis');
        $accepte = Yii::$app->request->post('accepte_reglement');

        if (!$accepte) {
            return $this->notify(false, 'Vous devez accepter le règlement', 'danger');
        }

        if (!$permis || !preg_match('/^\d{1,12}$/', $permis)) {
            return $this->notify(false, 'Numéro de permis invalide (12 chiffres maximum)', 'danger');
        }

        $user->permis = $permis;

        if ($user->save(false)) {
            return $this->notify(true, 
                'Félicitations ! Vous êtes maintenant conducteur. Vous pouvez proposer des voyages.', 
                'success',
                ['redirectUrl' => Yii::$app->urlManager->createUrl(['site/profil'])]
            );
        } else {
            return $this->notify(false, 'Erreur lors de l\'enregistrement', 'danger');
        }
    }

    // GET request
    return $this->render('devenir-conducteur', ['user' => $user]);
}


    // ============================================================================
    // PART 12 : ACTION RÉSERVATION D'UN VOYAGE
    // ============================================================================
/**
 * Réservation d'un voyage (AJAX uniquement)
 * 
 * @return array Réponse JSON
 */
public function actionReserver()
{
    Yii::$app->response->format = Response::FORMAT_JSON;

    $model = new ReservationForm();
    $postData = Yii::$app->request->post('ReservationForm', []);

    if (empty($postData)) {
        return $this->notify(false, 'Données de réservation manquantes', 'danger');
    }

    $model->voyage_id = $postData['voyage_id'] ?? null;
    $model->nb_places = $postData['nb_places'] ?? null;

    if (!$model->validate()) {
        return $this->notify(false, 'Erreurs de validation', 'danger', [
            'errors' => $model->errors
        ]);
    }

    $reservation = $model->reserver();

    if ($reservation) {
        return $this->notify(true, 'Réservation confirmée avec succès !', 'success', [
            'reservationId' => $reservation->id
        ]);
    }

    return $this->notify(false, 'Erreur lors de la création de la réservation', 'danger', [
        'errors' => $model->errors
    ]);
}


     // ============================================================================
    // PART 13 : ACTION RÉSERVATION AVEC CORRESPONDANCE
    // ============================================================================
/**
 * Réservation d'un voyage avec correspondance (AJAX uniquement)
 * 
 * @return array Réponse JSON
 */
public function actionReserverCorrespondance()
{
    Yii::$app->response->format = Response::FORMAT_JSON;

    $postData = Yii::$app->request->post('ReservationForm', []);
    $voyageIds = $postData['voyage_ids'] ?? [];
    $nbPlaces = $postData['nb_places'] ?? null;

    if (empty($voyageIds) || !$nbPlaces || $nbPlaces < 1) {
        return $this->notify(false, 'Données manquantes ou invalides', 'danger');
    }

    // Décoder si c'est un string JSON
    if (is_string($voyageIds)) {
        $voyageIds = json_decode($voyageIds, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->notify(false, 'Format des IDs de voyage invalide', 'danger');
        }
    }

    if (!is_array($voyageIds) || count($voyageIds) < 2) {
        return $this->notify(false, 'Pour une correspondance, il faut au moins 2 voyages', 'danger');
    }

    $user = Yii::$app->user->identity;
    $reservations = [];
    $reservationIds = [];

    $transaction = Yii::$app->db->beginTransaction();

    try {
        foreach ($voyageIds as $voyageId) {
            $voyage = Voyage::findOne($voyageId);
            if (!$voyage) {
                return $this->notify(false, 'Voyage introuvable (ID: ' . $voyageId . ')', 'danger');
            }
            if ($voyage->getPlacesRestantes() < $nbPlaces) {
                return $this->notify(false, 'Pas assez de places disponibles pour le voyage ID: ' . $voyageId, 'danger');
            }
            if ($voyage->conducteur == $user->id) {
                return $this->notify(false, 'Vous ne pouvez pas réserver votre propre voyage', 'danger');
            }

            $reservation = new Reservation();
            $reservation->voyage = $voyageId;
            $reservation->voyageur = $user->id;
            $reservation->nbplaceresa = $nbPlaces;

            if (!$reservation->save()) {
                $transaction->rollBack();
                return $this->notify(false, 'Erreur lors de la réservation du voyage ID: ' . $voyageId, 'danger', [
                    'errors' => $reservation->errors
                ]);
            }

            $reservations[] = $reservation;
            $reservationIds[] = $reservation->id;
        }

        $transaction->commit();

        $message = count($voyageIds) - 1 === 1 
            ? 'Réservation avec 1 correspondance confirmée !' 
            : 'Réservation avec ' . (count($voyageIds) - 1) . ' correspondances confirmée !';

        return $this->notify(true, $message, 'success', [
            'nb_voyages' => count($voyageIds),
            'nb_correspondances' => count($voyageIds) - 1,
            'reservation_ids' => $reservationIds
        ]);

    } catch (\Exception $e) {
        $transaction->rollBack();
        Yii::error('Erreur réservation correspondance: ' . $e->getMessage(), 'reservation');
        return $this->notify(false, 'Une erreur technique est survenue: ' . $e->getMessage(), 'danger');
    }
}

    // ============================================================================
    // PART 14 : ACTION SUPPRESSION D'UNE RÉSERVATION
    // ============================================================================
/**
 * Action pour supprimer une réservation (AJAX uniquement)
 * 
 * @return array Réponse JSON
 */
public function actionSupprimerReservation()
{
    Yii::$app->response->format = Response::FORMAT_JSON;

    $reservationId = Yii::$app->request->post('reservation_id');

    if (!$reservationId) {
        return $this->notify(false, 'ID de réservation manquant', 'danger');
    }

    $reservation = Reservation::findOne($reservationId);

    if (!$reservation) {
        return $this->notify(false, 'Réservation non trouvée', 'danger');
    }

    if ($reservation->voyageur != Yii::$app->user->id) {
        return $this->notify(false, 'Non autorisé', 'danger');
    }

    try {
        if ($reservation->delete()) {
            return $this->notify(true, 'Réservation supprimée avec succès !', 'success');
        } else {
            return $this->notify(false, 'Erreur lors de la suppression', 'danger', [
                'errors' => $reservation->errors
            ]);
        }
    } catch (\Exception $e) {
        return $this->notify(false, 'Erreur technique: ' . $e->getMessage(), 'danger');
    }
}

 public function actionProposerVoyage()
{
    $user = Yii::$app->user->identity;

    if (Yii::$app->request->isPost) {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Vérifier que l'utilisateur est conducteur
        if (!$user->estConducteur()) {
            return $this->notify(false, 'Permis requis', 'danger');
        }

        $model = new VoyageForm();
        
        // CORRECTION : Charger manuellement les données au lieu de $model->load()
        $post = Yii::$app->request->post();
        
        // Debug : voir ce qui est reçu
        // Yii::debug('POST reçu: ' . print_r($post, true));
        
        // Chargez les données manuellement (noms des champs du formulaire)
        $model->trajet = $post['VoyageForm']['trajet'] ?? ($post['trajet'] ?? null);
        $model->heuredepart = $post['VoyageForm']['heuredepart'] ?? ($post['heuredepart'] ?? null);
        $model->idtypev = $post['VoyageForm']['idtypev'] ?? ($post['idtypev'] ?? null);
        $model->idmarquev = $post['VoyageForm']['idmarquev'] ?? ($post['idmarquev'] ?? null);
        $model->tarif = $post['VoyageForm']['tarif'] ?? ($post['tarif'] ?? null);
        $model->nbplacedispo = $post['VoyageForm']['nbplacedispo'] ?? ($post['nbplacedispo'] ?? null);
        $model->nbbagage = $post['VoyageForm']['nbbagage'] ?? ($post['nbbagage'] ?? null);
        $model->contraintes = $post['VoyageForm']['contraintes'] ?? ($post['contraintes'] ?? null);

        if ($voyage = $model->creerVoyage()) {
            return $this->notify(true, 'Voyage ' . $voyage->id . ' créé avec succès !', 'success', [
                'voyage_id' => $voyage->id
            ]);
        } else {
            $errorCount = count($model->errors);
            return $this->notify(false, 'Erreur (' . $errorCount . ' erreur' . ($errorCount > 1 ? 's' : '') . ')', 'danger', [
                'errors' => $model->errors,
                'error_count' => $errorCount,
            ]);
        }
    }

    // GET request - afficher le formulaire
    if (!$user->estConducteur()) {
        Yii::$app->session->setFlash('error', 'Permis requis');
        return $this->redirect(['site/profil']);
    }

    $model = new VoyageForm();
    $trajetList = $this->getTrajetList();
    $typeList = $this->getTypeList();
    $marqueList = $this->getMarqueList();

    return $this->render('proposer-voyage', [
        'model' => $model,
        'trajetList' => $trajetList,
        'typeList' => $typeList,
        'marqueList' => $marqueList,
    ]);
}

// ============================================================================
// PART 17 : ACTION ANNULER UN VOYAGE
// ============================================================================
public function actionAnnulerVoyage()
{
    Yii::$app->response->format = Response::FORMAT_JSON;

    $voyageId = Yii::$app->request->post('voyage_id');

    if (!$voyageId) {
        return $this->notify(false, 'ID de voyage manquant', 'danger');
    }

    $voyage = Voyage::findOne($voyageId);

    if (!$voyage) {
        return $this->notify(false, 'Voyage non trouvé', 'danger');
    }

    if ($voyage->conducteur != Yii::$app->user->id) {
        return $this->notify(false, 'Vous n\'êtes pas le conducteur de ce voyage', 'danger');
    }

    if (!$voyage->peutEtreAnnule()) {
        return $this->notify(false, 'Ce voyage ne peut pas être annulé', 'danger');
    }

    try {
        if ($voyage->annuler()) {
            return $this->notify(true, 'Voyage annulé avec succès', 'success');
        } else {
            return $this->notify(false, 'Erreur lors de l\'annulation', 'danger');
        }
    } catch (\Exception $e) {
        return $this->notify(false, 'Erreur: ' . $e->getMessage(), 'danger');
    }
}


// ============================================================================
// PART 18 : ACTION MES VOYAGES (LISTE DES VOYAGES PROPOSÉS)
// ============================================================================
  public function actionMesVoyages()
{
    $user = Yii::$app->user->identity;

    if (!$user->estConducteur()) {
        Yii::$app->session->setFlash('error', 'Réservé aux conducteurs');
        return $this->redirect(['site/profil']);
    }

    $voyages = Voyage::find()
        ->where(['conducteur' => $user->id])
        ->with(['trajetRelation', 'reservations', 'typeVehicule', 'marqueVehicule'])
        ->orderBy(['heuredepart' => SORT_ASC])
        ->all();

    return $this->render('mes-voyages', ['voyages' => $voyages]);
}


// ============================================================================
// PART 19 : ACTION DÉTAILS D'UN VOYAGE
// ============================================================================

public function actionVoyage($id)
{
    $voyage = Voyage::find()
        ->where(['id' => $id])
        ->with([
            'trajetRelation',
            'conducteurRelation',
            'typeVehicule',
            'marqueVehicule',
            'reservations.voyageurRelation'
        ])
        ->one();

    if (!$voyage) {
        throw new \yii\web\NotFoundHttpException('Voyage non trouvé');
    }

    $user = Yii::$app->user->identity;
    $estConducteur = $voyage->conducteur == $user->id;

    $aReservation = false;
    foreach ($voyage->reservations as $reservation) {
        if ($reservation->voyageur == $user->id) {
            $aReservation = true;
            break;
        }
    }

    if (!$estConducteur && !$aReservation) {
        Yii::$app->session->setFlash('error', 'Accès non autorisé');
        return $this->redirect(['site/profil']);
    }

    return $this->render('voyage', [
        'voyage' => $voyage,
        'estConducteur' => $estConducteur,
    ]);
}












    
    // ============================================================================
   // PART 20 : MÉTHODES PRIVÉES UTILITAIRES
   // ============================================================================
    
    // ======================================================================
    // MÉTHODES PRIVÉES D'AIDE pour un conducteur lorsque il veut proposer un voyage
    // ======================================================================
    
    /**
     * Recherche les voyages directs pour un trajet donné
     * 
     * @param Trajet $trajet Le trajet recherché
     * @param int $nbPersonnes Nombre de personnes
     * @return array Tableau de voyages directs
     */
   
    /**
     * Obtient la liste des trajets pour les listes déroulantes
     * 
     * @return array Liste formatée des trajets
     */
    private function getTrajetList()
    {
        $trajets = Trajet::find()->all();
        $trajetList = [];
        
        foreach ($trajets as $trajet) {
            $trajetList[$trajet->id] = "{$trajet->depart} → {$trajet->arrivee} ({$trajet->distance} km)";
        }
        
        return $trajetList;
    }
    
    /**
     * Obtient la liste des types de véhicules
     * 
     * @return array Liste des types
     */
    private function getTypeList()
    {
        $types = TypeVehicule::find()->all();
        $typeList = [];
        
        foreach ($types as $type) {
            $typeList[$type->id] = $type->typev;
        }
        
        return $typeList;
    }
    
    /**
     * Obtient la liste des marques de véhicules
     * 
     * @return array Liste des marques
     */
    private function getMarqueList()
    {
        $marques = MarqueVehicule::find()->all();
        $marqueList = [];
        
        foreach ($marques as $marque) {
            $marqueList[$marque->id] = $marque->marquev;
        }
        
        return $marqueList;
    }

    /**
 * Page de débogage pour tester les notifications
 * À ajouter dans SiteController.php
 * 
 * Accessible via: /site/debug
 */
public function actionDebug()
{
    return $this->render('debug');
}
}