<?php
use yii\helpers\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

$appName = 'Буквоежка';
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { padding-top: 70px; }
        @media (max-width: 390px) {
            .container { padding: 0 10px; }
            .btn { padding: 0.375rem 0.75rem; }
            h1 { font-size: 1.5rem; }
        }
        .book-card { transition: transform 0.3s; }
        .book-card:hover { transform: translateY(-5px); }
    </style>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<?php
NavBar::begin([
    'brandLabel' => $appName,
    'brandUrl' => Yii::$app->homeUrl,
    'options' => ['class' => 'navbar-dark bg-dark fixed-top navbar-expand-lg'],
]);

$menuItems = [
    ['label' => 'Главная', 'url' => ['/site/index']],
];

if (!Yii::$app->user->isGuest) {
    $menuItems[] = ['label' => 'Мои карточки', 'url' => ['/card/index']];
    $menuItems[] = ['label' => 'Добавить книгу', 'url' => ['/card/create']];
    
    // Проверяем, является ли пользователь администратором
    $user = Yii::$app->user->identity;
    if ($user && isset($user->is_admin) && $user->is_admin == 1) {
        $menuItems[] = ['label' => 'Админ-панель', 'url' => ['/admin/index']];
    }
    
    $menuItems[] = '<li class="nav-item">'
        . Html::beginForm(['/site/logout'], 'post', ['class' => 'form-inline'])
        . Html::submitButton(
            'Выйти (' . Yii::$app->user->identity->username . ')',
            ['class' => 'nav-link btn btn-link logout']
        )
        . Html::endForm()
        . '</li>';
} else {
    $menuItems[] = ['label' => 'Регистрация', 'url' => ['/site/signup']];
    $menuItems[] = ['label' => 'Вход', 'url' => ['/site/login']];
}

echo Nav::widget([
    'options' => ['class' => 'navbar-nav ms-auto'],
    'items' => $menuItems,
]);
NavBar::end();
?>

<div class="container">
    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mt-3">
            <?= Yii::$app->session->getFlash('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (Yii::$app->session->hasFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mt-3">
            <?= Yii::$app->session->getFlash('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?= $content ?>
</div>

<footer class="footer mt-5 py-3 bg-light">
    <div class="container">
        <p class="text-center text-muted mb-0">&copy; <?= $appName ?> <?= date('Y') ?></p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Анимация для уведомлений
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            setTimeout(function() {
                bsAlert.close();
            }, 5000);
        });
    }, 1000);
    
    // Слайдер на главной странице
    var carousel = document.querySelector('.carousel');
    if (carousel) {
        var carouselInstance = new bootstrap.Carousel(carousel, {
            interval: 2000
        });
    }
});
</script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>