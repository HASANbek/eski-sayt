<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "team".
 *
 * @property int $id
 * @property string $lang
 * @property string $name
 * @property string $position
 * @property string $image
 * @property int $created
 * @property int $updated
 */
class Team extends \yii\db\ActiveRecord
{
    public $imageFile;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'team';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['lang', 'name', 'position', 'image', 'created', 'updated'], 'required'],
            [['created', 'updated'], 'integer'],
            [['lang'], 'string', 'max' => 3],
            [['name', 'position', 'image'], 'string', 'max' => 256],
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
            'name' => 'ФИО',
            'position' => 'Должность',
            'image' => 'Фото',
            'imageFile' => 'Фото',
            'created' => 'Дата создания',
            'updated' => 'Дата обновления',
        ];
    }

    public function getLanguage()
    {
        return $this->hasOne(Lang::class, ['code' => 'lang']);
    }
}
