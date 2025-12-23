<?php
use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Мои карточки';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card-index">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= Html::encode($this->title) ?></h1>
        <?= Html::a('Добавить книгу', ['create'], ['class' => 'btn btn-success']) ?>
    </div>
    
    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= Yii::$app->session->getFlash('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (Yii::$app->session->hasFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= Yii::$app->session->getFlash('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="mb-3">
        <?= Html::a('Активные карточки', ['index'], ['class' => 'btn btn-outline-primary active']) ?>
        <?= Html::a('Архив', ['archived'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>
    
    <?php if ($dataProvider->getTotalCount() == 0): ?>
    <?php else: ?>
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-striped table-bordered'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                'author',
                'title',
                [
                    'attribute' => 'wish_or_share',
                    'label' => 'Тип',
                    'value' => function($model) {
                        if ($model->wish_or_share == 'Хочу') {
                            return '<span class="badge bg-info">Ищу</span>';
                        } else {
                            return '<span class="badge bg-primary">Предлагаю</span>';
                        }
                    },
                    'format' => 'html',
                ],
                [
                    'attribute' => 'status_id',
                    'label' => 'Статус',
                    'value' => function($model) {
                        $statuses = [
                            1 => '<span class="badge bg-warning">На рассмотрении</span>',
                            2 => '<span class="badge bg-success">Опубликовано</span>',
                            3 => '<span class="badge bg-danger">Отклонено</span>',
                        ];
                        return $statuses[$model->status_id] ?? 'Неизвестно';
                    },
                    'format' => 'html',
                ],
                [
                    'attribute' => 'created_at',
                    'label' => 'Дата создания',
                    'value' => function($model) {
                        return Yii::$app->formatter->asDate($model->created_at);
                    }
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {delete} {archive}',
                    'header' => 'Действия',
                    'buttons' => [
                        'view' => function($url, $model) {
                            return Html::a('<i class="fas fa-eye"></i>', $url, [
                                'class' => 'btn btn-sm btn-info',
                                'title' => 'Просмотр',
                            ]);
                        },
                        'delete' => function($url, $model) {

                            return Html::a('<i class="fas fa-trash"></i>', $url, [
                                'class' => 'btn btn-sm btn-danger',
                                'title' => 'Удалить',
                                'data' => [
                                    'confirm' => 'Удалить эту карточку?',
                                    'method' => 'post',
                                ],
                            ]);
                        },
                        'archive' => function($url, $model) {

                            if ($model->status_id == 2) {
                                return Html::a('<i class="fas fa-archive"></i>', ['archive', 'id' => $model->id], [
                                    'class' => 'btn btn-sm btn-secondary',
                                    'title' => 'В архив',
                                    'data' => [
                                        'confirm' => 'Переместить карточку в архив?',
                                        'method' => 'post',
                                    ],
                                ]);
                            }
                            return '';
                        },
                    ],
                ],
            ],
        ]); ?>
    <?php endif; ?>
</div>