<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use app\models\BookCard;
use app\models\User;
use yii\web\Response;

class AdminController extends Controller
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
                        'matchCallback' => function () {
                            // Проверяем, является ли пользователь администратором
                            $user = Yii::$app->user->identity;
                            return $user && isset($user->is_admin) && $user->is_admin == 1;
                        }
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    if (Yii::$app->user->isGuest) {
                        return $this->redirect(['site/login']);
                    }
                    Yii::$app->session->setFlash('error', 'Доступ только для администраторов');
                    return $this->redirect(['site/index']);
                }
            ],
        ];
    }
    
    public function actionIndex()
    {
        // Карточки на модерации (статус 1 = "На рассмотрении")
        $query = BookCard::find()
            ->where(['status_id' => 1])
            ->orderBy(['created_at' => SORT_DESC]);
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);
        
        // Статистика
        $stats = [
            'total' => BookCard::find()->count(),
            'pending' => BookCard::find()->where(['status_id' => 1])->count(),
            'published' => BookCard::find()->where(['status_id' => 2])->count(),
            'rejected' => BookCard::find()->where(['status_id' => 3])->count(),
            'users' => User::find()->count(),
        ];
        
        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'stats' => $stats,
        ]);
    }
    
    public function actionPublish($id)
    {
        $model = $this->findBookCard($id);
        $model->status_id = 2; // Опубликовано
        $model->admin_comment = null;
        
        if ($model->save(false, ['status_id', 'admin_comment', 'updated_at'])) {
            Yii::$app->session->setFlash('success', 'Карточка опубликована');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка при публикации');
        }
        
        return $this->redirect(['index']);
    }
    
    public function actionReject($id)
    {
        $model = $this->findBookCard($id);
        
        if (Yii::$app->request->isPost) {
            $comment = Yii::$app->request->post('comment', '');
            $model->status_id = 3; // Отклонено
            $model->admin_comment = $comment;
            
            if ($model->save(false, ['status_id', 'admin_comment', 'updated_at'])) {
                Yii::$app->session->setFlash('success', 'Карточка отклонена');
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка при отклонении');
            }
            
            return $this->redirect(['index']);
        }
        
        return $this->render('reject', [
            'model' => $model,
        ]);
    }
    
    public function actionUsers()
    {
        $query = User::find()->orderBy(['created_at' => SORT_DESC]);
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);
        
        return $this->render('users', [
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionUserToggleAdmin($id)
    {
        $user = $this->findUser($id);
        
        // Нельзя изменить права самого себя
        if ($user->id == Yii::$app->user->id) {
            Yii::$app->session->setFlash('error', 'Нельзя изменить свои собственные права администратора');
            return $this->redirect(['users']);
        }
        
        $user->is_admin = $user->is_admin ? 0 : 1;
        
        if ($user->save(false, ['is_admin', 'updated_at'])) {
            $message = $user->is_admin ? 'Права администратора выданы' : 'Права администратора отозваны';
            Yii::$app->session->setFlash('success', $message);
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка при изменении прав');
        }
        
        return $this->redirect(['users']);
    }
    
    public function actionAllCards($status = '')
{
    $query = BookCard::find()
        ->orderBy(['created_at' => SORT_DESC]);
    
    // Фильтрация по статусу
    switch ($status) {
        case 'pending':
            $query->andWhere(['status_id' => 1]);
            break;
        case 'published':
            $query->andWhere(['status_id' => 2]);
            break;
        case 'rejected':
            $query->andWhere(['status_id' => 3]);
            break;
    }
    
    $dataProvider = new ActiveDataProvider([
        'query' => $query,
        'pagination' => [
            'pageSize' => 12, // Для сетки карточек лучше 12
        ],
    ]);
    
    return $this->render('all-cards', [
        'dataProvider' => $dataProvider,
        'status' => $status,
    ]);
}
    
    public function actionCardView($id)
    {
        $model = $this->findBookCard($id);
        
        return $this->render('card-view', [
            'model' => $model,
        ]);
    }
    
    public function actionCardDelete($id)
    {
        $model = $this->findBookCard($id);
        
        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Карточка удалена');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка при удалении карточки');
        }
        
        return $this->redirect(['all-cards']);
    }
    
    protected function findBookCard($id)
    {
        if (($model = BookCard::findOne($id)) !== null) {
            return $model;
        }
        
        throw new NotFoundHttpException('Карточка не найдена');
    }
    
    protected function findUser($id)
    {
        if (($model = User::findOne($id)) !== null) {
            return $model;
        }
        
        throw new NotFoundHttpException('Пользователь не найден');
    }
    
}