<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Mes voyages proposés - CERICar';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0"><i class="fas fa-car me-2"></i>Mes voyages proposés</h2>
            <?= Html::a('<i class="fas fa-plus-circle me-2"></i>Proposer un voyage', ['site/proposer-voyage'], [
                'class' => 'btn btn-light btn-sm ajax-link'
            ]) ?>
        </div>
        <div class="card-body">
            <?php if (empty($voyages)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-car fa-4x text-muted mb-4"></i>
                    <h4 class="text-muted mb-3">Aucun voyage proposé</h4>
                    <p class="text-muted mb-4">Vous n'avez pas encore proposé de voyage.</p>
                    
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Trajet</th>
                                <th>Départ</th>
                                <th>Véhicule</th>
                                <th>Places</th>
                                <th>Tarif</th>
                                <th>Réservations</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($voyages as $voyage): 
                                $trajet = $voyage->trajetRelation;
                                $placesRestantes = $voyage->getPlacesRestantes();
                                $estComplet = $placesRestantes <= 0;
                                $aReservations = count($voyage->reservations) > 0;
                            ?>
                                <tr id="voyage-<?= $voyage->id ?>">
                                    <td>
                                        <strong><?= Html::encode($trajet->depart) ?> → <?= Html::encode($trajet->arrivee) ?></strong><br>
                                        <small class="text-muted"><?= $trajet->distance ?> km</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?= $voyage->heuredepart ?>h</span><br>
                                        <small class="text-muted">Demain</small>
                                    </td>
                                    <td>
                                        <?php if ($voyage->typeVehicule): ?>
                                            <?= Html::encode($voyage->typeVehicule->typev) ?><br>
                                        <?php endif; ?>
                                        <?php if ($voyage->marqueVehicule): ?>
                                            <small class="text-muted"><?= Html::encode($voyage->marqueVehicule->marquev) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-2">
                                                <?php if ($estComplet): ?>
                                                    <span class="badge bg-danger">Complet</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success"><?= $placesRestantes ?> dispo.</span>
                                                <?php endif; ?>
                                            </div>
                                            <small class="text-muted">/ <?= $voyage->nbplacedispo ?></small>
                                        </div>
                                        <?php if ($voyage->nbbagage > 0): ?>
                                            <small class="text-muted d-block mt-1">
                                                <i class="fas fa-suitcase"></i> <?= $voyage->nbbagage ?> bagage(s)
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= $voyage->tarif ?> €/km</strong><br>
                                        <small class="text-muted">
                                            <?= number_format($voyage->tarif * $trajet->distance, 2) ?> €/pers
                                        </small>
                                    </td>
                                    <td>
                                        <?php if ($aReservations): ?>
                                            <span class="badge bg-info">
                                                <?= count($voyage->reservations) ?>
                                            </span><br>
                                            <small class="text-muted">
                                                <?php 
                                                $totalPlaces = 0;
                                                foreach ($voyage->reservations as $res) {
                                                    $totalPlaces += $res->nbplaceresa;
                                                }
                                                echo $totalPlaces . ' place(s)';
                                                ?>
                                            </small>
                                        <?php else: ?>
                                            <span class="text-muted">Aucune</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($estComplet): ?>
                                            <span class="badge bg-danger">Complet</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Disponible</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <?= Html::a('<i class="fas fa-eye"></i>', ['site/voyage', 'id' => $voyage->id], [
                                                'class' => 'btn btn-outline-primary',
                                                'title' => 'Voir les détails'
                                            ]) ?>
                                            
                                            <?php if (!$aReservations): ?>
                                                <?= Html::a('<i class="fas fa-edit"></i>', ['site/modifier-voyage', 'id' => $voyage->id], [
                                                    'class' => 'btn btn-outline-warning',
                                                    'title' => 'Modifier le voyage'
                                                ]) ?>
                                            <?php endif; ?>
                                            
                                            <?php if (!$aReservations): ?>
                                                <button type="button" 
                                                        class="btn btn-outline-danger btn-annuler-voyage"
                                                        data-voyage-id="<?= $voyage->id ?>"
                                                        title="Annuler ce voyage">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="button" 
                                                        class="btn btn-outline-secondary"
                                                        title="Impossible d'annuler (réservations)"
                                                        disabled>
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Statistiques -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="alert alert-info">
                            <i class="fas fa-chart-bar me-2"></i>
                            <strong>Statistiques :</strong>
                            <ul class="mb-0 mt-2">
                                <li><?= count($voyages) ?> voyage(s) proposé(s)</li>
                                <li>
                                    <?php 
                                    $totalReservations = 0;
                                    $totalPlacesReservees = 0;
                                    foreach ($voyages as $voyage) {
                                        $totalReservations += count($voyage->reservations);
                                        foreach ($voyage->reservations as $res) {
                                            $totalPlacesReservees += $res->nbplaceresa;
                                        }
                                    }
                                    ?>
                                    <?= $totalReservations ?> réservation(s) totale(s)
                                </li>
                                <li><?= $totalPlacesReservees ?> place(s) réservée(s)</li>
                            </ul>
                        </div>
                    </div>
                   
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Conteneur pour les notifications -->
<div id="notifications-container" class="position-fixed top-0 end-0 p-3" style="z-index: 1050;"></div>

<?php
// Inclure le fichier JS
$this->registerJsFile(Yii::$app->request->baseUrl . '/js/mes-voyages.js', [
    'depends' => [\yii\web\JqueryAsset::class],
    'position' => $this::POS_END
]);
?>