<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "book_conditions".
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string|null $created_at
 */
class BookCondition extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'book_conditions';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['description'], 'string'],
            [['created_at'], 'safe'],
            [['name'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'description' => 'Описание',
            'created_at' => 'Дата создания',
        ];
    }
    
    /**
     * Получить список состояний для выпадающего списка
     */
    public static function getList()
    {
        return \yii\helpers\ArrayHelper::map(
            self::find()->orderBy(['id' => SORT_ASC])->all(),
            'id',
            'name'
        );
    }
}