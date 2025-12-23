<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Регистрация';
?>
<div class="site-signup">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h1 class="h3 mb-0"><?= Html::encode($this->title) ?></h1>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(['id' => 'signup-form']); ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'email')->textInput(['type' => 'email']) ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'full_name')->textInput() ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'phone')->textInput() ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'password')->passwordInput() ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'password_repeat')->passwordInput() ?>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <?= Html::submitButton('Зарегистрироваться', ['class' => 'btn btn-success btn-block', 'name' => 'signup-button']) ?>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                    
                    <div class="text-center mt-3">
                        <p>Уже есть аккаунт? <?= Html::a('Войдите', ['site/login']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>