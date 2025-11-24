<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "gallery".
 *
 * @property int $id
 * @property int $albom_id
 * @property string $image
 * @property string $alt
 * @property int $created
 */
class Gallery extends \yii\db\ActiveRecord
{
    public $imageFile;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'gallery';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['albom_id', 'image', 'alt', 'created'], 'required'],
            [['albom_id', 'created'], 'integer'],
            [['image', 'alt'], 'string', 'max' => 256],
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
            'albom_id' => 'Альбом',
            'image' => 'Фото',
            'imageFile' => 'Фото',
            'alt' => 'Alt информация',
            'created' => 'Дата создания',
        ];
    }
}
