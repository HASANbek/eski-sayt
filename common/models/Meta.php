<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "meta".
 *
 * @property int $id
 * @property int $seo_id
 * @property int $type
 * @property string $name
 * @property string $content_ru
 * @property string $content_en
 * @property string $content_esp
 * @property int $created
 */
class Meta extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'meta';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['seo_id', 'type', 'name', 'content_ru', 'content_en', 'content_esp', 'created'], 'required'],
            [['seo_id', 'type', 'created'], 'integer'],
            [['name'], 'string', 'max' => 256],
            [['content_ru', 'content_en', 'content_esp'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'seo_id' => 'СЕО',
            'type' => 'Тип',
            'name' => 'Название',
            'content_ru' => 'Контент Ru',
            'content_en' => 'Контент En',
            'content_esp' => 'Контент Esp',
            'created' => 'Дата создания',
        ];
    }

    public function getSeo() {
        return $this->hasOne(Seo::class, ['id' => 'seo_id']);
    }
}
