<?php

namespace frontend\controllers;

use common\models\Page;
use yii\web\Controller;
use common\models\Team;
use Yii;

class PageController extends Controller
{

    public function actionView($alias)
    {

        $model = Page::find()->where(['alias' => $alias])->one();
        if(!empty($model)) {
            $teamItems = Team::find()->where(['lang' => Yii::$app->language])->all();

            return $this->render('view', [
                'model' => $model,
                'teamItems' => $teamItems
            ]);
        } else {
            throw new \yii\web\NotFoundHttpException('The requested page does not exist.');
        }

    }

}