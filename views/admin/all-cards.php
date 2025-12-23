<?php
use yii\helpers\Html;
use yii\widgets\ListView;

$this->title = 'Все карточки';
$this->params['breadcrumbs'][] = ['label' => 'Админ-панель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="admin-all-cards">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= Html::encode($this->title) ?></h1>
        <div class="btn-group">
            <?= Html::a('<i class="fas fa-arrow-left"></i> Назад', ['index'], ['class' => 'btn btn-outline-primary']) ?>
        </div>
    </div>
    
    <!-- Фильтры статусов -->
    <div class="mb-4">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <?= Html::a('Все', ['all-cards', 'status' => ''], [
                'class' => 'btn btn-sm ' . (!$status ? 'btn-primary' : 'btn-outline-primary')
            ]) ?>
            <?= Html::a('На рассмотрении', ['all-cards', 'status' => 'pending'], [
                'class' => 'btn btn-sm ' . ($status == 'pending' ? 'btn-warning' : 'btn-outline-warning')
            ]) ?>
            <?= Html::a('Опубликовано', ['all-cards', 'status' => 'published'], [
                'class' => 'btn btn-sm ' . ($status == 'published' ? 'btn-success' : 'btn-outline-success')
            ]) ?>
            <?= Html::a('Отклонено', ['all-cards', 'status' => 'rejected'], [
                'class' => 'btn btn-sm ' . ($status == 'rejected' ? 'btn-danger' : 'btn-outline-danger')
            ]) ?>
        </div>
    </div>
    
    <?php if ($dataProvider->getTotalCount() == 0): ?>
        <div class="alert alert-info">
            Карточек не найдено
        </div>
    <?php else: ?>
        <div class="row">
            <?= ListView::widget([
                'dataProvider' => $dataProvider,
                'itemView' => '_all_cards_item',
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
</div>

<style>
.admin-all-cards .btn-group {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>