<?php

namespace frontend\controllers;

use common\models\Contact;
use common\models\Review;
use Yii;
use yii\rest\ActiveController;
use yii\web\Response;
use common\models\Telegram;

class ApiController extends ActiveController {

    public $modelClass = 'common\models\Tour';

    public function actions()
    {
        $actions = parent::actions();

        // disable the "delete" and "create" actions
        unset($actions['index']);
        unset($actions['view']);
        unset($actions['create']);
        unset($actions['update']);
        unset($actions['delete']);

        return $actions;
    }

    public function actionContact() {
        $request = Yii::$app->request;
        $name = $request->post('name');
        $email = $request->post('email');
        $number = $request->post('number');
        $subject = $request->post('subject');
        $message = $request->post('message');
        if (Yii::$app->request->isPost) {
            $model = new Contact();
            $model->lang = Yii::$app->language;
            $model->full_name = $name;
            $model->email = $email;
            $model->phone = $number;
            $model->subject = $subject;
            $model->message = $message;
            $model->created = time();
            if ($model->save()) {
                // сюда нужно вписать токен вашего бота
                $token = '1092767043:AAEA5gm8bmaoBctDC5mNDG0OJwy1EkRNmrc';

                // сюда нужно вписать ваш внутренний айдишник
                $chat = '-1002256277507';
                $text = '<b>Новая заявка на контакты</b>' . PHP_EOL .
                    '<b>№:</b> ' . $model->id . PHP_EOL .
                    '<b>Имя:</b> ' . $name . PHP_EOL .
                    '<b>Эл.адрес:</b> ' . $email . PHP_EOL .
                    '<b>Номер телефона:</b> ' . $number . PHP_EOL .
                    '<b>Тема:</b> ' . $subject . PHP_EOL .
                    '<b>Сообщение:</b> ' . $message . PHP_EOL .
                    '<b>Дата:</b> ' . $model->created . PHP_EOL;

                $telegram = new Telegram();
                $telegram->sendMessage($token, $chat, $text);
                return 'true';
            } else {
                return 'false';
            }
        }
    }

//    public function actionReview() {
//
//        $request = Yii::$app->request;
//        $tour_id = $request->post('tour_id');
//        $star = $request->post('star');
//        $full_name = $request->post('full_name');
//        $email = $request->post('email');
//        $content = $request->post('content');
//        if (Yii::$app->request->isPost) {
//            $model = new Review();
//            $model->tour_id = $tour_id;
//            $model->star = $star;
//            $model->full_name = $full_name;
//            $model->country = $email;
//            $model->content = $content;
//            $model->status = 0;
//            $model->created = time();
//            if ($model->save()) {
//                return 'true';
//            } else {
//                return 'false';
//            }
//        }
//
//    }

    public function actionBooking() {

        $request = Yii::$app->request;
        $crf = $request->post('_csrf-frontend');
        $tour_id = $request->post('tour_id');
        $first_name = $request->post('first_name');
        $last_name = $request->post('last_name');
        $email = $request->post('email');
        $hotel_name = $request->post('hotel_name');
        $date = $request->post('date');
        $time = $request->post('time');
        $adult = $request->post('adult', '0');
        $child = $request->post('child', '0');
        if ($child == null) {
            $child = 0;
        }
        $message = $request->post('message', ' ');
        if ($request->isPost) {
            $model = new \common\models\Booking();
            $model->tour_id = $tour_id;
            $model->first_name = $first_name;
            $model->last_name = $last_name;
            $model->email = $email;
            $model->hotel_name = $hotel_name;
            $model->date = strtotime($date);
            $model->time = $time;
            $model->person = $adult;
            $model->child = $child;
            $model->message = $message;
            $model->status = 0;
            $model->created = time();
            if ($model->save(false)) {
                // сюда нужно вписать токен вашего бота
                $token = '1092767043:AAEA5gm8bmaoBctDC5mNDG0OJwy1EkRNmrc';

                // сюда нужно вписать ваш внутренний айдишник
                $chat = '-1002256277507';
                $text = '<b>Новая заявка на бронирование</b>' . PHP_EOL .
                    '<b>№:</b> ' . $model->id . PHP_EOL .
                    '<b>Тур:</b> ' . $model->tour->title_ru . PHP_EOL .
                    '<b>Имя:</b> ' . $first_name . PHP_EOL .
                    '<b>Фамилия:</b> ' . $last_name . PHP_EOL .
                    '<b>Эл.адрес:</b> ' . $email . PHP_EOL .
                    '<b>Сообщение:</b> ' . $message . PHP_EOL .
                    '<b>Дата:</b> ' . $date . PHP_EOL .
                    '<b>Время:</b> ' . $time . PHP_EOL .
                    '<b>Взрослые:</b> ' . $adult . PHP_EOL .
                    '<b>Телефон:</b> ' . $child . PHP_EOL .
                    '<b>Отель:</b> ' . $hotel_name . PHP_EOL;

                $telegram = new Telegram();
                $telegram->sendMessage($token, $chat, $text);
                return 'true';
            } else {
                return 'false';
            }
        }
    }

}