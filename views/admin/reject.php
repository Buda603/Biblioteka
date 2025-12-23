<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Отклонение карточки';
$this->params['breadcrumbs'][] = ['label' => 'Админ-панель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="admin-reject">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <div class="card">
        <div class="card-header">
            <h4>Информация о карточке</h4>
        </div>
        <div class="card-body">
            <p><strong>Автор:</strong> <?= Html::encode($model->author) ?></p>
            <p><strong>Название:</strong> <?= Html::encode($model->title) ?></p>
            <p><strong>Тип:</strong> <?= Html::encode($model->wish_or_share == 'Хочу' ? 'Ищет книгу' : 'Предлагает книгу') ?></p>
            <p><strong>Пользователь:</strong> <?= Html::encode($model->user->username ?? 'Неизвестно') ?></p>
            <p><strong>Дата создания:</strong> <?= Yii::$app->formatter->asDate($model->created_at) ?></p>
        </div>
    </div>
    
    <div class="card mt-3">
        <div class="card-header">
            <h4>Причина отклонения</h4>
        </div>
        <div class="card-body">
            <?php $form = ActiveForm::begin(); ?>
            
            <?= $form->field($model, 'admin_comment')->textarea([
                'rows' => 5,
                'placeholder' => 'Укажите причину отклонения карточки...'
            ])->label(false) ?>
            
            <div class="form-group">
                <?= Html::submitButton('Отклонить карточку', ['class' => 'btn btn-danger']) ?>
                <?= Html::a('Отмена', ['index'], ['class' => 'btn btn-secondary']) ?>
            </div>
            
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>