<?php
namespace app\models;

use yii\db\ActiveRecord;

class Trajet extends ActiveRecord
{
    public static function tableName()
    {
        return 'fredouil.trajet';
    }

    public function rules()
    {
        return [
            [['depart', 'arrivee', 'distance'], 'required'],
            [['depart', 'arrivee'], 'string', 'max' => 25],
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'depart' => 'Ville de Départ',
            'arrivee' => 'Ville d\'Arrivée',
            'distance' => 'Distance (km)',
        ];
    }

    public static function getTrajet($depart, $arrivee)
    {
        return self::findOne([
            'depart' => $depart,
            'arrivee' => $arrivee
        ]);
    }

    public function getVoyages()
    {
        return $this->hasMany(Voyage::class, ['trajet' => 'id']);
    }

    /**
     * Recherche les voyages directs pour CE trajet
     */
    public function rechercherVoyagesDirects($nbPersonnes)
    {
        $resultats = [];
        $voyages = Voyage::getVoyagesByTrajetId($this->id);
        
        foreach ($voyages as $voyage) {
            $placesRestantes = $voyage->getPlacesRestantes();
            
            if ($voyage->nbplacedispo >= $nbPersonnes) {
                $resultats[] = [
                    'voyage' => $voyage,
                    'placesRestantes' => $placesRestantes,
                    'trajet' => $this,  
                    'coutTotal' => $voyage->tarif * $this->distance * $nbPersonnes,
                    'nbPersonnes' => $nbPersonnes,
                    'estDirect' => true,
                ];
            }
        }
        
        return $resultats;
    }

    /**
     * ✅ VERSION RÉCURSIVE - Trouve TOUTES les correspondances (2, 3, 4+ étapes)
     * 
     * Remplace l'ancienne version qui ne trouvait que 2 étapes
     */
    public static function rechercherCorrespondances($depart, $arrivee, $nbPersonnes)
    {
        $resultats = [];
        $villesVisitees = [];
        
        $trajetClass = \app\models\Trajet::class;
        $voyageClass = \app\models\Voyage::class;
        
        // Fonction récursive pour explorer TOUS les chemins possibles
        $chercher = function($villeActuelle, $destination, $itineraireActuel = []) 
                    use (&$chercher, $nbPersonnes, &$resultats, &$villesVisitees, $trajetClass, $voyageClass) {
            
            // Éviter les boucles infinies
            if (in_array($villeActuelle, $villesVisitees)) {
                return;
            }
            
            $villesVisitees[] = $villeActuelle;
            
            // ✅ Si on atteint la destination avec AU MOINS 2 étapes
            if ($villeActuelle == $destination && count($itineraireActuel) >= 2) {
                $resultats[] = [
                    'type' => 'correspondance',
                    'nombre_etapes' => count($itineraireActuel),
                    'etapes' => $itineraireActuel,
                    'cout_total' => array_sum(array_column($itineraireActuel, 'cout')),
                    'nbPersonnes' => $nbPersonnes,
                    'voyage_ids' => array_map(function($etape) {
                        return $etape['voyage']->id;
                    }, $itineraireActuel),
                ];
                
                array_pop($villesVisitees);
                return;
            }
            
            // Limiter la profondeur pour éviter les recherches trop longues
            if (count($itineraireActuel) >= 5) {
                array_pop($villesVisitees);
                return;
            }
            
            // Trouver tous les trajets partant de la ville actuelle
            $trajets = $trajetClass::find()
                ->where(['depart' => $villeActuelle])
                ->all();
            
            foreach ($trajets as $trajet) {
                $voyages = $voyageClass::getVoyagesByTrajetId($trajet->id);
                
                foreach ($voyages as $voyage) {
                    // Vérifier les places disponibles
                    if ($voyage->getPlacesRestantes() < $nbPersonnes) {
                        continue;
                    }
                    
                    // Vérifier la contrainte temporelle
                    $peutAjouter = true;
                    if (!empty($itineraireActuel)) {
                        $derniereEtape = end($itineraireActuel);
                        $heureArriveePrecedente = $derniereEtape['voyage']->heuredepart + 
                                                 ($derniereEtape['trajet']->distance / 60);
                        
                        if ($voyage->heuredepart <= $heureArriveePrecedente) {
                            $peutAjouter = false;
                        }
                    }
                    
                    if ($peutAjouter) {
                        $nouvelleEtape = [
                            'trajet' => $trajet,
                            'voyage' => $voyage,
                            'ordre' => count($itineraireActuel) + 1,
                            'places' => $voyage->getPlacesRestantes(),
                            'cout' => $voyage->tarif * $trajet->distance * $nbPersonnes,
                            'ville_correspondance' => $trajet->depart,
                        ];
                        
                        // ✅ RÉCURSION : Continue la recherche depuis l'arrivée
                        $chercher(
                            $trajet->arrivee,
                            $destination,
                            array_merge($itineraireActuel, [$nouvelleEtape])
                        );
                    }
                }
            }
            
            array_pop($villesVisitees);
        };
        
        // Lancer la recherche depuis la ville de départ
        $chercher($depart, $arrivee);
        
        return $resultats;
    }

    // Méthodes utilitaires
    public function getDureeEstimee()
    {
        return $this->distance;
    }

    public function getDureeFormatee()
    {
        $minutes = $this->getDureeEstimee();
        $heures = floor($minutes / 60);
        $minutesRestantes = $minutes % 60;
        
        if ($heures > 0) {
            return $heures . 'h ' . ($minutesRestantes > 0 ? $minutesRestantes . 'min' : '');
        }
        
        return $minutes . 'min';
    }

    public function getVoyagesDisponibles()
    {
        return $this->getVoyages()
            ->joinWith('reservations', false)
            ->select(['voyage.*', 'COALESCE(SUM(reservation.nbplaceresa), 0) as places_reservees'])
            ->groupBy('voyage.id')
            ->having('voyage.nbplacedispo > COALESCE(SUM(reservation.nbplaceresa), 0)')
            ->all();
    }
}