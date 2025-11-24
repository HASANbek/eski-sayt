<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "banner".
 *
 * @property int $id
 * @property string $lang
 * @property string $title
 * @property string $short
 * @property string $image
 * @property int $created
 */
class Banner extends \yii\db\ActiveRecord
{

    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'banner';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['lang', 'title', 'short', 'image', 'position', 'created'], 'required'],
            [['position', 'created'], 'integer'],
            [['lang'], 'string', 'max' => 3],
            [['title'], 'string', 'max' => 100],
            [['short', 'image'], 'string', 'max' => 256],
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
            'title' => 'Название',
            'short' => 'Содержание',
            'image' => 'Фото',
            'imageFile' => 'Фото',
            'position' => 'Порядок отображение',
            'created' => 'Дата создания',
        ];
    }

    public function getLanguage()
    {
        return $this->hasOne(Lang::class, ['code' => 'lang']);
    }

}
