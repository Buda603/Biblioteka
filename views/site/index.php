<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\BookCard;

$this->title = 'Буквоежка - Обмен книгами';
?>
<div class="site-index">
    <!-- Слайдер с 4 изображениями -->
    <div class="mb-5">
        <div id="mainSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">
            <!-- Индикаторы -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="3"></button>
            </div>
            
            <!-- Слайды -->
            <div class="carousel-inner rounded" style="height: 350px;">
                <!-- Слайд 1 -->
                <div class="carousel-item active">
                    <div class="position-relative h-100">
                        <?= Html::img('../../web/image/slider1.jpg', [
                            'class' => 'd-block w-100 h-100',
                            'style' => 'object-fit: cover;',
                            'alt' => 'Книжный обмен'
                        ]) ?>
                        <div class="carousel-caption bg-dark bg-opacity-50 p-3 rounded">
                            <h4>Обменивайтесь книгами</h4>
                            <p>Находите новые книги и делитесь своими</p>
                        </div>
                    </div>
                </div>
                
                <!-- Слайд 2 -->
                <div class="carousel-item">
                    <div class="position-relative h-100">
                        <?= Html::img('../../web/image/slider2.jpg', [
                            'class' => 'd-block w-100 h-100',
                            'style' => 'object-fit: cover;',
                            'alt' => 'Чтение'
                        ]) ?>
                        <div class="carousel-caption bg-dark bg-opacity-50 p-3 rounded">
                            <h4>Расширяйте кругозор</h4>
                            <p>Открывайте для себя новые авторы и жанры</p>
                        </div>
                    </div>
                </div>
                
                <!-- Слайд 3 -->
                <div class="carousel-item">
                    <div class="position-relative h-100">
                        <?= Html::img('../../web/image/slider3.jpg', [
                            'class' => 'd-block w-100 h-100',
                            'style' => 'object-fit: cover;',
                            'alt' => 'Библиотека'
                        ]) ?>
                        <div class="carousel-caption bg-dark bg-opacity-50 p-3 rounded">
                            <h4>Создайте свою библиотеку</h4>
                            <p>Собирайте коллекцию любимых книг</p>
                        </div>
                    </div>
                </div>
                
                <!-- Слайд 4 -->
                <div class="carousel-item">
                    <div class="position-relative h-100">
                        <?= Html::img('../../web/image/slider4.jpg', [
                            'class' => 'd-block w-100 h-100',
                            'style' => 'object-fit: cover;',
                            'alt' => 'Сообщество'
                        ]) ?>
                        <div class="carousel-caption bg-dark bg-opacity-50 p-3 rounded">
                            <h4>Присоединяйтесь к сообществу</h4>
                            <p>Общайтесь с другими читателями</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Кнопки навигации -->
            <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Предыдущий</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Следующий</span>
            </button>
        </div>
    </div>

    <div class="jumbotron bg-light p-5 rounded-3 mb-4">
        <h1 class="display-4">Добро пожаловать в Буквоежку!</h1>
        <p class="lead">Платформа для обмена книгами между читателями</p>
        
        <?php if (Yii::$app->user->isGuest): ?>
            <a href="<?= Url::to(['site/signup']) ?>" class="btn btn-primary btn-lg">Зарегистрироваться</a>
            <a href="<?= Url::to(['site/login']) ?>" class="btn btn-outline-secondary btn-lg">Войти</a>
        <?php else: ?>
            <a href="<?= Url::to(['card/create']) ?>" class="btn btn-success btn-lg">Добавить книгу</a>
            <a href="<?= Url::to(['card/index']) ?>" class="btn btn-outline-primary btn-lg">Мои карточки</a>
        <?php endif; ?>
    </div>
    
    <!-- Слайдер с книгами пользователей -->
    <?php
    $books = BookCard::find()
        ->where(['status_id' => 2]) // Опубликованные
        ->orderBy(['created_at' => SORT_DESC])
        ->limit(4)
        ->all();
    
    if (count($books) >= 2): ?>
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Недавно добавленные книги</h2>
            
            <div id="bookCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner rounded" style="height: 300px;">
                    <?php foreach ($books as $index => $book): ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <div class="position-relative h-100">
                            <?= Html::img($book->getImageUrl(), [
                                'class' => 'd-block w-100 h-100',
                                'style' => 'object-fit: cover;',
                                'alt' => $book->title
                            ]) ?>
                            <div class="carousel-caption bg-dark bg-opacity-50 p-3 rounded">
                                <h5><?= Html::encode($book->title) ?></h5>
                                <p><?= Html::encode($book->author) ?></p>
                                <small class="badge bg-<?= $book->wish_or_share == BookCard::TYPE_WISH ? 'info' : 'primary' ?>">
                                    <?= $book->wish_or_share == BookCard::TYPE_WISH ? 'Ищет' : 'Предлагает' ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <button class="carousel-control-prev" type="button" data-bs-target="#bookCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#bookCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Инструкция -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                    <h4>1. Регистрация</h4>
                    <p>Создайте аккаунт с вашими данными</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-book fa-3x text-success mb-3"></i>
                    <h4>2. Добавьте книги</h4>
                    <p>Укажите книги для обмена или поиска</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-exchange-alt fa-3x text-warning mb-3"></i>
                    <h4>3. Обменивайтесь</h4>
                    <p>Находите книги и обменивайтесь с другими</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Стили для слайдера */
#mainSlider {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.carousel-indicators button {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: rgba(255,255,255,0.5);
    border: none;
    margin: 0 4px;
}

.carousel-indicators button.active {
    background-color: white;
    transform: scale(1.2);
}

.carousel-control-prev,
.carousel-control-next {
    width: 40px;
    height: 40px;
    background-color: rgba(0,0,0,0.3);
    border-radius: 50%;
    top: 50%;
    transform: translateY(-50%);
    margin: 0 15px;
}

.carousel-control-prev:hover,
.carousel-control-next:hover {
    background-color: rgba(0,0,0,0.5);
}

.carousel-item {
    transition: transform 0.6s ease-in-out;
}

.carousel-caption {
    max-width: 80%;
    margin: 0 auto;
    bottom: 20px;
}

@media (max-width: 768px) {
    #mainSlider .carousel-inner {
        height: 250px;
    }
    
    .carousel-caption h4 {
        font-size: 1.1rem;
    }
    
    .carousel-caption p {
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }
}
</style>

<script>
// Инициализация слайдера
document.addEventListener('DOMContentLoaded', function() {
    // Основной слайдер (автопрокрутка каждые 2 секунды)
    const mainSlider = document.getElementById('mainSlider');
    if (mainSlider) {
        const mainSliderInstance = new bootstrap.Carousel(mainSlider, {
            interval: 2000,
            wrap: true
        });
        
        // Пауза при наведении
        mainSlider.addEventListener('mouseenter', function() {
            mainSliderInstance.pause();
        });
        
        mainSlider.addEventListener('mouseleave', function() {
            mainSliderInstance.cycle();
        });
    }
    
    // Слайдер с книгами (если есть)
    const bookSlider = document.getElementById('bookCarousel');
    if (bookSlider) {
        const bookSliderInstance = new bootstrap.Carousel(bookSlider, {
            interval: 3000,
            wrap: true
        });
    }
});
</script>