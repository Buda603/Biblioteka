<?php
use yii\helpers\Html;

$this->title = 'Просмотр карточки';
$this->params['breadcrumbs'][] = ['label' => 'Админ-панель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="admin-card-view">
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
                                    <span class="badge bg-info">Ищет книгу</span>
                                <?php else: ?>
                                    <span class="badge bg-primary">Предлагает книгу</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Пользователь</th>
                            <td><?= Html::encode($model->user->username ?? 'Неизвестно') ?></td>
                        </tr>
                        <tr>
                            <th>Издательство</th>
                            <td><?= Html::encode($model->publisher ?? 'Не указано') ?></td>
                        </tr>
                        <tr>
                            <th>Год издания</th>
                            <td><?= Html::encode($model->publish_year ?? 'Не указан') ?></td>
                        </tr>
                        <tr>
                            <th>Переплет</th>
                            <td><?= Html::encode($model->cover_type ?? 'Не указан') ?></td>
                        </tr>
                        <tr>
                            <th>Состояние</th>
                            <td><?= Html::encode($model->condition ?? 'Не указано') ?></td>
                        </tr>
                        <tr>
                            <th>Статус</th>
                            <td>
                                <?php
                                $statuses = [
                                    1 => '<span class="badge bg-warning">На рассмотрении</span>',
                                    2 => '<span class="badge bg-success">Опубликовано</span>',
                                    3 => '<span class="badge bg-danger">Отклонено</span>',
                                ];
                                echo $statuses[$model->status_id] ?? '<span class="badge bg-secondary">Неизвестно</span>';
                                ?>
                            </td>
                        </tr>
                        <?php if ($model->admin_comment): ?>
                        <tr>
                            <th>Комментарий администратора</th>
                            <td><?= nl2br(Html::encode($model->admin_comment)) ?></td>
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
                    <?php if ($model->image_path && file_exists(Yii::getAlias('@webroot') . $model->image_path)): ?>
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Изображение книги</h5>
                        </div>
                        <div class="card-body text-center">
                            <?= Html::img($model->image_path, [
                                'class' => 'img-fluid rounded',
                                'style' => 'max-height: 300px;'
                            ]) ?>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Изображение</h5>
                        </div>
                        <div class="card-body text-center">
                            <i class="fas fa-book fa-5x text-muted"></i>
                            <p class="mt-2">Изображение не загружено</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mt-4">
                <?php if ($model->status_id == 1): ?>
                    <?= Html::a('<i class="fas fa-check"></i> Опубликовать', ['publish', 'id' => $model->id], [
                        'class' => 'btn btn-success',
                        'data' => [
                            'confirm' => 'Опубликовать эту карточку?',
                            'method' => 'post'
                        ]
                    ]) ?>
                    
                    <?= Html::a('<i class="fas fa-times"></i> Отклонить', ['reject', 'id' => $model->id], [
                        'class' => 'btn btn-danger ml-2'
                    ]) ?>
                <?php endif; ?>
                
                <?= Html::a('<i class="fas fa-arrow-left"></i> Назад к списку', ['index'], ['class' => 'btn btn-secondary']) ?>
            </div>
        </div>
    </div>
</div>

<style>
.admin-card-view .table th {
    background-color: #f8f9fa;
}
</style>