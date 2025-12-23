<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\LoginForm;
use app\models\SignupForm;

class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
{
    // Пути к изображениям слайдера
    $sliderImages = [
        '/images/slider/slider1.jpg',
        '/images/slider/slider2.jpg', 
        '/images/slider/slider3.jpg',
        '/images/slider/slider4.jpg'
    ];
    
    // Проверяем существование файлов
    $existingImages = [];
    foreach ($sliderImages as $image) {
        $fullPath = Yii::getAlias('@webroot') . $image;
        if (file_exists($fullPath)) {
            $existingImages[] = $image;
        }
    }
    
    // Если нет файлов, используем заглушки
    if (empty($existingImages)) {
        $existingImages = [
            'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1541963463532-d68292c34b19?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1512820790803-83ca734da794?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80'
        ];
    }
    
    // Получаем опубликованные книги для статистики
    $stats = [
        'total_books' => \app\models\BookCard::find()->count(),
        'published_books' => \app\models\BookCard::find()->where(['status_id' => 2])->count(),
        'total_users' => \app\models\User::find()->where(['status' => \app\models\User::STATUS_ACTIVE])->count(),
        'books_shared' => \app\models\BookCard::find()
            ->where(['status_id' => 2, 'wish_or_share' => 'Могу поделиться'])
            ->count(),
    ];
    
