<?php

namespace frontend\controllers;

use common\models\Destination;
use common\models\DestinationSearch;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class DestinationController extends Controller {

    public function actionIndex() {

        $dataProvider = new ActiveDataProvider([
            'query' => Destination::find(),
            'pagination' => [
                'pageSize' => 8,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);

    }

    public function actionView($alias) {

            $model = $this->findModel($alias);
            if (!empty($model)) {
                return $this->render('view', [
                    'model' => $model,
                ]);
            } else {
                throw new NotFoundHttpException('Destination not found');
            }



    }

    protected function findModel($alias) {
        if (($model = Destination::findOne(['alias' => $alias])) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('404');
        }
    }

}