<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "tour_plan".
 *
 * @property int $id
 * @property int $tour_id
 * @property string $title_ru
 * @property string $title_en
 * @property string $title_esp
 * @property string $content_ru
 * @property string $content_en
 * @property string $content_esp
 */
class TourPlan extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_plan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tour_id', 'title_ru', 'title_en', 'title_esp', 'content_ru', 'content_en', 'content_esp'], 'required'],
            [['tour_id'], 'integer'],
            [['content_ru', 'content_en', 'content_esp'], 'string'],
            [['title_ru', 'title_en', 'title_esp'], 'string', 'max' => 256],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_id' => 'Туры ID',
            'title_ru' => 'Название Ru',
            'title_en' => 'Название En',
            'title_esp' => 'Название Esp',
            'content_ru' => 'Описание Ru',
            'content_en' => 'Описание En',
            'content_esp' => 'Описание Esp',
        ];
    }
}
