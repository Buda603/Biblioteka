<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

class BookCard extends ActiveRecord
{
    const TYPE_WISH = 'Хочу';
    const TYPE_SHARE = 'Могу поделиться';
    
    public $imageFile;
    
    public static function tableName()
    {
        return 'book_card';
    }
    
    public function rules()
    {
        return [
            [['author', 'title', 'wish_or_share'], 'required'],
            [['author', 'title', 'publisher'], 'string', 'max' => 255],
            ['publish_year', 'integer', 'min' => 1000, 'max' => date('Y')],
            ['wish_or_share', 'in', 'range' => [self::TYPE_WISH, self::TYPE_SHARE]],
            ['cover_type', 'in', 'range' => ['Твердый', 'Мягкий']],
            ['condition', 'in', 'range' => ['Идеальное', 'Нормальное', 'Требует внимания', 'Годится чтобы подпирать ножку стола']],
            ['status_id', 'default', 'value' => 1],
            ['imageFile', 'image', 'skipOnEmpty' => true],
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'author' => 'Автор',
            'title' => 'Название книги',
            'wish_or_share' => 'Тип карточки',
            'publisher' => 'Издательство',
            'publish_year' => 'Год издания',
            'cover_type' => 'Переплет',
            'condition' => 'Состояние книги',
            'imageFile' => 'Изображение книги',
            'status_id' => 'Статус',
            'admin_comment' => 'Комментарий администратора',
        ];
    }
    
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->user_id = Yii::$app->user->id;
                $this->status_id = 1; // На рассмотрении
                $this->created_at = time();
            }
            
            $this->updated_at = time();
            return true;
        }
        return false;
    }
    
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
    
    // Добавляем недостающие методы
    
    public function getTypeOptions()
    {
        return [
            self::TYPE_WISH => 'Хочу в свою библиотеку',
            self::TYPE_SHARE => 'Готов поделиться',
        ];
    }
    
    public function getCoverTypeOptions()
    {
        return [
            'Твердый' => 'Твердый переплет',
            'Мягкий' => 'Мягкий переплет',
        ];
    }
    
    public function getConditionOptions()
    {
        return [
            'Идеальное' => 'Идеальное',
            'Нормальное' => 'Нормальное',
            'Требует внимания' => 'Требует внимания',
            'Годится чтобы подпирать ножку стола' => 'Годится чтобы подпирать ножку стола',
        ];
    }
    
    public function getStatusOptions()
    {
        return [
            1 => 'На рассмотрении',
            2 => 'Опубликовано',
            3 => 'Отклонено',
            4 => 'В архиве',
        ];
    }
    
    public function getStatusName()
    {
        $options = $this->getStatusOptions();
        return $options[$this->status_id] ?? 'Неизвестно';
    }
    
    public function getImageUrl()
    {
        if (empty($this->image_path)) {
            return '/images/no-image.jpg';
        }
        
        if (strpos($this->image_path, '/') === 0) {
            return $this->image_path;
        } else {
            return '/' . $this->image_path;
        }
    }
    
    public function uploadImage()
    {
        if ($this->imageFile) {
            $uploadPath = Yii::getAlias('@webroot/uploads/');
            if (!file_exists($uploadPath)) {
                FileHelper::createDirectory($uploadPath, 0775, true);
            }
            
            $fileName = uniqid() . '.' . $this->imageFile->extension;
            $filePath = $uploadPath . $fileName;
            
            if ($this->imageFile->saveAs($filePath)) {
                $this->image_path = '/uploads/' . $fileName;
                return true;
            }
        }
        return false;
    }
    
    // Проверка возможности архивации
    public function canArchive()
    {
        return $this->status_id == 2; // Только опубликованные
    }
    
    // Проверка возможности удаления
    public function canDelete()
    {
        return true; // Всегда можно удалить
    }
}