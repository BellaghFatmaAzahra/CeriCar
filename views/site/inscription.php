<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Inscription - CERICar';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h2 class="h4 mb-0"><i class="fas fa-user-plus me-2"></i>Créer un compte</h2>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin([
                        'id' => 'inscription-form',
                        'enableClientValidation' => false,
                        'enableAjaxValidation' => false,
                        'options' => ['class' => 'needs-validation'],
                    ]); ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?= $form->field($model, 'nom')->textInput([
                                'maxlength' => true,
                                'class' => 'form-control',
                                'placeholder' => 'Votre nom'
                            ])->label('<i class="fas fa-user me-1"></i> Nom') ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <?= $form->field($model, 'prenom')->textInput([
                                'maxlength' => true,
                                'class' => 'form-control',
                                'placeholder' => 'Votre prénom'
                            ])->label('<i class="fas fa-user me-1"></i> Prénom') ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'pseudo')->textInput([
                            'maxlength' => true,
                            'class' => 'form-control',
                            'placeholder' => 'Choisissez un pseudo unique'
                        ])->label('<i class="fas fa-at me-1"></i> Pseudo') ?>
                        <small class="form-text text-muted">Ce pseudo sera votre identifiant de connexion</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <?= $form->field($model, 'pass')->passwordInput([
                                'class' => 'form-control',
                                'placeholder' => 'Mot de passe sécurisé'
                            ])->label('<i class="fas fa-lock me-1"></i> Mot de passe') ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <?= $form->field($model, 'confirm_pass')->passwordInput([
                                'class' => 'form-control',
                                'placeholder' => 'Retapez votre mot de passe'
                            ])->label('<i class="fas fa-lock me-1"></i> Confirmation') ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'mail')->textInput([
                            'type' => 'email',
                            'class' => 'form-control',
                            'placeholder' => 'email@exemple.com'
                        ])->label('<i class="fas fa-envelope me-1"></i> Adresse email') ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'photo')->textInput([
                            'maxlength' => true,
                            'class' => 'form-control',
                            'placeholder' => 'https://exemple.com/photo.jpg'
                        ])->label('<i class="fas fa-camera me-1"></i> Photo de profil') ?>
                        <small class="form-text text-muted">URL vers votre photo (optionnel)</small>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'permis')->textInput([
                            'maxlength' => true,
                            'class' => 'form-control',
                            'placeholder' => '123456789012'
                        ])->label('<i class="fas fa-id-card me-1"></i> Numéro de permis') ?>
                        <small class="form-text text-muted">Optionnel - nécessaire pour proposer des voyages (1-12 chiffres)</small>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        En vous inscrivant, vous acceptez les conditions d'utilisation de CERICar.
                    </div>

                    <div class="form-group">
                        <?= Html::submitButton('<i class="fas fa-check-circle me-2"></i>S\'inscrire', [
                            'class' => 'btn btn-primary btn-lg w-100',
                            'name' => 'inscription-button '
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                    <div class="text-center mt-4">
                        <p>Déjà inscrit ? <?= Html::a('Se connecter', ['site/connexion'], [
                            'class' => 'text-primary fw-bold ajax-link'
                        ]) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// CHARGER UNIQUEMENT inscription.js (utilities.js est déjà dans le layout)
$this->registerJsFile(Yii::$app->request->baseUrl . '/Js/inscription.js', [
    'depends' => [\yii\web\JqueryAsset::class],
    'position' => $this::POS_END
]);
?>