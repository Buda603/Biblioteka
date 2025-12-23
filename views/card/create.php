<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Добавить книгу';
$this->params['breadcrumbs'][] = ['label' => 'Мои карточки', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card-create">
    <div class="card">
        <div class="card-header">
            <h1 class="h3 mb-0"><?= Html::encode($this->title) ?></h1>
        </div>
        <div class="card-body">
            <?php $form = ActiveForm::begin([
                'options' => ['enctype' => 'multipart/form-data']
            ]); ?>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'author')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
                </div>
            </div>
            
            <?= $form->field($model, 'wish_or_share')->radioList($model->getTypeOptions(), [
                'class' => 'btn-group',
                'item' => function($index, $label, $name, $checked, $value) {
                    $checked = $checked ? 'checked' : '';
                    $active = $checked ? 'active' : '';
                    return "<label class='btn btn-outline-primary $active'>
                        <input type='radio' name='$name' value='$value' $checked> $label
                    </label>";
                }
            ]) ?>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'publisher')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'publish_year')->textInput(['type' => 'number']) ?>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'cover_type')->dropDownList(
                        $model->getCoverTypeOptions(),
                        ['prompt' => 'Выберите тип переплета...']
                    ) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'condition')->dropDownList(
                        $model->getConditionOptions(),
                        ['prompt' => 'Выберите состояние...']
                    ) ?>
                </div>
            </div>
            
            <?= $form->field($model, 'imageFile')->fileInput() ?>
            
            <div class="form-group mt-4">
                <?= Html::submitButton('Отправить на модерацию', ['class' => 'btn btn-success btn-lg']) ?>
            </div>
            
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<script>
// Предпросмотр изображения
document.getElementById('bookcard-imagefile').addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (file) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.getElementById('image-preview');
            if (!preview) {
                preview = document.createElement('div');
                preview.id = 'image-preview';
                preview.className = 'mt-3';
                preview.innerHTML = '<img src="" class="img-thumbnail" style="max-height: 200px">';
                e.target.parentNode.appendChild(preview);
            }
            preview.querySelector('img').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});
</script>