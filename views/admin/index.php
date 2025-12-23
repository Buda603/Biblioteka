<?php
use yii\helpers\Html;
use yii\widgets\ListView;

$this->title = 'Панель администратора';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="admin-index">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <!-- Статистика -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Всего карточек</h5>
                    <h2 class="card-text"><?= $stats['total'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">На модерации</h5>
                    <h2 class="card-text"><?= $stats['pending'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Опубликовано</h5>
                    <h2 class="card-text"><?= $stats['published'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Пользователей</h5>
                    <h2 class="card-text"><?= $stats['users'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Карточки на модерации -->
    <h2>Карточки на модерации</h2>
    
    <?php if ($dataProvider->getTotalCount() == 0): ?>
        <div class="alert alert-info">
            Нет карточек для модерации
        </div>
    <?php else: ?>
        <div class="row">
            <?= ListView::widget([
                'dataProvider' => $dataProvider,
                'itemView' => '_card_item',
                'layout' => "{items}\n{pager}",
                'itemOptions' => [
                    'class' => 'col-lg-4 col-md-6 col-sm-12 mb-4',
                ],
                'pager' => [
                    'options' => ['class' => 'pagination justify-content-center mt-4'],
                    'linkOptions' => ['class' => 'page-link'],
                    'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link'],
                ],
            ]); ?>
        </div>
    <?php endif; ?>
    
    <!-- Меню админки -->
    <div class="mt-4">
        <h3>Быстрые действия</h3>
        <div class="d-flex flex-wrap gap-2">
            <?= Html::a('<i class="fas fa-book"></i> Все карточки', ['all-cards'], ['class' => 'btn btn-outline-primary']) ?>
            <?= Html::a('<i class="fas fa-home"></i> На сайт', ['site/index'], ['class' => 'btn btn-outline-info']) ?>
        </div>
    </div>
</div>

<style>
.admin-index .card {
    border-radius: 12px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.admin-index .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}
.admin-index .card-body {
    padding: 1.25rem;
}
.admin-index .card-title {
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.admin-index .card-text {
    font-size: 2rem;
    font-weight: bold;
}
</style>