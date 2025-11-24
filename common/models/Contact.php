<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "contact".
 *
 * @property int $id
 * @property string $lang
 * @property string $full_name
 * @property string $email
 * @property string $phone
 * @property string $subject
 * @property string $message
 * @property int $created
 */
class Contact extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contact';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['lang', 'full_name', 'email', 'phone', 'subject', 'message', 'created'], 'required'],
            [['created'], 'integer'],
            [['lang'], 'string', 'max' => 3],
            [['full_name', 'email', 'phone'], 'string', 'max' => 45],
            [['subject', 'message'], 'string', 'max' => 256],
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
            'full_name' => 'ФИО',
            'email' => 'Эл.адрес',
            'phone' => 'Телефон',
            'subject' => 'Тема',
            'message' => 'Сообщение',
            'created' => 'Дата создания',
        ];
    }

    public function getLanguage()
    {
        return $this->hasOne(Lang::class, ['code' => 'lang']);
    }
}
