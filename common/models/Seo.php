<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "seo".
 *
 * @property int $id
 * @property string $title_ru
 * @property string $title_en
 * @property string $title_esp
 * @property string $url
 * @property int $status
 * @property int $updated
 * @property int $created
 */
class Seo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'seo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title_ru', 'title_en', 'title_esp', 'url', 'status', 'updated', 'created'], 'required'],
            [['status', 'updated', 'created'], 'integer'],
            [['title_ru', 'title_en', 'title_esp', 'url'], 'string', 'max' => 256],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title_ru' => 'Название Ru',
            'title_en' => 'Название En',
            'title_esp' => 'Название Esp',
            'url' => 'Ссылка',
            'status' => 'Статус',
            'updated' => 'Дата обновления',
            'created' => 'Дата создания',
        ];
    }
}
