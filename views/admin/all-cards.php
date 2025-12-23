<?php
use yii\helpers\Html;
use yii\widgets\ListView;
use yii\widgets\Pagination;
use yii\data\Pagination as PaginationData;

$this->title = 'Все карточки';
$this->params['breadcrumbs'][] = ['label' => 'Админ-панель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

// Правильная пагинация
$pages = new PaginationData([
    'totalCount' => $dataProvider->getTotalCount(),
    'pageSize' => 9, // 9 карточек на страницу (3x3)
    'route' => 'admin/all-cards',
    'params' => Yii::$app->request->get(),
]);
?>
<div class="admin-all-cards">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= Html::encode($this->title) ?></h1>
        <div class="btn-group">
            <?= Html::a('<i class="fas fa-arrow-left"></i> Назад', ['index'], ['class' => 'btn btn-outline-primary']) ?>
        </div>
    </div>
    
    <!-- Фильтры статусов -->
    <div class="mb-4">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <?= Html::a('Все', ['all-cards', 'status' => ''], [
                'class' => 'btn btn-sm ' . (!$status ? 'btn-primary' : 'btn-outline-primary')
            ]) ?>
            <?= Html::a('На рассмотрении', ['all-cards', 'status' => 'pending'], [
                'class' => 'btn btn-sm ' . ($status == 'pending' ? 'btn-warning' : 'btn-outline-warning')
            ]) ?>
            <?= Html::a('Опубликовано', ['all-cards', 'status' => 'published'], [
                'class' => 'btn btn-sm ' . ($status == 'published' ? 'btn-success' : 'btn-outline-success')
            ]) ?>
            <?= Html::a('Отклонено', ['all-cards', 'status' => 'rejected'], [
                'class' => 'btn btn-sm ' . ($status == 'rejected' ? 'btn-danger' : 'btn-outline-danger')
            ]) ?>
        </div>
        
        <!-- Информация о пагинации -->
        <div class="text-muted mb-2">
            Показано <?= $dataProvider->getCount() ?> из <?= $dataProvider->getTotalCount() ?> карточек
            (Страница <?= $pages->page + 1 ?> из <?= $pages->pageCount ?>)
        </div>
    </div>
    
    <?php if ($dataProvider->getTotalCount() == 0): ?>
        <div class="alert alert-info">
            Карточек не найдено
        </div>
    <?php else: ?>
        <div class="row">
            <?= ListView::widget([
                'dataProvider' => $dataProvider,
                'itemView' => '_all_cards_item',
                'layout' => "{items}",
                'itemOptions' => [
                    'class' => 'col-lg-4 col-md-6 col-sm-12 mb-4',
                ],
                'options' => [
                    'class' => 'row',
                ],
            ]); ?>
        </div>
        
        <!-- Пагинация внизу -->
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                <!-- Первая страница -->
                <?php if ($pages->page > 0): ?>
                    <li class="page-item">
                        <?= Html::a('Первая', ['all-cards', 'page' => 1] + Yii::$app->request->get(), ['class' => 'page-link']) ?>
                    </li>
                <?php endif; ?>
                
                <!-- Предыдущая страница -->
                <?php if ($pages->page > 0): ?>
                    <li class="page-item">
                        <?= Html::a('&laquo;', ['all-cards', 'page' => $pages->page] + Yii::$app->request->get(), ['class' => 'page-link']) ?>
                    </li>
                <?php else: ?>
                    <li class="page-item disabled">
                        <span class="page-link">&laquo;</span>
                    </li>
                <?php endif; ?>
                
                <!-- Номера страниц -->
                <?php 
                $startPage = max(1, $pages->page - 2);
                $endPage = min($pages->pageCount, $pages->page + 3);
                
                for ($i = $startPage; $i <= $endPage; $i++): 
                    $pageNumber = $i; // Нумерация с 1 для пользователя
                ?>
                    <li class="page-item <?= ($pages->page + 1 == $pageNumber) ? 'active' : '' ?>">
                        <?= Html::a($pageNumber, ['all-cards', 'page' => $i] + Yii::$app->request->get(), ['class' => 'page-link']) ?>
                    </li>
                <?php endfor; ?>
                
                <!-- Следующая страница -->
                <?php if ($pages->page < $pages->pageCount - 1): ?>
                    <li class="page-item">
                        <?= Html::a('&raquo;', ['all-cards', 'page' => $pages->page + 2] + Yii::$app->request->get(), ['class' => 'page-link']) ?>
                    </li>
                <?php else: ?>
                    <li class="page-item disabled">
                        <span class="page-link">&raquo;</span>
                    </li>
                <?php endif; ?>
                
                <!-- Последняя страница -->
                <?php if ($pages->page < $pages->pageCount - 1): ?>
                    <li class="page-item">
                        <?= Html::a('Последняя', ['all-cards', 'page' => $pages->pageCount] + Yii::$app->request->get(), ['class' => 'page-link']) ?>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
        
        <!-- Альтернативно: стандартная пагинация Yii2 -->
        <div class="d-none">
            <?= \yii\widgets\LinkPager::widget([
                'pagination' => $dataProvider->pagination,
                'options' => ['class' => 'pagination justify-content-center mt-4'],
                'linkOptions' => ['class' => 'page-link'],
                'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link'],
                'maxButtonCount' => 5,
            ]); ?>
        </div>
    <?php endif; ?>
</div>

<style>
.admin-all-cards .btn-group {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.pagination .page-item.active .page-link {
    background-color: #007bff;
    border-color: #007bff;
}

.pagination .page-link {
    color: #007bff;
}

.pagination .page-item.disabled .page-link {
    color: #6c757d;
}
</style>