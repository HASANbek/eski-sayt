<?php

namespace frontend\controllers;

use common\models\Category;
use common\models\Destination;
use common\models\Tour;
use common\models\TourPhoto;
use common\models\TourPlan;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use Yii;

class TourController extends Controller
{

    public function actionIndex()
    {

        $dataProvider = new ActiveDataProvider([
            'query' => Tour::find()->orderBy(['position' => SORT_ASC]),
            'pagination' => [
                'pageSize' => 10,
                'forcePageParam' => false,
                'pageSizeParam' => false
            ],
        ]);
        $destinationItems = Destination::find()->orderBy('rand()')->all();

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'destinationItems' => $destinationItems,
        ]);

    }

    public function actionView($alias)
    {

        $model = Tour::find()->andWhere(['alias' => $alias])->one();
        if (!empty($model)) {
            $tourPlanItems = TourPlan::find()->where(['tour_id' => $model->id])->all();
            $photoItems = TourPhoto::find()->where(['tour_id' => $model->id])->all();

            return $this->render('view', [
                'model' => $model,
                'tourPlanItems' => $tourPlanItems,
                'photoItems' => $photoItems
            ]);
        } else {
            throw new \yii\web\NotFoundHttpException('The requested page does not exist.');
        }

    }

}