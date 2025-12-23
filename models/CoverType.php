<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cover_types".
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string|null $created_at
 */
class CoverType extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cover_types';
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
            [['name'], 'string', 'max' => 50],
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
     * Получить список типов обложки для выпадающего списка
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