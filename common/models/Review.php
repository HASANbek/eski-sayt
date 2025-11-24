<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "review".
 *
 * @property int $id
 * @property int $tour_id
 * @property int $star
 * @property string $full_name
 * @property string $country
 * @property string $content
 * @property int $status
 * @property int $created
 */
class Review extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'review';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tour_id', 'star', 'full_name', 'country', 'content', 'status', 'created'], 'required'],
            [['tour_id', 'created', 'star', 'status'], 'integer'],
            [['full_name', 'country'], 'string', 'max' => 45],
            [['content'], 'string', 'max' => 256],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_id' => 'Тур',
            'star' => 'Star',
            'full_name' => 'ФИО',
            'country' => 'Страна',
            'content' => 'Содержание',
            'status' => 'Статус',
            'created' => 'Дата создания',
        ];
    }
}
