<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "albom".
 *
 * @property int $id
 * @property string $title_ru
 * @property string $title_en
 * @property string $title_esp
 * @property string $image
 * @property int $created
 * @property int $updated
 */
class Albom extends \yii\db\ActiveRecord
{
    public $imageFile;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'albom';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title_ru', 'title_en', 'title_esp', 'image', 'created', 'updated'], 'required'],
            [['created', 'updated'], 'integer'],
            [['title_ru', 'title_en', 'title_esp', 'image'], 'string', 'max' => 256],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title_ru' => 'Название Ru',
            'title_en' => 'Название En',
            'title_esp' => 'Название Esp',
            'image' => 'Фото',
            'imageFile' => 'Фото',
            'created' => 'Дата создания',
            'updated' => 'Дата обновления',
        ];
    }

}
