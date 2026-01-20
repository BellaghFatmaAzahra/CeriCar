<?php
use yii\helpers\Html;
use yii\helpers\Url;

$hasDirectResults = !empty($voyagesDirects);
$hasCorrespondanceResults = !empty($voyagesCorrespondance);
// Enregistrer le CSS
$this->registerCssFile('@web/css/site.css', ['depends' => [\yii\bootstrap5\BootstrapAsset::class]]);
?>

<div class="resultats-section">
    <?php if ($hasDirectResults || $hasCorrespondanceResults): ?>
        
        <!-- SECTION VOYAGES DIRECTS -->
        <?php if ($hasDirectResults): ?>
        <h3 class="section-title">
            <i class="fas fa-bus"></i> Voyages directs
            <span class="badge bg-primary ms-2"><?= count($voyagesDirects) ?></span>
        </h3>
        <div class="voyages-list">
            <?php foreach ($voyagesDirects as $r): 
                $places = $r['placesRestantes'];
                $nbPersonnesDemandees = $r['nbPersonnes'] ?? ($nbPersonnes ?? 1);
                $estComplet = $places < $nbPersonnesDemandees;
                $cardClass = $estComplet ? 'voyage-card voyage-card-complet' : 'voyage-card';
            ?>
                <div class="<?= $cardClass ?>" data-voyage-id="<?= $r['voyage']->id ?>">
                    <!-- En-tête -->
                    <div class="voyage-header">
                        <div class="voyage-route">
                            <h3 class="voyage-title">
                                <i class="fas fa-map-marker-alt"></i>
                                <?= Html::encode($r['trajet']->depart) ?>
                                <span class="fleche">→</span>
                                <i class="fas fa-flag-checkered"></i>
                                <?= Html::encode($r['trajet']->arrivee) ?>
                            </h3>
                            <span class="direct-badge">
                                <i class="fas fa-bolt"></i> DIRECT
                            </span>
                        </div>
                        <div class="voyage-price">
                            <div class="price-value"><?= number_format($r['coutTotal'] ?? 0, 2) ?> €</div>
                            <div class="price-label">Prix total</div>
                        </div>
                    </div>
                    
                    <!-- Détails du voyage -->
                    <div class="voyage-details">
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="detail-content">
                                <span class="detail-label">Heure de départ</span>
                              <span class="detail-value"><?= sprintf('%02d', $r['voyage']->heuredepart) ?>h</span>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-road"></i>
                            </div>
                            <div class="detail-content">
                                <span class="detail-label">Distance</span>
                                <span class="detail-value"><?= $r['trajet']->distance ?> km</span>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-car"></i>
                            </div>
                            <div class="detail-content">
                                <span class="detail-label">Capacité véhicule</span>
                                <span class="detail-value"><?= $r['voyage']->nbplacedispo ?> places</span>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas <?= $estComplet ? 'fa-times-circle' : 'fa-check-circle' ?>"></i>
                            </div>
                            <div class="detail-content">
                                <span class="detail-label">Disponibilité</span>
                                <span class="detail-value">
                                    <?php if ($estComplet): ?>
                                        <span class="badge-complet">
                                            <i class="fas fa-times-circle"></i> COMPLET
                                            <small><?= $places ?> place<?= $places > 1 ? 's' : '' ?> / <?= $nbPersonnesDemandees ?> demandée<?= $nbPersonnesDemandees > 1 ? 's' : '' ?></small>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-disponible">
                                            <i class="fas fa-check-circle"></i> <?= $places ?> place<?= $places > 1 ? 's' : '' ?>
                                        </span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-euro-sign"></i>
                            </div>
                            <div class="detail-content">
                                <span class="detail-label">Tarif unitaire</span>
                                <span class="detail-value"><?= $r['voyage']->tarif ?> €/km/pers</span>
                            </div>
                        </div>

                        <?php if (!empty($r['voyage']->contraintes)): ?>
                        <div class="detail-item detail-contraintes">
                            <div class="detail-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="detail-content">
                                <span class="detail-label">Contraintes</span>
                                <span class="detail-value"><?= Html::encode($r['voyage']->contraintes) ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Bouton d'action -->
                    <div class="voyage-actions">
                        <?php if (!$estComplet): ?>
                            <?php if (Yii::$app->user->isGuest): ?>
                                <button class="btn-reserver-guest" 
                                        onclick="window.location.href='<?= Url::to(['site/connexion']) ?>'">
                                    <i class="fas fa-sign-in-alt"></i> Connectez-vous pour réserver
                                </button>
                            <?php else: ?>
                                <button class="btn-reserver" 
                                        data-voyage-id="<?= $r['voyage']->id ?>"
                                        data-nb-places="<?= $nbPersonnesDemandees ?>">
                                    <i class="fas fa-calendar-check"></i> Réserver ce voyage
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn-indisponible" disabled>
                                <i class="fas fa-ban"></i> Complet - Pas assez de places
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <!-- SECTION VOYAGES AVEC CORRESPONDANCE -->
        <?php if ($hasCorrespondanceResults): ?>
        <h3 class="section-title section-title-correspondance">
            <i class="fas fa-exchange-alt"></i> Voyages avec correspondance
            <span class="badge bg-info ms-2"><?= count($voyagesCorrespondance) ?></span>
        </h3>
        
        <?php 
        // DEBUG : Afficher la structure des données
        // echo "<pre style='background:#f0f0f0;padding:10px;margin:10px 0;'>";
        // echo "Structure des correspondances:\n";
        // foreach ($voyagesCorrespondance as $i => $c) {
        //     echo "Correspondance #" . ($i+1) . ":\n";
        //     echo "  - Clés: " . implode(", ", array_keys($c)) . "\n";
        //     if (isset($c['etapes'])) {
        //         echo "  - Nombre d'étapes: " . count($c['etapes']) . "\n";
        //     }
        // }
        // echo "</pre>";
        ?>
        <div class="voyages-list-correspondance">
            <?php foreach ($voyagesCorrespondance as $c): 
                // Vérifier les places pour TOUTES les étapes
                $assezDePlaces = true;
                $etapesCompletes = [];
                
                foreach ($c['etapes'] as $etapeIndex => $etape) {
                    $placesEtape = $etape['places'] ?? 0;
                    $nbPersonnes = $c['nbPersonnes'] ?? 1;
                    
                    if ($placesEtape < $nbPersonnes) {
                        $assezDePlaces = false;
                        $etapesCompletes[] = $etapeIndex + 1;
                    }
                }
                
                $cardClass = $assezDePlaces ? 'voyage-card-correspondance' : 'voyage-card-correspondance voyage-card-complet';
                
                // Calculs globaux
                $distanceTotale = 0;
                $dureeTotale = 0;
                $attenteTotale = 0;
                $nbEtapes = count($c['etapes']);
                
                // Récupérer le chemin complet
                $villes = [];
                foreach ($c['etapes'] as $etape) {
                    if (empty($villes)) {
                        $villes[] = $etape['trajet']->depart;
                    }
                    $villes[] = $etape['trajet']->arrivee;
                }
            ?>
                <div class="<?= $cardClass ?>">
                    <!-- En-tête avec le trajet complet -->
                    <div class="voyage-header-correspondance">
                        <div class="voyage-route-correspondance">
                            <h3 class="voyage-title-correspondance">
                                <?php for ($i = 0; $i < count($villes); $i++): ?>
                                    <i class="fas fa-<?= $i == 0 ? 'map-marker-alt' : ($i == count($villes)-1 ? 'flag-checkered' : 'exchange-alt') ?>"></i>
                                    <?= Html::encode($villes[$i]) ?>
                                    <?php if ($i < count($villes) - 1): ?>
                                        <span class="fleche">→</span>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </h3>
                            <span class="correspondance-badge">
                                <i class="fas fa-exchange-alt"></i> <?= $nbEtapes ?> ÉTAPE<?= $nbEtapes > 1 ? 'S' : '' ?>
                            </span>
                        </div>
                        <div class="voyage-price-correspondance">
                            <div class="price-value-correspondance"><?= number_format($c['cout_total'] ?? 0, 2) ?> €</div>
                            <div class="price-label-correspondance">Prix total</div>
                        </div>
                    </div>
                    
                    <!-- Détails de TOUTES les étapes -->
                    <div class="correspondance-container">
                        <?php foreach ($c['etapes'] as $etapeIndex => $etape): 
                            $trajet = $etape['trajet'];
                            $voyage = $etape['voyage'];
                            $placesEtape = $etape['places'] ?? 0;
                            $nbPersonnes = $c['nbPersonnes'] ?? 1;
                            $estCompletEtape = $placesEtape < $nbPersonnes;
                            
                            $distanceTotale += $trajet->distance;
                            $dureeEtape = $trajet->distance / 60;
                            $dureeTotale += $dureeEtape;
                        ?>
                            
                            <?php if ($etapeIndex > 0): 
                                // Afficher la correspondance entre les étapes
                                $prevEtape = $c['etapes'][$etapeIndex - 1];
                                $prevVoyage = $prevEtape['voyage'];
                                $prevTrajet = $prevEtape['trajet'];
                                $heureArriveePrec = $prevVoyage->heuredepart + ($prevTrajet->distance / 60);
                                $attente = $voyage->heuredepart - $heureArriveePrec;
                                $attenteTotale += $attente;
                            ?>
                            <div class="correspondance-info">
                                <div class="correspondance-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="correspondance-content">
                                    <div class="correspondance-title">Correspondance à <?= Html::encode($trajet->depart) ?></div>
                                    <div class="correspondance-details">
                                        <span>Attente: <?= number_format($attente, 1) ?>h</span>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Détails de l'étape -->
                            <div class="voyage-correspondance voyage-correspondance-<?= $etapeIndex + 1 ?>">
                                <div class="voyage-correspondance-header">
                                    <h4><i class="fas fa-car"></i> Étape <?= $etapeIndex + 1 ?></h4>
                                    <span class="voyage-distance"><?= $trajet->distance ?> km</span>
                                </div>
                                <div class="voyage-correspondance-details">
                                    <div class="detail-item-correspondance">
                                        <span class="detail-label-correspondance">Départ:</span>
                                        <span class="detail-value-correspondance"><?= $voyage->heuredepart ?>h</span>
                                    </div>
                                    <div class="detail-item-correspondance">
                                        <span class="detail-label-correspondance">Trajet:</span>
                                        <span class="detail-value-correspondance">
                                            <?= Html::encode($trajet->depart) ?> → <?= Html::encode($trajet->arrivee) ?>
                                        </span>
                                    </div>
                                    <div class="detail-item-correspondance">
                                        <span class="detail-label-correspondance">Durée:</span>
                                        <span class="detail-value-correspondance"><?= number_format($dureeEtape, 1) ?>h</span>
                                    </div>
                                    <div class="detail-item-correspondance">
                                        <span class="detail-label-correspondance">Places:</span>
                                        <span class="detail-value-correspondance <?= $estCompletEtape ? 'text-danger' : 'text-success' ?>">
                                            <?= $placesEtape ?> disponible<?= $placesEtape > 1 ? 's' : '' ?>
                                            <?php if ($estCompletEtape): ?>
                                                <small>(Manque <?= $nbPersonnes - $placesEtape ?>)</small>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <div class="detail-item-correspondance">
                                        <span class="detail-label-correspondance">Coût étape:</span>
                                        <span class="detail-value-correspondance"><?= number_format($etape['cout'] ?? 0, 2) ?> €</span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Résumé global -->
                    <div class="correspondance-summary">
                        <div class="summary-item">
                            <i class="fas fa-road"></i>
                            <span>Distance totale: <?= $distanceTotale ?> km</span>
                        </div>
                        <div class="summary-item">
                            <i class="fas fa-clock"></i>
                            <span>Durée totale: <?= number_format($dureeTotale + $attenteTotale, 1) ?>h (dont <?= number_format($attenteTotale, 1) ?>h d'attente)</span>
                        </div>
                        <div class="summary-item">
                            <i class="fas fa-euro-sign"></i>
                            <span>Prix par personne: <?= number_format(($c['cout_total'] ?? 0) / ($c['nbPersonnes'] ?? 1), 2) ?> €</span>
                        </div>
                    </div>
                    
                    <!-- Bouton d'action -->
                    <div class="voyage-actions-correspondance">
                       <?php if ($assezDePlaces): ?>
    <?php if (Yii::$app->user->isGuest): ?>
        <button class="btn-reserver-guest" 
                onclick="window.location.href='<?= Url::to(['site/connexion']) ?>'">
            <i class="fas fa-sign-in-alt"></i> Connectez-vous pour réserver
        </button>
    <?php else: ?>
        <?php
        // Extraire TOUS les IDs de voyages de l'itinéraire
        $voyageIds = array_map(function($etape) {
            return $etape['voyage']->id;
        }, $c['etapes']);
        ?>
        <button class="btn-reserver-correspondance" 
                data-voyage-ids='<?= json_encode($voyageIds) ?>'
                data-nb-places="<?= $c['nbPersonnes'] ?? 1 ?>"
                data-nb-etapes="<?= $nbEtapes ?>">
            <i class="fas fa-calendar-check"></i> 
            Réserver cet itinéraire (<?= $nbEtapes ?> étape<?= $nbEtapes > 1 ? 's' : '' ?>)
        </button>
    <?php endif; ?>
<?php else: ?>
    <button class="btn-indisponible" disabled>
        <i class="fas fa-ban"></i> Complet - Pas assez de places
        <?php if (!empty($etapesCompletes)): ?>
            <small>(Étape<?= count($etapesCompletes) > 1 ? 's' : '' ?> <?= implode(', ', $etapesCompletes) ?>)</small>
        <?php endif; ?>
    </button>
<?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
    <?php else: ?>
        <!-- Aucun résultat -->
        <div class="no-results">
            <div class="no-results-icon">
                <i class="fas fa-search"></i>
            </div>
            <h3>Aucun voyage trouvé</h3>
            <p>Aucun véhicule ne peut accueillir <strong><?= $nbPersonnes ?? 1 ?></strong> personne<?= ($nbPersonnes ?? 1) > 1 ? 's' : '' ?> pour ce trajet</p>
            <div class="no-results-suggestion">
                <i class="fas fa-lightbulb"></i>
                Essayez avec un nombre de voyageurs différent
            </div>
        </div>
    <?php endif; ?>
</div>