<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Mon profil - CERICar';
$this->params['breadcrumbs'][] = $this->title;

$user = Yii::$app->user->identity;
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <!-- Carte profil -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h3 class="h5 mb-0"><i class="fas fa-user-circle me-2"></i>Profil</h3>
                </div>
                <div class="card-body text-center">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mb-3 mx-auto" 
                         style="width: 150px; height: 150px;">
                        <i class="fas fa-user text-white" style="font-size: 60px;"></i>
                    </div>
                    
                    <h4 class="mb-1"><?= Html::encode($user->prenom . ' ' . $user->nom) ?></h4>
                    <p class="text-muted mb-3">@<?= Html::encode($user->pseudo) ?></p>
                    
                    <div class="list-group list-group-flush">
                        <div class="list-group-item">
                            <i class="fas fa-envelope me-2 text-primary"></i>
                            <?= Html::encode($user->mail) ?>
                        </div>
                        
                        <?php if ($user->permis): ?>
                            <div class="list-group-item">
                                <i class="fas fa-id-card me-2 text-success"></i>
                                Permis: <?= Html::encode($user->permis) ?>
                            </div>
                            <div class="list-group-item">
                                <span class="badge bg-success p-2">
                                    <i class="fas fa-car me-1"></i> Conducteur
                                </span>
                            </div>
                        <?php else: ?>
                            <div class="list-group-item">
                                <span class="badge bg-info p-2">
                                    <i class="fas fa-user me-1"></i> Voyageur
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-4">
                        <?= Html::a('<i class="fas fa-sign-out-alt me-1"></i> Déconnexion', ['site/deconnexion'], [
                            'class' => 'btn btn-outline-danger',
                            'data' => [
                                'method' => 'post',
                                'confirm' => 'Voulez-vous vraiment vous déconnecter ?'
                            ]
                        ]) ?>
                    </div>
                </div>
            </div>
            
            <!-- Actions rapides -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h3 class="h5 mb-0"><i class="fas fa-bolt me-2"></i>Actions rapides</h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                       
                        
                        <?php if ($user->estConducteur()): ?>
                            <?= Html::a('<i class="fas fa-plus-circle me-2"></i> Proposer un voyage', ['site/proposer-voyage'], [
                                'class' => 'btn btn-success ajax-link'
                            ]) ?>
                            <?= Html::a('<i class="fas fa-list me-2"></i> Mes voyages', ['site/mes-voyages'], [
                                'class' => 'btn btn-outline-success ajax-link'
                            ]) ?>
                        <?php else: ?>
                          <?= Html::a('<i class="fas fa-id-card me-2"></i> Devenir conducteur', ['site/devenir-conducteur'], [
        'class' => 'btn btn-outline-secondary ajax-link',
    ]) ?>
