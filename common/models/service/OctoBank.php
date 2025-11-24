<?php

namespace common\models\service;

use Yii;
use yii\base\Component;
use yii\httpclient\Client;
use common\models\Payment;

class OctoBank extends Component
{

    public const apiBaseUrl = 'https://secure.octo.uz';
    public const method = 'POST';
    public const octoShopId = 24751;
    public const octoSecret = 'a49812f2-2da2-4de0-a224-8aee7383375f';
    public const testMode = false;
    public const paymentMethod = 'bank_card';
    public const ttl = 720;



    public function getPreparePayment($data)
    {
        $setDataUser = [
            'octo_shop_id' => self::octoShopId,
            'octo_secret' => self::octoSecret,
            'shop_transaction_id' => $data->uuid,
            'auto_capture' => $data->auto_capture,
            'test' => self::testMode,
            'init_time' => date('Y-m-d H:i:s', $data->init_time),
            'user_data' => [
                'user_id' => $data->user_name,
                'phone' => $data->user_phone,
                'email' => $data->user_email,
            ],
            'total_sum' => number_format($data->total_sum, 1, '.', ''),
            'currency' => $data->currency,
            'description' => $data->description,
            'payment_methods' => [
                ['method' => self::paymentMethod]
            ],
            'return_url' => $data->return_url,
            'notify_url' => $data->notify_url,
            'language' => $data->language,
            'ttl' => self::ttl,
        ];

        $setData = [
            'octo_shop_id' => self::octoShopId,
            'octo_secret' => self::octoSecret,
            'shop_transaction_id' => $data->uuid,
            'auto_capture' => $data->auto_capture,
            'test' => self::testMode,
            'init_time' => date('Y-m-d H:i:s', $data->init_time),
            'total_sum' => number_format($data->total_sum, 1, '.', ''),
            'currency' => $data->currency,
            'description' => $data->description,
            'payment_methods' => [
                ['method' => self::paymentMethod]
            ],
            'return_url' => $data->return_url,
            'notify_url' => $data->notify_url,
            'language' => $data->language,
            'ttl' => self::ttl,
        ];

        if ($data->user_name != null && $data->user_phone != '' && $data->user_email != 0) {
            $sendData = $setDataUser;
        } else {
            $sendData = $setData;
        }

        $client = new Client();
        $response = $client->createRequest()
            ->setMethod(self::method)
            ->setFormat(Client::FORMAT_JSON)
            ->setUrl(self::apiBaseUrl . '/prepare_payment')
            ->setData($sendData)
            ->send();

        if ($response->isOk) {
            return $response->data;
        } else {
            return $response->content;
        }

    }

    public function getPaymentStatus($data)
    {
        $setData = [
            'octo_shop_id' => self::octoShopId,
            'octo_secret' => self::octoSecret,
            'shop_transaction_id' => $data->uuid,
        ];

        $client = new Client();
        $response = $client->createRequest()
            ->setMethod(self::method)
            ->setFormat(Client::FORMAT_JSON)
            ->setUrl(self::apiBaseUrl . '/prepare_payment')
            ->setData($setData)
            ->send();

        if ($response->isOk) {
            return $response->data;
        } else {
            return 'Error';
        }
    }
}