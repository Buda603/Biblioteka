<?php
use yii\helpers\Html;

/* @var $model \app\models\BookCard */
?>
<div class="card h-100 shadow-sm border-0">
    <!-- Заголовок с цветом по статусу -->
    <div class="card-header py-3 text-white 
        <?= $model->status_id == 1 ? 'bg-warning' : 
           ($model->status_id == 2 ? 'bg-success' : 
           ($model->status_id == 3 ? 'bg-danger' : 'bg-secondary')) ?>">
        <div class="d-flex justify-content-between align-items-center">
            <div class="flex-grow-1">
                <h6 class="card-title mb-1 text-truncate">
                    <?= Html::encode($model->title) ?>
                </h6>
                <p class="card-subtitle mb-0 small opacity-75 text-truncate">
                    <?= Html::encode($model->author) ?>
                </p>
            </div>
            <span class="badge bg-light text-dark ms-2">
                <?= $model->wish_or_share == 'Хочу' ? 'Ищет' : 'Предлагает' ?>
            </span>
        </div>
    </div>
    
    <!-- Тело карточки -->
    <div class="card-body d-flex flex-column">
        <!-- Изображение -->
        <div class="text-center mb-3" style="height: 150px; overflow: hidden;">
            <?php if ($model->image_path && file_exists(Yii::getAlias('@webroot') . $model->image_path)): ?>
                <?= Html::img($model->image_path, [
                    'class' => 'img-fluid rounded',
                    'style' => 'max-height: 150px; width: auto; object-fit: contain;',
                    'alt' => Html::encode($model->title)
                ]) ?>
            <?php else: ?>
                <div class="d-flex align-items-center justify-content-center h-100 bg-light rounded">
                    <i class="fas fa-book fa-3x text-muted"></i>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Информация -->
        <div class="mb-3 flex-grow-1">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-light text-dark border">
                    <i class="fas fa-user me-1"></i>
                    <?= Html::encode($model->user->username ?? 'Неизвестно') ?>
                </span>
                <span class="badge bg-info text-white">
                    ID: <?= $model->id ?>
                </span>
            </div>
            
            <?php if ($model->publisher): ?>
            <p class="mb-1 small">
                <i class="fas fa-building text-muted me-1"></i>
                <?= Html::encode($model->publisher) ?>
            </p>
            <?php endif; ?>
            
            <p class="mb-1 small">
                <i class="fas fa-calendar text-muted me-1"></i>
                <?= $model->publish_year ? Html::encode($model->publish_year) : 'Год не указан' ?>
            </p>
            
            <p class="mb-1 small">
                <i class="fas fa-clock text-muted me-1"></i>
                <?= Yii::$app->formatter->asDate($model->created_at, 'dd.MM.yy HH:mm') ?>
            </p>
            
            <?php if ($model->admin_comment): ?>
            <div class="mt-2 p-2 bg-light rounded small">
                <strong><i class="fas fa-comment me-1"></i>Комментарий:</strong>
                <p class="mb-0 text-truncate" title="<?= Html::encode($model->admin_comment) ?>">
                    <?= Html::encode(substr($model->admin_comment, 0, 50)) ?>...
                </p>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Кнопки действий -->
        <div class="mt-auto">
            <div class="d-grid gap-2">
                <?= Html::a('<i class="fas fa-eye me-1"></i> Подробнее', 
                    ['card-view', 'id' => $model->id], 
                    ['class' => 'btn btn-outline-info btn-sm w-100']
                ) ?>
                
                <?php if ($model->status_id == 1): ?>
                    <div class="d-flex gap-2">
                        <?= Html::a('<i class="fas fa-check"></i> Принять', 
                            ['publish', 'id' => $model->id], 
                            [
                                'class' => 'btn btn-success btn-sm flex-fill',
                                'data' => [
                                    'confirm' => 'Опубликовать эту карточку?',
                                    'method' => 'post',
                                ]
                            ]
                        ) ?>
                        
                        <?= Html::a('<i class="fas fa-times"></i> Отклонить', 
                            ['reject', 'id' => $model->id], 
                            [
                                'class' => 'btn btn-danger btn-sm flex-fill',
                            ]
                        ) ?>
                    </div>
                <?php endif; ?>
                
                <?= Html::a('<i class="fas fa-trash"></i> Удалить', 
                    ['card-delete', 'id' => $model->id], 
                    [
                        'class' => 'btn btn-outline-danger btn-sm w-100',
                        'data' => [
                            'confirm' => 'Удалить эту карточку?',
                            'method' => 'post',
                        ]
                    ]
                ) ?>
            </div>
        </div>
    </div>
    
    <!-- Статус в футере -->
    <div class="card-footer bg-transparent border-top-0 pt-0">
        <div class="d-flex justify-content-between align-items-center">
            <span class="badge 
                <?= $model->status_id == 1 ? 'bg-warning' : 
                   ($model->status_id == 2 ? 'bg-success' : 
                   ($model->status_id == 3 ? 'bg-danger' : 'bg-secondary')) ?> 
                px-3 py-1">
                <?= $model->getStatusName() ?>
            </span>
            
            <small class="text-muted">
                <?= Yii::$app->formatter->asRelativeTime($model->updated_at) ?>
            </small>
        </div>
    </div>
</div>

<style>
.admin-all-cards-item .card {
    transition: all 0.3s ease;
    border: none;
}
.admin-all-cards-item .card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}
</style>