<?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <!-- Mes réservations -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h3 class="h5 mb-0"><i class="fas fa-ticket-alt me-2"></i>Mes réservations</h3>
                    <span class="badge bg-light text-dark"><?= count($reservations) ?> réservation(s)</span>
                </div>
                <div class="card-body">
                    <?php if (empty($reservations)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-ticket-alt fa-4x text-muted mb-4"></i>
                            <h4 class="text-muted mb-3">Aucune réservation</h4>
                            <p class="text-muted mb-4">Vous n'avez pas encore réservé de voyage.</p>
                            <?= Html::a('Rechercher un voyage', ['site/recherche'], [
                                'class' => 'btn btn-primary btn-lg'
                            ]) ?>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Trajet</th>
                                        <th>Date</th>
                                        <th>Places</th>
                                        <th>Prix</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reservations as $reservation): 
                                        $voyage = $reservation->voyageRelation;
                                        $trajet = $voyage ? $voyage->trajetRelation : null;
                                        $prixTotal = $trajet && $voyage ? $voyage->tarif * $trajet->distance * $reservation->nbplaceresa : 0;
                                    ?>
                                        <tr id="reservation-<?= $reservation->id ?>">
                                            <td>
                                                <?php if ($trajet): ?>
                                                    <strong><?= Html::encode($trajet->depart) ?> → <?= Html::encode($trajet->arrivee) ?></strong><br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-clock me-1"></i><?= $voyage->heuredepart ?>h
                                                        <i class="fas fa-road ms-2 me-1"></i><?= $trajet->distance ?> km
                                                    </small>
                                                <?php else: ?>
                                                    <span class="text-muted">Trajet non disponible</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                Demain<br>
                                                <small class="text-muted"><?= date('d/m/Y', strtotime('+1 day')) ?></small>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary"><?= $reservation->nbplaceresa ?> place(s)</span>
                                            </td>
                                            <td>
                                                <strong><?= number_format($prixTotal, 2) ?> €</strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">Confirmée</span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <?php if ($voyage): ?>
                                                        <?= Html::a('<i class="fas fa-eye"></i>', ['site/voyage', 'id' => $voyage->id], [
                                                            'class' => 'btn btn-outline-primary',
                                                            'title' => 'Voir les détails du voyage '
                                                        ]) ?>
                                                    <?php endif; ?>
                                                    <button type="button" 
                                                            class="btn btn-outline-danger btn-supprimer"
                                                            data-id="<?= $reservation->id ?>"
                                                            title="Annuler cette réservation">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Note d'information -->
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            <small>
                                Vous pouvez annuler une réservation jusqu'à 2 heures avant le départ du voyage.
                                Les réservations annulées libèrent les places pour d'autres voyageurs.
                            </small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
           <!-- Mes voyages proposés (si conducteur) -->
<?php if ($user->estConducteur() && !empty($voyagesProposes)): ?>
    <div class="card">
        <div class="card-header bg-success text-white">
            <h3 class="h5 mb-0"><i class="fas fa-car me-2"></i>Mes voyages proposés</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Trajet</th>
                            <th>Heure</th>
                            <th>Places</th>
                            <th>Réservations</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($voyagesProposes as $voyage): 
                            $trajet = $voyage->trajetRelation;
                            $placesRestantes = $voyage->getPlacesRestantes();
                        ?>
                            <tr>
                                <td>
                                    <?= Html::encode($trajet->depart) ?> → <?= Html::encode($trajet->arrivee) ?><br>
                                    <small class="text-muted"><?= $trajet->distance ?> km</small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= $voyage->heuredepart ?>h</span>
                                </td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <?php 
                                        $pourcentage = $voyage->nbplacedispo > 0 ? 
                                            (($voyage->nbplacedispo - $placesRestantes) / $voyage->nbplacedispo) * 100 : 0;
                                        ?>
                                        <div class="progress-bar <?= $placesRestantes > 0 ? 'bg-success' : 'bg-danger' ?>" 
                                             role="progressbar" 
                                             style="width: <?= $pourcentage ?>%"
                                             aria-valuenow="<?= $pourcentage ?>" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small class="text-muted"><?= $placesRestantes ?> / <?= $voyage->nbplacedispo ?></small>
                                </td>
                                <td>
                                    <?php if (count($voyage->reservations) > 0): ?>
                                        <span class="badge bg-info">
                                            <?= count($voyage->reservations) ?> réservation(s)
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">Aucune</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= Html::a('<i class="fas fa-eye"></i>', ['site/voyage', 'id' => $voyage->id], [
                                        'class' => 'btn btn-sm btn-outline-primary',
                                        'title' => 'Voir les détails'
                                    ]) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Bouton pour voir toutes les réservations -->
            <div class="text-center mt-4">
                <?= Html::a(
                    '<i class="fas fa-calendar-alt me-2"></i>Voir toutes mes réservations',
                    'https://pedago.univ-avignon.fr/~uapv2400392/CeriCar/web/site/mes-voyages',
                    [
                        'class' => 'btn btn-primary btn-lg',
                        'target' => '_blank'
                    ]
                ) ?>
            </div>
        </div>
    </div>
<?php endif; ?>
        </div>
    </div>
</div>
<?php
// À la fin du fichier, APRÈS le HTML
use yii\web\JqueryAsset;

$this->registerJsFile(Yii::$app->request->baseUrl . '/js/profile.js', [
    'depends' => [JqueryAsset::class],
    'position' => $this::POS_END
]);
?>