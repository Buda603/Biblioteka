<?php
use yii\helpers\Html;

$this->title = 'Просмотр карточки';
$this->params['breadcrumbs'][] = ['label' => 'Мои карточки', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card-view">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h3><?= Html::encode($model->title) ?></h3>
                    <h5 class="text-muted"><?= Html::encode($model->author) ?></h5>
                    
                    <hr>
                    
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Тип карточки</th>
                            <td>
                                <?php if ($model->wish_or_share == 'Хочу'): ?>
                                    <span class="badge bg-info">Ищу книгу</span>
                                <?php else: ?>
                                    <span class="badge bg-primary">Предлагаю книгу</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Статус</th>
                            <td>
                                <?php
                                $statuses = [
                                    1 => '<span class="badge bg-warning">На рассмотрении</span>',
                                    2 => '<span class="badge bg-success">Опубликовано</span>',
                                    3 => '<span class="badge bg-danger">Отклонено</span>',
                                    4 => '<span class="badge bg-secondary">В архиве</span>',
                                ];
                                echo $statuses[$model->status_id] ?? '<span class="badge bg-dark">Неизвестно</span>';
                                ?>
                            </td>
                        </tr>
                        <?php if ($model->publisher): ?>
                        <tr>
                            <th>Издательство</th>
                            <td><?= Html::encode($model->publisher) ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($model->publish_year): ?>
                        <tr>
                            <th>Год издания</th>
                            <td><?= Html::encode($model->publish_year) ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($model->cover_type): ?>
                        <tr>
                            <th>Переплет</th>
                            <td><?= Html::encode($model->cover_type) ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($model->condition): ?>
                        <tr>
                            <th>Состояние</th>
                            <td><?= Html::encode($model->condition) ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($model->admin_comment): ?>
                        <tr>
                            <th>Комментарий администратора</th>
                            <td class="bg-light"><?= nl2br(Html::encode($model->admin_comment)) ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <th>Дата создания</th>
                            <td><?= Yii::$app->formatter->asDatetime($model->created_at) ?></td>
                        </tr>
                        <tr>
                            <th>Дата обновления</th>
                            <td><?= Yii::$app->formatter->asDatetime($model->updated_at) ?></td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-4">
                    <?php if ($model->image_path): ?>
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Изображение книги</h5>
                        </div>
                        <div class="card-body text-center">
                            <?= Html::img($model->image_path, [
                                'class' => 'img-fluid rounded',
                                'style' => 'max-height: 300px; object-fit: contain;',
                                'alt' => Html::encode($model->title)
                            ]) ?>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Изображение</h5>
                        </div>
                        <div class="card-body text-center">
                            <i class="fas fa-book fa-5x text-muted mb-3"></i>
                            <p class="text-muted">Изображение не загружено</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mt-4">
                
                <?php if ($model->status_id == 2): ?>
                    <?= Html::a('<i class="fas fa-archive"></i> В архив', ['archive', 'id' => $model->id], [
                        'class' => 'btn btn-secondary',
                        'data' => [
                            'confirm' => 'Переместить карточку в архив?',
                            'method' => 'post',
                        ]
                    ]) ?>
                <?php endif; ?>
                
                <?= Html::a('<i class="fas fa-trash"></i> Удалить', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Удалить эту карточку?',
                        'method' => 'post',
                    ]
                ]) ?>
                
                <?= Html::a('<i class="fas fa-arrow-left"></i> Назад к списку', ['index'], ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
    </div>
</div>