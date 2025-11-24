<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "video".
 *
 * @property int $id
 * @property string $lang
 * @property string $alt
 * @property string $image
 * @property string $link
 * @property int $created
 */
class Video extends \yii\db\ActiveRecord
{

    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'video';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['lang', 'alt', 'image', 'link', 'created'], 'required'],
            [['created'], 'integer'],
            [['lang'], 'string', 'max' => 3],
            [['alt'], 'string', 'max' => 100],
            [['image', 'link'], 'string', 'max' => 256],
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
            'alt' => 'Алт информация',
            'image' => 'Фото',
            'imageFile' => 'Фото',
            'link' => 'Ссылка',
            'created' => 'Дата создания',
        ];
    }

    public function getLanguage()
    {
        return $this->hasOne(Lang::class, ['code' => 'lang']);
    }

}
