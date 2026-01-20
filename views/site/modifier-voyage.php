<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Modifier un voyage - CERICar';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    <h2 class="h4 mb-0"><i class="fas fa-edit me-2"></i>Modifier le voyage</h2>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Information :</strong> Vous modifiez le voyage 
                        <strong><?= $voyage->trajetRelation->depart ?> → <?= $voyage->trajetRelation->arrivee ?></strong>
                        prévu à <strong><?= $voyage->heuredepart ?>h</strong> (demain).
                    </div>
                    
                    <?php $form = ActiveForm::begin([
                        'id' => 'modifier-voyage-form',
                        'enableClientValidation' => true,
                        'options' => ['class' => 'needs-validation'],
                    ]); ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?= $form->field($model, 'trajet')->dropDownList(
                                $trajetList,
                                [
                                    'class' => 'form-control',
                                    'prompt' => 'Sélectionnez un trajet',
                                    'required' => true
                                ]
                            )->label('<i class="fas fa-route me-1"></i> Trajet') ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <?= $form->field($model, 'heuredepart')->dropDownList(
                                array_combine(range(0, 23), array_map(function($h) {
                                    return sprintf('%02dh', $h);
                                }, range(0, 23))),
                                ['class' => 'form-control']
                            )->label('<i class="fas fa-clock me-1"></i> Heure de départ') ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?= $form->field($model, 'idtypev')->dropDownList(
                                $typeList,
                                [
                                    'class' => 'form-control',
                                    'prompt' => 'Type de véhicule'
                                ]
                            )->label('<i class="fas fa-car me-1"></i> Type de véhicule') ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <?= $form->field($model, 'idmarquev')->dropDownList(
                                $marqueList,
                                [
                                    'class' => 'form-control',
                                    'prompt' => 'Marque du véhicule'
                                ]
                            )->label('<i class="fas fa-trademark me-1"></i> Marque du véhicule') ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <?= $form->field($model, 'tarif')->textInput([
                                'type' => 'number',
                                'step' => '0.01',
                                'min' => '0',
                                'class' => 'form-control',
                                'placeholder' => '0.00',
                                'required' => true
                            ])->label('<i class="fas fa-euro-sign me-1"></i> Tarif (€/km/personne)') ?>
                        </div>
                        <div class="col-md-4 mb-3">
                            <?= $form->field($model, 'nbplacedispo')->textInput([
                                'type' => 'number',
                                'min' => '1',
                                'max' => '10',
                                'class' => 'form-control',
                                'placeholder' => '4',
                                'required' => true
                            ])->label('<i class="fas fa-users me-1"></i> Places disponibles') ?>
                        </div>
                        <div class="col-md-4 mb-3">
                            <?= $form->field($model, 'nbbagage')->textInput([
                                'type' => 'number',
                                'min' => '0',
                                'max' => '5',
                                'class' => 'form-control',
                                'placeholder' => '1'
                            ])->label('<i class="fas fa-suitcase me-1"></i> Bagages par personne') ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'contraintes')->textarea([
                            'rows' => 4,
                            'class' => 'form-control',
                            'placeholder' => 'Ex: Animaux autorisés, non-fumeur, pas de nourriture dans le véhicule...'
                        ])->label('<i class="fas fa-info-circle me-1"></i> Contraintes spéciales') ?>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Attention :</strong> La modification d'un voyage affecte toutes les réservations existantes.
                        Assurez-vous que les nouveaux paramètres conviennent à vos passagers.
                    </div>

                    <div class="d-flex justify-content-between">
                        <?= Html::a('<i class="fas fa-times me-2"></i> Annuler', ['site/voyage', 'id' => $voyage->id], [
                            'class' => 'btn btn-outline-secondary'
                        ]) ?>
                        
                        <?= Html::submitButton('<i class="fas fa-check-circle me-2"></i> Enregistrer les modifications', [
                            'class' => 'btn btn-warning',
                            'name' => 'modifier-button'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <?= Html::a('<i class="fas fa-arrow-left me-2"></i>Retour au voyage', ['site/voyage', 'id' => $voyage->id], [
                    'class' => 'btn btn-outline-secondary'
                ]) ?>
                <?= Html::a('<i class="fas fa-list me-2"></i>Mes voyages', ['site/mes-voyages'], [
                    'class' => 'btn btn-outline-info ms-2'
                ]) ?>
            </div>
        </div>
    </div>
</div>

<?php
// Inclure le fichier JS
$this->registerJsFile(Yii::$app->request->baseUrl . '/js/modifier-voyage.js', [
    'depends' => [\yii\web\JqueryAsset::class],
    'position' => $this::POS_END
]);
?>