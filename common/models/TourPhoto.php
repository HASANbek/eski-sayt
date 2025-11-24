<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "tour_photo".
 *
 * @property int $id
 * @property int $tour_id
 * @property string $image
 * @property string $alt
 */
class TourPhoto extends \yii\db\ActiveRecord
{

    public $imageFile;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tour_photo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tour_id', 'image', 'alt'], 'required'],
            [['tour_id'], 'integer'],
            [['image', 'alt'], 'string', 'max' => 256],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_id' => 'Tour ID',
            'image' => 'Image',
            'alt' => 'Alt',
        ];
    }
}
