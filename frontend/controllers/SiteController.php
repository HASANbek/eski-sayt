<?php
namespace frontend\controllers;

use common\models\Payment;
use common\models\Booking;
use common\models\Albom;
use common\models\Destination;
use common\models\Gallery;
use common\models\Review;
use common\models\Tour;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use uzdevid\payme\merchant\CheckoutUrl;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */


    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {

        $tourItems = Tour::find()->orderBy(['position' => SORT_ASC])->limit('3')->all();
        $destinationItems = Destination::find()->limit('3')->all();
        $tourCount = Tour::find()->count();
        $destCount = Destination::find()->count();
        $reviewItems = Review::find()->where(['status' => 1])->all();
        $reviewCount = Review::find()->where(['status' => 1])->count();

        return $this->render('index', [
            'tourItems' => $tourItems,
            'destinationItems' => $destinationItems,
            'tourCount' => $tourCount,
            'destCount' => $destCount,
            'reviewItems' => $reviewItems,
            'reviewCount' => $reviewCount
        ]);
    }

//    public function actionCheckout(): yii\web\Response {
//        $merchant_id = "6463695446dc38b1c4670714";
//
//        $account = [
//            'order_id' => "1",
//        ];
//
//        $amount = 100000;
//
//        $params = [
//            'l' => 'uz',
//            'c' => 'https://travel-bliss.uz/site/checkout',
//            'ct' => 15000,
//            'cr' => 'uzs'
//        ];
//
//        $checkout_url = CheckoutUrl::generate($merchant_id, $account, $amount, $params);
//        return $this->redirect($checkout_url);
//    }

//    public function actionBooking()
//    {
//
//        $model = new Booking();
//        $model->tour_id = 0;
//        $model->created = time();
//
//        if ($model->load(Yii::$app->request->post())) {
//            $model->begin_date = strtotime($model->begin_date);
//            $model->finish_date = strtotime($model->finish_date);
//            if ($model->save())
//            {
//                return $this->refresh();
//            }
//        }
//
//        return $this->render('booking', [
//            'model' => $model,
//        ]);
//    }

    public function actionAlbum()
    {

        $dataProvider = new ActiveDataProvider([
            'query' => Albom::find(),
            'pagination' => [
                'pageSize' => 12,
                'forcePageParam' => false,
                'pageSizeParam' => false
            ]
        ]);

        return $this->render('album', [
            'dataProvider' => $dataProvider,
        ]);

    }

    public function actionPhoto($id)
    {
        $model = Albom::find()->where(['id' => $id])->one();
        if (!empty($model)) {
            $dataProvider = new ActiveDataProvider([
                'query' => Gallery::find()->where(['albom_id' => $id]),
                'pagination' => [
                    'pageSize' => 12,
                    'forcePageParam' => false,
                    'pageSizeParam' => false
                ]
            ]);

            return $this->render('photo', [
                'dataProvider' => $dataProvider,
                'model' => $model,
            ]);
        } else {
            throw new \yii\web\NotFoundHttpException('The requested page does not exist.');
        }

    }

    public function actionContact()
    {

        return $this->render('contact');
    }

    public function actionNotify() {

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $request = Yii::$app->request;
        $data = $request->getRawBody();
        $data = json_decode($data, true);
        if (isset($data['shop_transaction_id']) && isset($data['octo_payment_UUID'])) {
            $model = Payment::find()->where(['octo_uuid' => $data['octo_payment_UUID']])->andWhere(['uuid' => $data['shop_transaction_id']])->one();
            if (!empty($model)) {
                $model->load($data, '');
                $model->updated = time();
                if ($model->save(false)) {
                    return [
                        'status' => 'success',
                        'message' => 'Success'
                    ];
                } else {
                    return [
                        'status' => 'error',
                        'message' => $model->errors
                    ];
                }
            } else {
                return [
                    'status' => 'error',
                    'message' => 'Not found'
                ];
            }
        }

    }

    public function actionSuccess($octo_status) {

        $this->redirect(['site/index']);

    }
}
