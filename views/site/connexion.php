<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Connexion - CERICar';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h2 class="h4 mb-0"><i class="fas fa-sign-in-alt me-2"></i>Connexion</h2>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin([
                        'id' => 'connexion-form',
                        'options' => ['class' => 'needs-validation'],
                    ]); ?>

                    <div class="mb-3">
                        <?= $form->field($model, 'pseudo')->textInput([
                            'maxlength' => true,
                            'class' => 'form-control',
                            'placeholder' => 'Votre pseudo',
                            'autofocus' => true
                        ])->label('<i class="fas fa-user me-1"></i> Pseudo') ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'pass')->passwordInput([
                            'class' => 'form-control',
                            'placeholder' => 'Votre mot de passe'
                        ])->label('<i class="fas fa-key me-1"></i> Mot de passe') ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'rememberMe')->checkbox([
                            'class' => 'form-check-input'
                        ])->label('Se souvenir de moi') ?>
                    </div>

                    <div class="form-group">
                        <?= Html::submitButton('<i class="fas fa-sign-in-alt me-2"></i>Se connecter', [
                            'class' => 'btn btn-primary btn-lg w-100',
                            'name' => 'connexion-button'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                    <div class="text-center mt-4">
                        <p>Pas encore de compte ? <?= Html::a('S\'inscrire', ['site/inscription'], [
                            'class' => 'text-primary fw-bold ajax-link'
                        ]) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php

?>