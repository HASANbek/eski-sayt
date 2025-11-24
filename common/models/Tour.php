<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "tour".
 *
 * @property int $id
 * @property int $category_id
 * @property string $keywords
 * @property string $description_ru
 * @property string $description_en
 * @property string $description_esp
 * @property string $title_ru
 * @property string $title_en
 * @property string $title_esp
 * @property string $duration_ru
 * @property string $duration_en
 * @property string $duration_esp
 * @property string $best_time_ru
 * @property string $best_time_en
 * @property string $best_time_esp
 * @property string $image
 * @property string $map_image
 * @property int $view
 * @property string $content_ru
 * @property string $content_en
 * @property string $content_esp
 * @property string $file
 * @property int $position
 * @property int $created
 * @property int $updated
 */
class Tour extends \yii\db\ActiveRecord
{
    public $imageFile;
    public $mapFile;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['destination_id', 'keywords', 'description_ru', 'description_en', 'description_esp', 'title_ru', 'title_en', 'title_esp', 'duration_ru', 'duration_en', 'duration_esp', 'best_time_ru', 'best_time_en', 'best_time_esp', 'price', 'alias', 'image', 'view', 'content_ru', 'content_en', 'content_esp', 'position', 'created', 'updated'], 'required'],
            [['category_id', 'destination_id', 'price', 'view', 'position', 'created', 'updated'], 'integer'],
            [['content_ru', 'content_en', 'content_esp'], 'string'],
            [['keywords', 'description_ru', 'description_en', 'description_esp', 'title_ru', 'title_en', 'title_esp', 'alias', 'image', 'map_image', 'file'], 'string', 'max' => 256],
            [['duration_ru', 'duration_en', 'duration_esp', 'best_time_ru', 'best_time_en', 'best_time_esp'], 'string', 'max' => 45],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, webp'],
            [['mapFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'category_id' => 'Категории',
            'destination_id' => 'Направления',
            'keywords' => 'Ключевые слова',
            'description_ru' => 'Описание Ru',
            'description_en' => 'Описание En',
            'description_esp' => 'Описание Esp',
            'title_ru' => 'Название Ru',
            'title_en' => 'Название En',
            'title_esp' => 'Название Esp',
            'duration_ru' => 'Продолжительность Ru',
            'duration_en' => 'Продолжительность En',
            'duration_esp' => 'Продолжительность Esp',
            'best_time_ru' => 'Маршрут Ru',
            'best_time_en' => 'Маршрут En',
            'best_time_esp' => 'Маршрут Esp',
            'map_image' => 'Фото карты',
            'mapFile' => 'Фото карты',
            'image' => 'Фото',
            'imageFile' => 'Фото',
            'price' => 'Цена',
            'alias' => 'Ссылка',
            'view' => 'Количество просмотров',
            'content_ru' => 'Содержание Ru',
            'content_en' => 'Содержание En',
            'content_esp' => 'Содержание Esp',
            'position' => 'Сортировать по',
            'created' => 'Дата создания',
            'updated' => 'Дата обновления',
        ];
    }


    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    public function getDestination()
    {
        return $this->hasOne(Destination::class, ['id' => 'destination_id']);
    }
}
