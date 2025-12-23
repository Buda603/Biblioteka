<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use yii\helpers\ArrayHelper;

$this->title = 'Добавить книгу';
$this->params['breadcrumbs'][] = ['label' => 'Мои карточки', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

// Получаем данные из БД для выпадающих списков
$coverTypes = \app\models\CoverType::find()->all();
$conditions = \app\models\BookCondition::find()->all();
?>
<div class="card-create">
    <div class="card">
        <div class="card-header">
            <h1 class="h3 mb-0"><?= Html::encode($this->title) ?></h1>
        </div>
        <div class="card-body">
            <?php $form = ActiveForm::begin([
                'options' => ['enctype' => 'multipart/form-data'],
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{error}",
                    'labelOptions' => ['class' => 'form-label'],
                    'inputOptions' => ['class' => 'form-control'],
                    'errorOptions' => ['class' => 'invalid-feedback']
                ]
            ]); ?>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'author')->textInput([
                        'maxlength' => true,
                        'placeholder' => 'Например: Лев Толстой'
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'title')->textInput([
                        'maxlength' => true,
                        'placeholder' => 'Например: Война и мир'
                    ]) ?>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'genre')->textInput([
                        'maxlength' => true,
                        'placeholder' => 'Например: Классическая литература'
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'wish_or_share')->radioList($model->getTypeOptions(), [
                        'class' => 'd-flex gap-3',
                        'item' => function($index, $label, $name, $checked, $value) {
                            $checked = $checked ? 'checked' : '';
                            $active = $checked ? 'active' : '';
                            return "<div class='form-check'>
                                <input class='form-check-input' type='radio' name='$name' id='$name-$value' value='$value' $checked>
                                <label class='form-check-label' for='$name-$value'>$label</label>
                            </div>";
                        }
                    ]) ?>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'publisher')->textInput([
                        'maxlength' => true,
                        'placeholder' => 'Например: Эксмо'
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'publish_year')->textInput([
                        'type' => 'number',
                        'min' => 1000,
                        'max' => date('Y'),
                        'placeholder' => 'Например: 2023'
                    ]) ?>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'cover_type_id')->dropDownList(
                        ArrayHelper::map($coverTypes, 'id', 'name'),
                        [
                            'prompt' => 'Выберите тип переплета...',
                            'class' => 'form-select'
                        ]
                    )->label('Тип переплета') ?>
                    
                    <!-- Описание типа переплета -->
                    <div id="cover-type-description" class="alert alert-info mt-2" style="display: none;">
                        <small id="cover-type-text"></small>
                    </div>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'condition_id')->dropDownList(
                        ArrayHelper::map($conditions, 'id', 'name'),
                        [
                            'prompt' => 'Выберите состояние...',
                            'class' => 'form-select'
                        ]
                    )->label('Состояние книги') ?>
                    
                    <!-- Описание состояния -->
                    <div id="condition-description" class="alert alert-info mt-2" style="display: none;">
                        <small id="condition-text"></small>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <?= $form->field($model, 'imageFile')->fileInput([
                        'class' => 'form-control',
                        'accept' => 'image/*'
                    ]) ?>
                    
                    <!-- Предпросмотр изображения -->
                    <div id="image-preview" class="mt-3" style="display: none;">
                        <img src="" class="img-thumbnail" style="max-height: 200px; max-width: 100%;">
                        <p class="text-muted mt-1">
                            <small>Предпросмотр изображения</small>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <?= $form->field($model, 'description')->textarea([
                        'rows' => 4,
                        'placeholder' => 'Опишите книгу, её особенности, историю...'
                    ]) ?>
                </div>
            </div>
            
            <!-- Скрытые поля для совместимости (если нужно) -->
            <?= $form->field($model, 'status_id')->hiddenInput(['value' => 1])->label(false) ?>
            
            <div class="form-group mt-4">
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i> 
                    После добавления карточка будет отправлена на модерацию. 
                    После проверки администратором она станет видна другим пользователям.
                </div>
                
                <?= Html::submitButton('Отправить на модерацию', [
                    'class' => 'btn btn-success btn-lg w-100',
                    'id' => 'submit-button'
                ]) ?>
                
                <div class="mt-3 text-center">
                    <?= Html::a('Отмена', ['index'], [
                        'class' => 'btn btn-outline-secondary'
                    ]) ?>
                </div>
            </div>
            
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php
// JavaScript для динамического отображения описаний и предпросмотра
$this->registerJs(<<<JS
$(document).ready(function() {
    // Предзагружаем описания из БД
    var coverTypeDescriptions = {};
    var conditionDescriptions = {};
    
    // Загружаем описания типов обложки
    $.ajax({
        url: '/site/get-cover-type-descriptions',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            coverTypeDescriptions = data;
        }
    });
    
    // Загружаем описания состояний
    $.ajax({
        url: '/site/get-condition-descriptions',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            conditionDescriptions = data;
        }
    });
    
    // Обработчик для типа переплета
    $('#bookcard-cover_type_id').change(function() {
        var typeId = $(this).val();
        var description = coverTypeDescriptions[typeId] || '';
        
        if (description) {
            $('#cover-type-text').text(description);
            $('#cover-type-description').show();
        } else {
            $('#cover-type-description').hide();
        }
    }).trigger('change');
    
    // Обработчик для состояния книги
    $('#bookcard-condition_id').change(function() {
        var conditionId = $(this).val();
        var description = conditionDescriptions[conditionId] || '';
        
        if (description) {
            $('#condition-text').text(description);
            $('#condition-description').show();
        } else {
            $('#condition-description').hide();
        }
    }).trigger('change');
    
    // Предпросмотр изображения
    $('#bookcard-imagefile').change(function(e) {
        var file = e.target.files[0];
        var preview = $('#image-preview');
        
        if (file) {
            // Проверяем размер файла (максимум 5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Файл слишком большой. Максимальный размер - 5MB.');
                $(this).val('');
                preview.hide();
                return;
            }
            
            // Проверяем тип файла
            if (!file.type.match('image.*')) {
                alert('Пожалуйста, выберите изображение.');
                $(this).val('');
                preview.hide();
                return;
            }
            
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.find('img').attr('src', e.target.result);
                preview.show();
            };
            reader.readAsDataURL(file);
        } else {
            preview.hide();
        }
    });
    
    // Валидация формы перед отправкой
    $('form').submit(function(e) {
        var yearInput = $('#bookcard-publish_year');
        var year = parseInt(yearInput.val());
        var currentYear = new Date().getFullYear();
        
        if (year && (year < 1000 || year > currentYear)) {
            alert('Год издания должен быть между 1000 и ' + currentYear);
            yearInput.focus();
            e.preventDefault();
            return false;
        }
        
        // Блокируем кнопку при отправке
        $('#submit-button').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Отправка...');
    });
});
JS);
?>

<style>
.card-create .form-check-input:checked {
    background-color: #198754;
    border-color: #198754;
}

.card-create .alert-info {
    background-color: #e7f3ff;
    border-color: #b6d4fe;
    color: #084298;
}

.card-create .invalid-feedback {
    display: block;
}

#image-preview img {
    max-height: 200px;
    object-fit: contain;
}

/* Адаптивные стили */
@media (max-width: 768px) {
    .card-create .row {
        margin-bottom: 0.5rem;
    }
    .card-create .col-md-6 {
        margin-bottom: 1rem;
    }
}
</style>