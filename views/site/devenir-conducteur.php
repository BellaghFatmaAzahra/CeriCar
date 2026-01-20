<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Devenir Conducteur - CERICar';
$this->params['breadcrumbs'][] = $this->title;

$user = Yii::$app->user->identity;
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h3 class="h5 mb-0"><i class="fas fa-id-card me-2"></i>Devenir Conducteur</h3>
                </div>
                <div class="card-body">
                    <?php if ($user->permis): ?>
                        <div class="alert alert-success">
                            <h4><i class="fas fa-check-circle me-2"></i>Vous êtes déjà conducteur !</h4>
                            <p class="mb-0">
                                Votre numéro de permis : <strong><?= Html::encode($user->permis) ?></strong>
                            </p>
                        </div>
                        
                        <div class="text-center mt-4">
                            <?= Html::a('<i class="fas fa-car me-2"></i> Proposer un voyage', ['site/proposer-voyage'], [
                                'class' => 'btn btn-success btn-lg'
                            ]) ?>
                            <?= Html::a('<i class="fas fa-arrow-left me-2"></i> Retour au profil', ['site/profil'], [
                                'class' => 'btn btn-outline-secondary'
                            ]) ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <h4><i class="fas fa-info-circle me-2"></i>Pourquoi devenir conducteur ?</h4>
                            <ul class="mb-0">
                                <li>Partagez vos frais de voyage</li>
                                <li>Rencontrez d'autres voyageurs</li>
                                <li>Gagnez de l'argent en covoiturage</li>
                                <li>Voyagez en bonne compagnie</li>
                            </ul>
                        </div>
                        
                        <form method="post" action="<?= Url::to(['site/devenir-conducteur']) ?>">
                            <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                            
                            <div class="mb-3">
                                <label for="permis" class="form-label">Numéro de permis</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="permis" 
                                       name="permis" 
                                       placeholder="Ex: 123456789012"
                                       maxlength="12"
                                       required>
                                <div class="form-text">12 chiffres maximum, sans espaces</div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="accepte_reglement" 
                                           name="accepte_reglement" 
                                           value="1"
                                           required>
                                    <label class="form-check-label" for="accepte_reglement">
                                        Je certifie être titulaire d'un permis de conduire valide et être couvert par une assurance responsabilité civile
                                    </label>
                                </div>
                            </div>
                            
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <small>
                                    <strong>Important :</strong> En tant que conducteur, vous êtes responsable de la sécurité de vos passagers.
                                    Vous devez posséder un permis de conduire valide et une assurance adaptée au covoiturage.
                                </small>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <?= Html::a('<i class="fas fa-times me-2"></i> Annuler', ['site/profil'], [
                                    'class' => 'btn btn-outline-secondary me-md-2 ajax-link'
                                ]) ?>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check me-2"></i> Devenir Conducteur
                                </button>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-question-circle me-2"></i>Questions fréquentes</h5>
                                
                                <div class="accordion" id="faqAccordion">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                                Quelles sont mes responsabilités ?
                                            </button>
                                        </h2>
                                        <div id="collapseOne" class="accordion-collapse collapse">
                                            <div class="accordion-body">
                                                En tant que conducteur, vous êtes responsable de la sécurité des passagers et de votre véhicule.
                                                Vous devez vérifier que votre assurance couvre le covoiturage.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Format automatique du numéro de permis (chiffres uniquement)
    $('#permis').on('input', function() {
        var value = $(this).val().replace(/\D/g, '').substring(0, 12);
        $(this).val(value);
    });
});
</script>