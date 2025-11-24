<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "destination".
 *
 * @property int $id
 * @property string $keywords
 * @property string $description_ru
 * @property string $description_en
 * @property string $description_esp
 * @property string $title_ru
 * @property string $title_en
 * @property string $title_esp
 * @property string $image
 * @property string $content_ru
 * @property string $content_en
 * @property string $content_esp
 * @property int $created
 * @property int $updated
 */
class Destination extends \yii\db\ActiveRecord
{
    public $imageFile;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'destination';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['keywords', 'description_ru', 'description_en', 'description_esp', 'title_ru', 'title_en', 'title_esp', 'image', 'content_ru', 'content_en', 'content_esp', 'alias', 'created', 'updated'], 'required'],
            [['content_ru', 'content_en', 'content_esp'], 'string'],
            [['created', 'updated'], 'integer'],
            [['capital', 'president', 'language', 'currency'], 'string', 'max' => 50],
            [['keywords', 'description_ru', 'description_en', 'description_esp', 'title_ru', 'title_en', 'title_esp', 'image', 'alias'], 'string', 'max' => 256],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, webp'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'keywords' => 'Ключевые слова',
            'description_ru' => 'Описание Ru',
            'description_en' => 'Описание En',
            'description_esp' => 'Описание Esp',
            'capital' => 'Капитал',
            'president' => 'Президент',
            'language' => 'Официальный язык',
            'currency' => 'Валюта',
            'title_ru' => 'Название Ru',
            'title_en' => 'Название En',
            'title_esp' => 'Название Esp',
            'image' => 'Фото',
            'imageFile' => 'Фото',
            'alias' => 'Ссылка',
            'content_ru' => 'Содержание Ru',
            'content_en' => 'Содержание En',
            'content_esp' => 'Содержание Esp',
            'created' => 'Дата создания',
            'updated' => 'Дата обновления',
        ];
    }

}
