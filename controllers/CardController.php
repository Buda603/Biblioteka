<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use app\models\BookCard;
use yii\web\UploadedFile;

class CardController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }
    
    public function actionIndex()
    {
        $userId = Yii::$app->user->id;
        
        $dataProvider = new ActiveDataProvider([
            'query' => BookCard::find()
                ->where(['user_id' => $userId])
                ->andWhere(['!=', 'status_id', 4]) // Не показываем архивные
                ->orderBy(['created_at' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);
        
        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Проверяем, принадлежит ли карточка текущему пользователю
        if ($model->user_id != Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('У вас нет доступа к этой карточке.');
        }
        
        return $this->render('view', [
            'model' => $model,
        ]);
    }
    
    public function actionCreate()
    {
        $model = new BookCard();
        
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post())) {
                $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
                
                if ($model->validate()) {
                    // Загружаем изображение
                    if ($model->imageFile) {
                        $model->uploadImage();
                    }
                    
                    if ($model->save(false)) {
                        Yii::$app->session->setFlash('success', 'Карточка успешно создана и отправлена на модерацию.');
                        return $this->redirect(['index']);
                    }
                }
            }
        }
        
        return $this->render('create', [
            'model' => $model,
        ]);
    }
    
    // УДАЛЯЕМ метод actionUpdate() - пользователи не могут редактировать карточки!
    
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        if ($model->user_id != Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('У вас нет прав на удаление этой карточки.');
        }
        
        // Можно удалять любые карточки
        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Карточка успешно удалена.');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка при удалении карточки.');
        }
        
        return $this->redirect(['index']);
    }
    
    public function actionArchive($id)
    {
        $model = $this->findModel($id);
        
        if ($model->user_id != Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('У вас нет прав для архивации этой карточки.');
        }
        
        // Можно архивировать только опубликованные карточки
        if ($model->status_id != 2) {
            Yii::$app->session->setFlash('error', 'Можно архивировать только опубликованные карточки.');
            return $this->redirect(['index']);
        }
        
        $model->status_id = 4; // Архив
        
        if ($model->save(false, ['status_id'])) {
            Yii::$app->session->setFlash('success', 'Карточка перемещена в архив.');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка при архивации карточки.');
        }
        
        return $this->redirect(['index']);
    }
    
    public function actionArchived()
    {
        $userId = Yii::$app->user->id;
        
        $dataProvider = new ActiveDataProvider([
            'query' => BookCard::find()
                ->where(['user_id' => $userId, 'status_id' => 4]) // Архив
                ->orderBy(['created_at' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);
        
        return $this->render('archived', [
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionRestore($id)
    {
        $model = $this->findModel($id);
        
        if ($model->user_id != Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('У вас нет прав для восстановления этой карточки.');
        }
        
        if ($model->status_id != 4) {
            Yii::$app->session->setFlash('error', 'Можно восстановить только архивные карточки.');
            return $this->redirect(['archived']);
        }
        
        $model->status_id = 1; // На рассмотрение
        
        if ($model->save(false, ['status_id'])) {
            Yii::$app->session->setFlash('success', 'Карточка восстановлена и отправлена на модерацию.');
            return $this->redirect(['index']);
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка при восстановлении карточки.');
            return $this->redirect(['archived']);
        }
    }
    
    protected function findModel($id)
    {
        if (($model = BookCard::findOne($id)) !== null) {
            return $model;
        }
        
        throw new NotFoundHttpException('Карточка не найдена.');
    }
}