<?php
use yii\helpers\Html;

$this->title = 'Accueil - CERICar';
?>

<!-- AJOUTE CETTE DIV OUVERTE -->
<div id="page-content">

    <div class="text-center py-5">
        <div class="jumbotron bg-primary text-white rounded p-5 mb-4">
            <h1 class="display-4 mb-3">
                <i class="fas fa-car fa-lg me-3"></i>
                Bienvenue sur CERICar
            </h1>
            <p class="lead mb-4">Trouvez votre covoiturage facilement et rapidement</p>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                <?= Html::a('<i class="fas fa-search me-2"></i>Rechercher un voyage', ['site/recherche'], [
                    'class' => 'btn btn-light btn-lg ajax-link'
                ]) ?>
            </div>
        </div>
        
        <div class="row mt-5">
            <?php if (Yii::$app->user->isGuest): ?>
                <!-- Utilisateur non connecté -->
                <div class="col-md-6 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                            <h3 class="card-title">Nouveau sur CERICar ?</h3>
                            <p class="card-text">Inscrivez-vous pour commencer à voyager</p>
                            <?= Html::a('S\'inscrire', ['site/inscription'], [
                                'class' => 'btn btn-primary ajax-link'
                            ]) ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <i class="fas fa-sign-in-alt fa-3x text-success mb-3"></i>
                            <h3 class="card-title">Déjà inscrit ?</h3>
                            <p class="card-text">Connectez-vous à votre compte</p>
                            <?= Html::a('Se connecter', ['site/connexion'], [
                                'class' => 'btn btn-success ajax-link'
                            ]) ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Utilisateur connecté -->
                <div class="col-12">
                    <div class="alert alert-info">
                        <h4><i class="fas fa-user-circle me-2"></i>Bonjour <?= Html::encode(Yii::$app->user->identity->prenom) ?> !</h4>
                        <p class="mb-3">Que souhaitez-vous faire aujourd'hui ?</p>
                        
                        <div class="d-flex gap-2 flex-wrap">
                            <?= Html::a('<i class="fas fa-search me-2"></i>Rechercher un voyage', ['site/recherche'], [
                                'class' => 'btn btn-primary ajax-link '
                            ]) ?>
                            
                            <?= Html::a('<i class="fas fa-user me-2"></i>Mon profil', ['site/profil'], [
                                'class' => 'btn btn-info ajax-link'
                            ]) ?>
                            
                            <?php if (Yii::$app->user->identity->estConducteur()): ?>
                                <?= Html::a('<i class="fas fa-plus-circle me-2"></i>Proposer un voyage', ['site/proposer-voyage'], [
                                    'class' => 'btn btn-success ajax-link'
                                ]) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Fonctionnalités -->
        <div class="row mt-5">
            <div class="col-md-4 mb-3">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <i class="fas fa-search fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Recherche facile</h5>
                        <p class="card-text">Trouvez rapidement des voyages disponibles</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <i class="fas fa-euro-sign fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Économique</h5>
                        <p class="card-text">Partagez les frais de voyage</p>
                        <?php if (Yii::$app->user->isGuest): ?>
                           
                        <?php else: ?>
                           
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <i class="fas fa-shield-alt fa-3x text-info mb-3"></i>
                        <h5 class="card-title">Sécurisé</h5>
                        <p class="card-text">Voyagez en toute confiance</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- AJOUTE CETTE DIV FERMÉE -->
</div>