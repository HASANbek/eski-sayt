<?php
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model common\models\Tour */

$lang = Yii::$app->language;
switch ($lang):
    case 'ru':
        $title = $model->title_ru;
        $duration = $model->duration_ru;
        $best_time = $model->best_time_ru;
        $destination = $model->destination->title_ru;
        break;
    case 'en':
        $title = $model->title_en;
        $duration = $model->duration_en;
        $best_time = $model->best_time_en;
        $destination = $model->destination->title_en;
        break;
    case 'it':
        $title = $model->title_esp;
        $duration = $model->duration_esp;
        $best_time = $model->best_time_esp;
        $destination = $model->destination->title_esp;
        break;
endswitch;
?>
<div class="tour-card">
    <div class="tour-card__img">
        <img src="/uploads/tour/<?=$model->image?>" alt="<?=$title?>" style="width: 100%; background-size: cover">
    </div>
    <div class="tour-card__content">
        <div class="tour-card__top">
            <a class="tour-card__location" href="/destination/<?=$model->destination->alias?>">
                <i class="fa-light fa-location-dot"></i>
                <?=$destination?>
            </a>
            <div class="tour-card__rating">
                <i class="fa-solid fa-star-sharp"></i>
                <i class="fa-solid fa-star-sharp"></i>
                <i class="fa-solid fa-star-sharp"></i>
                <i class="fa-solid fa-star-sharp"></i>
                <i class="fa-solid fa-star-sharp"></i>
            </div>
        </div>
        <h1 class="tour-card__title">
            <a href="/tour/<?=$model->alias?>">
                <?=$title?>
            </a>
        </h1>
        <div class="tour-meta">
            <span>
                <b>
                    <i class="fa-light fa-clock"></i>
                    <?=Yii::$app->params['duration'][$lang]?>:
                </b>
                <?=$duration?>
            </span>
            <br>
            <span>
                <b>
                    <i class="fa-light fa-route"></i>
                    <?=Yii::$app->params['routes'][$lang]?>:
                </b>
                <?=$best_time?>
            </span>
        </div>
        <div class="tour-card__bottom">
            <span class="tour-card__price">
                <?=Yii::$app->params['from'][$lang]?>
                <span class="price">
                    $<?=$model->price?>
                </span>
            </span>
            <a href="/tour/<?=$model->alias?>" class="link-btn">
                <?=Yii::$app->params['seeDetails'][$lang]?>
                <i class="fas fa-arrow-up-right"></i>
            </a>
        </div>
    </div>
</div>