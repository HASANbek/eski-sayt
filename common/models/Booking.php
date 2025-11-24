<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "booking".
 *
 * @property int $id
 * @property int $tour_id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $hotel_name
 * @property int $date
 * @property string $time
 * @property int $person
 * @property int $child
 * @property string $message
 * @property int $status
 * @property int $created
 */
class Booking extends \yii\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'booking';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tour_id', 'first_name', 'last_name', 'email', 'hotel_name', 'date', 'time', 'person', 'message', 'status', 'created'], 'required'],
            [['tour_id', 'date', 'person', 'child', 'status', 'created'], 'integer'],
            [['first_name', 'last_name', 'email', 'time'], 'string', 'max' => 45],
            [['hotel_name', 'message'], 'string', 'max' => 256],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tour_id' => 'Тур',
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'email' => 'Эл.адрес',
            'hotel_name' => 'Название отеля',
            'date' => 'Дата',
            'time' => 'Время',
            'person' => 'Взрослые',
            'child' => 'Дети',
            'message' => 'Сообщение',
            'status' => 'Статус',
            'created' => 'Дата создания',
        ];
    }

    public function getTour()
    {
        return $this->hasOne(Tour::className(), ['id' => 'tour_id']);
    }
}
