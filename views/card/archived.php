<?php
use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Архивные карточки';
$this->params['breadcrumbs'][] = ['label' => 'Мои карточки', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card-archived">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <div class="mb-3">
        <?= Html::a('Активные карточки', ['index'], ['class' => 'btn btn-outline-primary']) ?>
        <?= Html::a('Архив', ['archived'], ['class' => 'btn btn-outline-secondary active']) ?>
    </div>
    
    <?php if ($dataProvider->getTotalCount() == 0): ?>
        <div class="alert alert-info">
            В архиве нет карточек.
        </div>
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
                        return $model->wish_or_share == 'Хочу' ? 'Искал(а)' : 'Предлагал(а)';
                    }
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
                    'template' => '{view} {delete}',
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
                                    'confirm' => 'Удалить эту карточку из архива?',
                                    'method' => 'post',
                                ],
                            ]);
                        },
                    ],
                ],
            ],
        ]); ?>
    <?php endif; ?>
</div>