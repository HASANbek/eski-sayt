<?php

namespace common\models;


use yii\base\Component;

class Telegram extends Component
{

    public function sendMessage($token, $chat, $text)
    {
        $ch = curl_init();
        curl_setopt_array(
            $ch,
            array(
                CURLOPT_URL => 'https://api.telegram.org/bot' . $token . '/sendMessage',
                CURLOPT_POST => TRUE,
                CURLOPT_RETURNTRANSFER => TRUE,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_POSTFIELDS => array(
                    'chat_id' => $chat,
                    'text' => $text,
                    'parse_mode' => 'HTML',

                ),
            )
        );
        curl_exec($ch);
    }

}