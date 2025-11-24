<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "category".
 *
 * @property int $id
 * @property string $lang
 * @property string $title
 * @property int $created
 * @property int $updated
 */
class Category extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'category';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['lang', 'title', 'alias', 'created', 'updated'], 'required'],
            [['created', 'updated'], 'integer'],
            [['lang'], 'string', 'max' => 3],
            [['title', 'alias'], 'string', 'max' => 256],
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
            'alias' => 'Ссылка',
            'created' => 'Дата создания',
            'updated' => 'Дата обновления',
        ];
    }

    public function getLanguage()
    {
        return $this->hasOne(Lang::class, ['code' => 'lang']);
    }
}
