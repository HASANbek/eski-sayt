<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "menu".
 *
 * @property int $id
 * @property int $type
 * @property int $menu_id
 * @property string $name_ru
 * @property string $name_en
 * @property string $name_uz
 * @property string $alias
 * @property int $position
 * @property int $created
 */
class Menu extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'menu';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type','name_ru', 'name_en', 'name_uz', 'alias', 'position', 'created'], 'required'],
            [['type', 'menu_id', 'position', 'created'], 'integer'],
            [['name_ru', 'name_en', 'name_uz', 'alias'], 'string', 'max' => 256],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'type' => 'Тип',
            'menu_id' => 'Меню',
            'name_ru' => 'Название Ru',
            'name_en' => 'Название En',
            'name_uz' => 'Название Esp',
            'alias' => 'Cсылка',
            'position' => 'Позиция',
            'created' => 'Создано',
        ];
    }

    public function getMenu() {
        return $this->hasOne(Menu::className(), ['id' => 'menu_id']);
    }
}
