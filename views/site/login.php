<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Вход в систему';
?>
<div class="site-login">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h1 class="h3 mb-0"><?= Html::encode($this->title) ?></h1>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
                    
                    <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>
                    
                    <?= $form->field($model, 'password')->passwordInput() ?>
                    
                    <?= $form->field($model, 'rememberMe')->checkbox() ?>
                    
                    <div class="form-group">
                        <?= Html::submitButton('Войти', ['class' => 'btn btn-primary btn-block', 'name' => 'login-button']) ?>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                    
                    <div class="text-center mt-3">
                        <p>Еще не зарегистрированы? <?= Html::a('Зарегистрируйтесь', ['site/signup']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>