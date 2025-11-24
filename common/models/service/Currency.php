<?php

namespace common\models\service;

use Yii;
use yii\base\Component;

class Currency extends Component {

    public static function getCurrency($id) {

        $client = new \yii\httpclient\Client();
        $response = $client->createRequest()
                ->setMethod('GET')
                ->setUrl('https://cbu.uz/uz/arkhiv-kursov-valyut/json/')
                ->send();

        if ($response->isOk) {
            $data = $response->data;
            for ($i = 0; $i < count($data); $i++) {
                if ($data[$i]['id'] == $id) {
                    return $data[$i]['Rate'];
                }
            }
        }

    }
}