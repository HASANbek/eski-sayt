<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "payment".
 *
 * @property int $id
 * @property string $uuid
 * @property string|null $octo_uuid
 * @property string $auto_capture
 * @property int $init_time
 * @property string|null $user_name
 * @property string|null $user_phone
 * @property string|null $user_email
 * @property float $total_sum
 * @property float|null $refunded_sum
 * @property float|null $transfer_sum
 * @property string $currency
 * @property string $description
 * @property string $return_url
 * @property string $notify_url
 * @property string $language
 * @property string|null $status
 * @property string|null $octo_pay_url
 * @property string|null $errorMessage
 * @property string|null $apiMessageForDevelopers
 * @property string|null $signature
 * @property string|null $hash_key
 * @property string|null $card_country
 * @property string|null $maskedPan
 * @property string|null $rrn
 * @property int|null $riskLevel
 * @property string|null $payed_time
 * @property string|null $card_type
 * @property string|null $is_physical_card
 * @property string| $system_status
 * @property int $updated
 * @property int $created
 */
class Payment extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'payment';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['uuid', 'auto_capture', 'init_time', 'total_sum', 'currency', 'description', 'return_url', 'notify_url', 'language', 'system_status', 'updated', 'created'], 'required'],
            [['init_time', 'riskLevel', 'updated', 'created'], 'integer'],
            [['total_sum', 'refunded_sum', 'transfer_sum'], 'number'],
            [['errorMessage', 'apiMessageForDevelopers'], 'string'],
            [['uuid', 'octo_uuid', 'description', 'return_url', 'notify_url', 'octo_pay_url', 'signature', 'hash_key', 'card_country', 'maskedPan', 'rrn'], 'string', 'max' => 256],
            [['auto_capture', 'currency', 'language', 'card_type'], 'string', 'max' => 10],
            [['user_name', 'user_phone', 'user_email', 'status', 'payed_time', 'is_physical_card'], 'string', 'max' => 50],
            [['uuid'], 'unique'],
            [['octo_uuid'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'uuid' => 'Uuid travelbliss',
            'octo_uuid' => 'Uuid Octobank',
            'auto_capture' => 'Тип платежа (автосписание)',
            'init_time' => 'Время создания платежа',
            'user_name' => 'Пользователь (имя)',
            'user_phone' => 'Пользователь (телефон)',
            'user_email' => 'Пользователь (эл.почта))',
            'total_sum' => 'Сумма платежа',
            'refunded_sum' => 'Возращенная сумма',
            'transfer_sum' => 'Сумма перевода',
            'currency' => 'Валюта платежа',
            'description' => 'Описание платежа',
            'return_url' => 'После успешной оплаты вернуть на страницу',
            'notify_url' => 'Url для уведомлений о статусе платежа',
            'language' => 'Язык интерфейса',
            'status' => 'Статус платежа',
            'octo_pay_url' => 'Платежная ссылка Octobank',
            'errorMessage' => 'Сообщение об ошибке',
            'apiMessageForDevelopers' => 'Программистам (сообщение об ошибке)',
            'signature' => 'Криптографическая подпись',
            'hash_key' => 'Ключ хэширования',
            'card_country' => 'Страна карты',
            'maskedPan' => 'Маскированный номер карты',
            'rrn' => 'RRN',
            'riskLevel' => 'Риск-уровень',
            'payed_time' => 'Время оплаты',
            'card_type' => 'Тип карты',
            'is_physical_card' => 'Физическая карта',
            'updated' => 'Изменено в базе данных',
            'created' => 'Создано в базе данных',
        ];
    }

    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            $this->created = time();
            $this->uuid = uniqid('', true);
            $this->init_time = time();
            $this->return_url = 'https://www.travel-bliss.uz/payment/success';
            $this->notify_url = 'https://www.travel-bliss.uz/payment/notify';
            $this->system_status = 0;
        }
        $this->updated = time();
        return parent::beforeSave($insert);
    }
}
