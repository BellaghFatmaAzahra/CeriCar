<?php
/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);
$this->registerCssFile('@web/css/site.css', [
    'depends' => [\yii\bootstrap5\BootstrapAsset::class]
]);




$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title><?= Html::encode($this->title) ?></title>
        <meta name="csrf-token" content="<?= Yii::$app->request->csrfToken ?>">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.2/css/all.min.css" 
          crossorigin="anonymous" />
    
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100" data-base-url="<?= Yii::$app->homeUrl ?>">

<?php $this->beginBody() ?>

<!-- Navigation -->
<?php
NavBar::begin([
    'brandLabel' => '<i class="fas fa-car me-2"></i>CERICar',
    'brandUrl' => ['/site/index'],
    'options' => ['class' => 'navbar navbar-expand-lg navbar-dark bg-primary'],
    'brandOptions' => ['class' => 'navbar-brand ajax-link']
]);

$menuItems = [
    ['label' => 'Accueil', 'url' => ['/site/index'], 'linkOptions' => ['class' => 'nav-link ajax-link']],
    ['label' => 'Rechercher', 'url' => ['/site/recherche'], 'linkOptions' => ['class' => 'nav-link ajax-link']], // ← AJOUTE ajax-link
];

if (Yii::$app->user->isGuest) {
    $menuItems[] = ['label' => 'Inscription', 'url' => ['/site/inscription'], 'linkOptions' => ['class' => 'nav-link ajax-link']];
    $menuItems[] = ['label' => 'Connexion', 'url' => ['/site/connexion'], 'linkOptions' => ['class' => 'nav-link ajax-link']];
} else {
    $user = Yii::$app->user->identity;
    
    if ($user->estConducteur()) {
        $menuItems[] = ['label' => 'Proposer un voyage', 'url' => ['/site/proposer-voyage'], 'linkOptions' => ['class' => 'nav-link ajax-link']];
        $menuItems[] = ['label' => 'Mes voyages', 'url' => ['/site/mes-voyages'], 'linkOptions' => ['class' => 'nav-link ajax-link']];
    }
    
    $menuItems[] = ['label' => 'Mon profil', 'url' => ['/site/profil'], 'linkOptions' => ['class' => 'nav-link ajax-link']];
    
    $menuItems[] = [
        'label' => '<i class="fas fa-sign-out-alt me-1"></i>Déconnexion (' . Html::encode($user->pseudo) . ')',
        'url' => ['/site/deconnexion'],
        'encode' => false,
        'linkOptions' => [
            'class' => 'nav-link logout-link',
            'data-method' => 'post'
        ]
    ];
}

echo Nav::widget([
    'options' => ['class' => 'navbar-nav ms-auto', 'id' => 'main-nav'],
    'items' => $menuItems,
]);

NavBar::end();
?>

<!-- Conteneur pour notifications -->
<div id="notifications-container" style="position: fixed; top: 80px; right: 20px; z-index: 9999;"></div>

<!-- Loader pour les transitions -->
<div id="page-loader" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 9998;">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Chargement...</span>
    </div>
</div>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container mt-4" id="page-content">
        <?= $content ?>
    </div>
</main>

<!-- Footer -->
<footer class="footer mt-auto py-3 bg-light">
    <div class="container text-center">
        <span class="text-muted">CERICar &copy; <?= date('Y') ?></span>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>