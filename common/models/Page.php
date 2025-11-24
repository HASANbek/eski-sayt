<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "page".
 *
 * @property int $id
 * @property string $keywords
 * @property string $title_ru
 * @property string $title_en
 * @property string $title_esp
 * @property string $content_ru
 * @property string $content_en
 * @property string $content_esp
 * @property int $created
 * @property int $updated
 */
class Page extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'page';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['keywords', 'title_ru', 'title_en', 'title_esp', 'content_ru', 'content_en', 'content_esp', 'alias', 'created', 'updated'], 'required'],
            [['created', 'updated'], 'integer'],
            [['content_ru', 'content_en', 'content_esp'], 'string'],
            [['keywords', 'title_ru', 'title_en', 'title_esp'], 'string', 'max' => 256],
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
            'title_ru' => 'Название Ru',
            'title_en' => 'Название En',
            'title_esp' => 'Название Esp',
            'content_ru' => 'Содержание Ru',
            'content_en' => 'Содержание En',
            'content_esp' => 'Содержание Esp',
            'alias' => 'URL',
            'created' => 'Дата создания',
            'updated' => 'Дата обновления',
        ];
    }
}
