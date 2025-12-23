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
            ['cover_type', 'string', 'max' => 50],
            ['condition', 'string', 'max' => 100],
            ['status_id', 'default', 'value' => 1],
            ['imageFile', 'image', 'skipOnEmpty' => true],
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'author' => 'Автор',
            'title' => 'Название книги',
            'wish_or_share' => 'Тип карточки',
            'publisher' => 'Издательство',
            'publish_year' => 'Год издания',
            'cover_type' => 'Тип переплета',
            'condition' => 'Состояние книги',
            'imageFile' => 'Изображение книги',
        ];
    }
    
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->user_id = Yii::$app->user->id;
                $this->status_id = 1;
                $this->created_at = time();
            }
            $this->updated_at = time();
            return true;
        }
        return false;
    }
    
    public function getTypeOptions()
    {
        return [
            self::TYPE_WISH => 'Хочу в свою библиотеку',
            self::TYPE_SHARE => 'Готов поделиться',
        ];
    }
    
    public function getCoverTypeOptions()
    {
        return ['Твердый' => 'Твердый', 'Мягкий' => 'Мягкий'];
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
    
    public function uploadImage()
    {
        if ($this->imageFile) {
            $uploadPath = Yii::getAlias('@webroot/uploads/');
            FileHelper::createDirectory($uploadPath);
            $fileName = uniqid() . '.' . $this->imageFile->extension;
            if ($this->imageFile->saveAs($uploadPath . $fileName)) {
                $this->image_path = '/uploads/' . $fileName;
                return true;
            }
        }
        return false;
    }
        // Добавьте эти методы в конец класса BookCard
    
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
    
    // Методы для получения текстовых значений
    public function getCoverTypeName()
    {
        $options = $this->getCoverTypeOptions();
        return $options[$this->cover_type] ?? 'Не указано';
    }
    
    public function getConditionName()
    {
        $options = $this->getConditionOptions();
        return $options[$this->condition] ?? 'Не указано';
    }
}