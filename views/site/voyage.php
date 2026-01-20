<?php
use yii\helpers\Html;

$this->title = 'Détails du voyage - CERICar';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h2 class="h4 mb-0"><i class="fas fa-info-circle me-2"></i>Détails du voyage #<?= $voyage->id ?></h2>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <!-- Informations du voyage -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h4 class="card-title">
                                <i class="fas fa-route me-2"></i>
                                <?= Html::encode($voyage->trajetRelation->depart) ?> 
                                → 
                                <?= Html::encode($voyage->trajetRelation->arrivee) ?>
                            </h4>
                            
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <p><i class="fas fa-clock me-2"></i><strong>Heure de départ :</strong> <?= $voyage->heuredepart ?>h</p>
                                    <p><i class="fas fa-road me-2"></i><strong>Distance :</strong> <?= $voyage->trajetRelation->distance ?> km</p>
                                    <p><i class="fas fa-users me-2"></i><strong>Places :</strong> 
                                        <?= $voyage->getPlacesRestantes() ?> / <?= $voyage->nbplacedispo ?> disponibles
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p><i class="fas fa-car me-2"></i><strong>Véhicule :</strong> 
                                        <?= Html::encode($voyage->typeVehicule->typev ?? 'N/A') ?> 
                                        <?= Html::encode($voyage->marqueVehicule->marquev ?? '') ?>
                                    </p>
                                    <p><i class="fas fa-euro-sign me-2"></i><strong>Tarif :</strong> <?= $voyage->tarif ?> €/km/personne</p>
                                    <p><i class="fas fa-suitcase me-2"></i><strong>Bagages :</strong> <?= $voyage->nbbagage ?> par personne</p>
                                </div>
                            </div>
                            
                            <?php if ($voyage->contraintes): ?>
                                <div class="alert alert-warning mt-3">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Contraintes :</strong> <?= Html::encode($voyage->contraintes) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Réservations (si conducteur) -->
                    <?php if ($estConducteur && count($voyage->reservations) > 0): ?>
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h4 class="h5 mb-0"><i class="fas fa-users me-2"></i>Réservations</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Voyageur</th>
                                                <th>Places</th>
                                                <th>Contact</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($voyage->reservations as $reservation): ?>
                                                <tr>
                                                    <td>
                                                        <?= Html::encode($reservation->voyageurRelation->prenom ?? '') ?> 
                                                        <?= Html::encode($reservation->voyageurRelation->nom ?? '') ?><br>
                                                        <small class="text-muted">@<?= Html::encode($reservation->voyageurRelation->pseudo ?? '') ?></small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary"><?= $reservation->nbplaceresa ?></span>
                                                    </td>
                                                    <td>
                                                        <small><?= Html::encode($reservation->voyageurRelation->mail ?? '') ?></small>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-4">
                    <!-- Conducteur -->
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h4 class="h5 mb-0"><i class="fas fa-user-tie me-2"></i>Conducteur</h4>
                        </div>
                        <div class="card-body text-center">
                            <?php if ($voyage->conducteurRelation->photo): ?>
                                <img src="<?= Html::encode($voyage->conducteurRelation->photo) ?>" 
                                     class="rounded-circle mb-3" 
                                     style="width: 100px; height: 100px; object-fit: cover;" 
                                     alt="Photo du conducteur">
                            <?php else: ?>
                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mb-3 mx-auto" 
                                     style="width: 100px; height: 100px;">
                                    <i class="fas fa-user text-white" style="font-size: 40px;"></i>
                                </div>
                            <?php endif; ?>
                            
                            <h5><?= Html::encode($voyage->conducteurRelation->prenom . ' ' . $voyage->conducteurRelation->nom) ?></h5>
                            <p class="text-muted">@<?= Html::encode($voyage->conducteurRelation->pseudo) ?></p>
                            
                            <div class="text-start">
                                <p><i class="fas fa-star me-2 text-warning"></i> Conducteur vérifié</p>
                                <p><i class="fas fa-id-card me-2"></i> Permis : <?= Html::encode($voyage->conducteurRelation->permis) ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Coût estimé -->
                    <div class="card mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h4 class="h5 mb-0"><i class="fas fa-calculator me-2"></i>Coût estimé</h4>
                        </div>
                        <div class="card-body">
                            <p><strong>Par personne :</strong> <?= number_format($voyage->tarif * $voyage->trajetRelation->distance, 2) ?> €</p>
                            <p><strong>Pour 2 personnes :</strong> <?= number_format($voyage->tarif * $voyage->trajetRelation->distance * 2, 2) ?> €</p>
                            <p><strong>Pour 4 personnes :</strong> <?= number_format($voyage->tarif * $voyage->trajetRelation->distance * 4, 2) ?> €</p>
                            <hr>
                            <p class="mb-0"><small class="text-muted">Distance : <?= $voyage->trajetRelation->distance ?> km × <?= $voyage->tarif ?> €/km</small></p>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <?= Html::a('<i class="fas fa-arrow-left me-2"></i>Retour', 
                                    $estConducteur ? ['site/mes-voyages'] : ['site/profil'], 
                                    ['class' => 'btn btn-outline-secondary']
                                ) ?>
                                
                               
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>