<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Rechercher un voyage - CERICar';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container mt-4">
    <div class="row">
        <!-- Formulaire de recherche -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="h5 mb-0"><i class="fas fa-filter me-2"></i> Critères de recherche</h3>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin([
                        'id' => 'form-recherche',
                        'action' => ['site/recherche'],
                        'method' => 'post',
                        'options' => [
                            'class' => 'recherche-form',
                            'autocomplete' => 'off'
                        ]
                    ]); ?>

                    <div class="mb-3">
                        <?= Html::label('Ville de départ *', 'depart', ['class' => 'form-label fw-bold']) ?>
                        <?= Html::input('text', 'depart', $depart ?? '', [
                            'class' => 'form-control',
                            'placeholder' => 'Ex: Paris, Lyon, Marseille...',
                            'required' => true,
                            'id' => 'depart',
                            'autocomplete' => 'off'
                        ]) ?>
                    </div>

                    <div class="mb-3">
                        <?= Html::label('Ville d\'arrivée *', 'arrivee', ['class' => 'form-label fw-bold']) ?>
                        <?= Html::input('text', 'arrivee', $arrivee ?? '', [
                            'class' => 'form-control',
                            'placeholder' => 'Ex: Bordeaux, Lille, Toulouse...',
                            'required' => true,
                            'id' => 'arrivee',
                            'autocomplete' => 'off'
                        ]) ?>
                    </div>

                    <div class="mb-3">
                        <?= Html::label('Nombre de voyageurs *', 'nbPersonnes', ['class' => 'form-label fw-bold']) ?>
                        <?= Html::input('number', 'nbPersonnes', $nbPersonnes ?? 1, [
                            'class' => 'form-control', 
                            'min' => 1,
                            'max' => 10,
                            'required' => true,
                            'id' => 'nbPersonnes'
                        ]) ?>
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <?= Html::checkbox('avecCorrespondance', $avecCorrespondance ?? false, [
                                'id' => 'avecCorrespondance',
                                'class' => 'form-check-input'
                            ]) ?>
                            <label for="avecCorrespondance" class="form-check-label fw-bold">
                                <i class="fas fa-exchange-alt me-2"></i> Inclure les voyages avec correspondance
                            </label>
                        </div>
                    </div>

                    <div class="d-grid">
                        <?= Html::submitButton('<i class="fas fa-search me-2"></i> Rechercher des voyages', [
                            'class' => 'btn btn-primary btn-lg',
                            'id' => 'btn-recherche'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>

        <!-- Résultats -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h3 class="h5 mb-0 text-primary">
                        <i class="fas fa-route me-2"></i>
                        Résultats de recherche
                        <span id="resultats-count" class="badge bg-primary ms-2">
                            <?php 
                                $total = 0;
                                if (isset($voyagesDirects)) $total += count($voyagesDirects);
                                if (isset($voyagesCorrespondance)) $total += count($voyagesCorrespondance);
                                echo $total;
                            ?> voyage(s)
                        </span>
                    </h3>
                </div>
                <div class="card-body">
                    <div id="resultats">
                        <?php if (isset($voyagesDirects) && !empty($voyagesDirects)): ?>
                            <?= $this->render('_resultats', [
                                'voyagesDirects' => $voyagesDirects,
                                'voyagesCorrespondance' => $voyagesCorrespondance ?? [],
                                'nbPersonnes' => $nbPersonnes ?? 1
                            ]) ?>
                        <?php elseif (Yii::$app->request->isPost): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-search fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">Aucun résultat trouvé</h4>
                                <p class="text-muted">Essayez avec d'autres critères de recherche</p>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-search fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">Commencez votre recherche</h4>
                                <p class="text-muted">Remplissez le formulaire pour trouver des voyages disponibles</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Container pour notifications -->
<div id="notifications-container" style="position: fixed; top: 80px; right: 20px; z-index: 1050; max-width: 350px;"></div>