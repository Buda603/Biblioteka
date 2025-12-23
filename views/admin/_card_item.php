<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $model \app\models\BookCard */
?>
<div class="card h-100 shadow-sm border-0">
    <!-- Заголовок карточки -->
    <div class="card-header bg-light py-3">
        <div class="d-flex justify-content-between align-items-start">
            <div class="flex-grow-1">
                <h6 class="card-title mb-1 text-truncate" title="<?= Html::encode($model->title) ?>">
                    <?= Html::encode($model->title) ?>
                </h6>
                <p class="card-subtitle text-muted mb-0 small text-truncate">
                    <?= Html::encode($model->author) ?>
                </p>
            </div>
            <span class="badge bg-<?= $model->wish_or_share == 'Хочу' ? 'info' : 'primary' ?> ms-2">
                <?= $model->wish_or_share == 'Хочу' ? 'Ищет' : 'Предлагает' ?>
            </span>
        </div>
    </div>
    
    <!-- Тело карточки -->
    <div class="card-body d-flex flex-column">
        <!-- Изображение книги -->
        <div class="text-center mb-3" style="height: 180px; overflow: hidden;">
            <?php if ($model->image_path && file_exists(Yii::getAlias('@webroot') . $model->image_path)): ?>
                <?= Html::img($model->image_path, [
                    'class' => 'img-fluid rounded',
                    'style' => 'max-height: 180px; width: auto; object-fit: contain;',
                    'alt' => Html::encode($model->title)
                ]) ?>
            <?php else: ?>
                <div class="d-flex align-items-center justify-content-center h-100 bg-light rounded">
                    <div class="text-center">
                        <i class="fas fa-book fa-4x text-muted mb-2"></i>
                        <p class="small text-muted mb-0">Нет изображения</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Информация -->
        <div class="mb-3 flex-grow-1">
            <div class="mb-2">
                <span class="badge bg-light text-dark border">
                    <i class="fas fa-user me-1"></i>
                    <?= Html::encode($model->user->username ?? 'Неизвестно') ?>
                </span>
            </div>
            
            <?php if ($model->publisher): ?>
            <p class="mb-1 small">
                <i class="fas fa-building text-muted me-1"></i>
                <span class="text-muted">Изд-во:</span> 
                <span class="text-truncate d-inline-block" style="max-width: 150px;" 
                      title="<?= Html::encode($model->publisher) ?>">
                    <?= Html::encode($model->publisher) ?>
                </span>
            </p>
            <?php endif; ?>
            
            <?php if ($model->publish_year): ?>
            <p class="mb-1 small">
                <i class="fas fa-calendar text-muted me-1"></i>
                <span class="text-muted">Год:</span> <?= Html::encode($model->publish_year) ?>
            </p>
            <?php endif; ?>
            
            <p class="mb-1 small">
                <i class="fas fa-clock text-muted me-1"></i>
                <span class="text-muted">Создана:</span> 
                <?= Yii::$app->formatter->asDate($model->created_at, 'dd.MM.yy') ?>
            </p>
        </div>
        
        <!-- Кнопки действий -->
        <div class="mt-auto">
            <div class="d-grid gap-2">
                <?= Html::a('<i class="fas fa-eye me-1"></i> Просмотр', 
                    ['card-view', 'id' => $model->id], 
                    ['class' => 'btn btn-outline-info btn-sm w-100']
                ) ?>
                
                <div class="d-flex gap-2">
                    <?= Html::a('<i class="fas fa-check"></i>', 
                        ['publish', 'id' => $model->id], 
                        [
                            'class' => 'btn btn-success btn-sm flex-fill',
                            'title' => 'Опубликовать',
                            'data' => [
                                'confirm' => 'Опубликовать эту карточку?',
                                'method' => 'post',
                            ]
                        ]
                    ) ?>
                    
                    <?= Html::a('<i class="fas fa-times"></i>', 
                        ['reject', 'id' => $model->id], 
                        [
                            'class' => 'btn btn-danger btn-sm flex-fill',
                            'title' => 'Отклонить',
                        ]
                    ) ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Статус в футере -->
    <div class="card-footer bg-transparent border-top-0 pt-0">
        <div class="text-center">
            <span class="badge bg-warning px-3 py-2">
                <i class="fas fa-clock me-1"></i>На рассмотрении
            </span>
        </div>
    </div>
</div>

<style>
.admin-card-item {
    transition: all 0.3s ease;
}
.admin-card-item:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
.card {
    border-radius: 12px;
    overflow: hidden;
}
.card-header {
    border-bottom: 1px solid rgba(0,0,0,0.1);
}
</style>