    return $this->render('index', [
        'sliderImages' => $existingImages,
        'stats' => $stats,
    ]);
}
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }
        
        $model = new LoginForm();
        
        if ($model->load(Yii::$app->request->post())) {
            if ($model->login()) {
                // УСПЕШНЫЙ ВХОД
                // Получаем идентификатор пользователя
                $identity = Yii::$app->user->identity;
                
                // ПРОВЕРЯЕМ ТИП ОБЪЕКТА И НАЛИЧИЕ МЕТОДОВ
                if ($identity instanceof \app\models\User) {
                    // Теперь безопасно проверяем
                    if ($identity->is_admin == 1) {
                        // Перенаправляем администратора
                        return $this->redirect(['admin/index']);
                    }
                } else {
                    // Если это не наша модель, логируем
                    Yii::error("Неизвестный тип identity: " . get_class($identity), 'auth');
                }
                
                // Обычный пользователь остается на главной
                return $this->redirect(['card/index']);
            } else {
                // Неудачный вход - сообщение об ошибке уже есть в модели
                Yii::$app->session->setFlash('error', 'Неверный логин или пароль');
            }
        }
        
        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }
    
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }
    
    public function actionSignup()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }
        
        $model = new SignupForm();
        
        if ($model->load(Yii::$app->request->post())) {
            // Убираем отладочный вывод для продакшена
            if (YII_ENV_DEV) {
                echo '<pre>';
                echo 'Данные формы: ';
                print_r($model->attributes);
                echo '</pre>';
                
                echo '<pre>';
                echo 'Валидация: ';
                var_dump($model->validate());
                echo '</pre>';
            }
            
            if ($model->validate()) {
                if (YII_ENV_DEV) {
                    echo '<pre>Валидация прошла успешно</pre>';
                }
                
                if ($user = $model->signup()) {
                    if (YII_ENV_DEV) {
                        echo '<pre>Пользователь создан: ';
                        print_r($user->attributes);
                        echo '</pre>';
                    }
                    
                    if (Yii::$app->getUser()->login($user)) {
                        Yii::$app->session->setFlash('success', 'Регистрация успешно завершена!');
                        
                        // Проверяем, администратор ли это
                        if ($user->is_admin == 1) {
                            return $this->redirect(['admin/index']);
                        }
                        
                        return $this->goHome();
                    }
                } else {
                    if (YII_ENV_DEV) {
                        echo '<pre style="color:red">Ошибка при сохранении пользователя</pre>';
                    }
                    Yii::$app->session->setFlash('error', 'Ошибка при создании пользователя');
                }
            } else {
                if (YII_ENV_DEV) {
                    echo '<pre style="color:red">Ошибки валидации: ';
                    print_r($model->errors);
                    echo '</pre>';
                }
                // Сохраняем ошибки в сессии для показа пользователю
                foreach ($model->errors as $attributeErrors) {
                    foreach ($attributeErrors as $error) {
                        Yii::$app->session->addFlash('error', $error);
                    }
                }
            }
            
            if (YII_ENV_DEV) {
                exit(); // Остановим выполнение для просмотра отладки
            }
        }
        
        return $this->render('signup', [
            'model' => $model,
        ]);
    }
    
    public function actionError()
    {
        $exception = Yii::$app->errorHandler->exception;
        if ($exception !== null) {
            return $this->render('error', ['exception' => $exception]);
        }
    }
    
    // Дополнительный метод для тестирования
    public function actionTestAuth()
    {
        if (!YII_ENV_DEV) {
            throw new \yii\web\NotFoundHttpException();
        }
        
        echo "<h2>Тест аутентификации</h2>";
        
        // Проверяем текущего пользователя
        if (Yii::$app->user->isGuest) {
            echo "<p>Пользователь не авторизован</p>";
        } else {
            $identity = Yii::$app->user->identity;
            echo "<p>Авторизован пользователь:</p>";
            echo "<pre>";
            print_r([
                'ID' => $identity->id,
                'Username' => $identity->username,
                'Class' => get_class($identity),
                'Methods' => get_class_methods($identity),
                'Properties' => get_object_vars($identity),
                'Is admin field' => isset($identity->is_admin) ? $identity->is_admin : 'не определено',
                'Has isAdmin method' => method_exists($identity, 'isAdmin') ? 'Да' : 'Нет',
                'Has getIsAdmin method' => method_exists($identity, 'getIsAdmin') ? 'Да' : 'Нет',
            ]);
            echo "</pre>";
            
            // Пробуем разные способы проверки
            echo "<h3>Проверка прав администратора:</h3>";
            
            $checks = [
                'Прямое свойство ($identity->is_admin)' => isset($identity->is_admin) ? $identity->is_admin : 'не определено',
                'Метод isAdmin()' => method_exists($identity, 'isAdmin') ? $identity->isAdmin() : 'метод не существует',
                'Метод getIsAdmin()' => method_exists($identity, 'getIsAdmin') ? $identity->getIsAdmin() : 'метод не существует',
                'Проверка через условие' => ($identity->is_admin == 1) ? 'Да' : 'Нет',
            ];
            
            foreach ($checks as $label => $result) {
                echo "<p><strong>{$label}:</strong> " . (is_bool($result) ? ($result ? 'true' : 'false') : $result) . "</p>";
            }
        }
        
        // Создаем тестового пользователя
        echo "<h3>Создание тестового администратора:</h3>";
        echo '<form method="post">';
        echo '<input type="hidden" name="_csrf" value="' . Yii::$app->request->csrfToken . '">';
        echo '<button type="submit" name="create_admin">Создать администратора (admin/bookworm)</button>';
        echo '</form>';
        
        if (Yii::$app->request->post('create_admin')) {
            // Проверяем, существует ли уже администратор
            $admin = \app\models\User::findOne(['username' => 'admin']);
            
            if (!$admin) {
                $admin = new \app\models\User();
                $admin->username = 'admin';
                $admin->email = 'admin@bookworm.ru';
                $admin->full_name = 'Администратор';
                $admin->phone = '+7(999)-999-99-99';
                $admin->password = 'bookworm';
                $admin->is_admin = 1;
                $admin->status = \app\models\User::STATUS_ACTIVE;
                
                if ($admin->save()) {
                    echo "<p style='color:green'>✓ Администратор создан</p>";
                } else {
                    echo "<p style='color:red'>✗ Ошибка: ";
                    print_r($admin->errors);
                    echo "</p>";
                }
            } else {
                echo "<p>Администратор уже существует</p>";
            }
        }
    }
    // Добавьте эти методы в SiteController
public function actionGetCoverTypeDescriptions()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
    $types = \app\models\CoverType::find()->all();
    $result = [];
    
    foreach ($types as $type) {
        $result[$type->id] = $type->description;
    }
    
    return $result;
}

public function actionGetConditionDescriptions()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
    $conditions = \app\models\BookCondition::find()->all();
    $result = [];
    
    foreach ($conditions as $condition) {
        $result[$condition->id] = $condition->description;
    }
    
    return $result;
}
}