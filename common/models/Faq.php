<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "faq".
 *
 * @property int $id
 * @property string $lang
 * @property string $full_name
 * @property string $email
 * @property string $phone
 * @property string $question
 * @property string $answer
 * @property int $status
 * @property int $created
 * @property int $updated
 */
class Faq extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'faq';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['lang', 'question', 'answer', 'status', 'created', 'updated'], 'required'],
            [['answer'], 'string'],
            [['status', 'created', 'updated'], 'integer'],
            [['lang'], 'string', 'max' => 3],
            [['full_name', 'email', 'phone'], 'string', 'max' => 45],
            [['question'], 'string', 'max' => 256],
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
            'question' => 'Вопрос',
            'answer' => 'Ответ',
            'status' => 'Статус',
            'created' => 'Дата создания',
            'updated' => 'Дата обновления',
        ];
    }

    public function getLanguage()
    {
        return $this->hasOne(Lang::class, ['code' => 'lang']);
    }
}
