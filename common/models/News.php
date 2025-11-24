<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "news".
 *
 * @property int $id
 * @property string $lang
 * @property string $keywords
 * @property string $description
 * @property string $title
 * @property string $short
 * @property string $image
 * @property string $content
 * @property int $view
 * @property int $created_at
 * @property int $created
 * @property int $updated
 */
class News extends \yii\db\ActiveRecord
{
    public $imageFile;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'news';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['lang', 'keywords', 'description', 'title', 'short', 'image', 'content', 'view', 'alias', 'created_at', 'created', 'updated'], 'required'],
            [['content'], 'string'],
            [['view', 'created_at', 'created', 'updated'], 'integer'],
            [['lang'], 'string', 'max' => 3],
            [['keywords', 'description', 'title', 'short', 'image', 'alias'], 'string', 'max' => 256],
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
            'lang' => 'Язык',
            'keywords' => 'Ключевые слова',
            'description' => 'Описание',
            'title' => 'Название',
            'short' => 'Краткое содержание',
            'image' => 'Фото',
            'imageFile' => 'Фото',
            'content' => 'Контент',
            'view' => 'Количество просмотров',
            'alias' => 'Ссылка',
            'created_at' => 'Дата публикации',
            'created' => 'Дата создания',
            'updated' => 'Дата обновления',
        ];
    }

    public function getLanguage()
    {
        return $this->hasOne(Lang::class, ['code' => 'lang']);
    }
}
