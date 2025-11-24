<?php
use yii\helpers\Url;
use common\models\Lang;

/* @var $this yii\web\View */
/* @var $model common\models\Destination */
$lang = Yii::$app->language;
switch ($lang):
    case 'ru':
        $title = $model->title_ru;
        $description = $model->description_ru;
        break;
    case 'en':
        $title = $model->title_en;
        $description = $model->description_en;
        break;
    case 'it':
        $title = $model->title_esp;
        $description = $model->description_esp;
        break;
endswitch;

?>

<div class="trip-box">
    <div class="trip-box__img">
        <img src="/uploads/destination/<?=$model->image?>" alt="<?=$title?>">
    </div>
    <div class="trip-box__content">
        <h2 class="trip-box__title box-title">
            <i class="fas fa-location-dot"></i>
            <a href="<?=$model->alias?>">
                <?=$title?>
            </a>
        </h2>
<!--        <span class="trip-box__count">-->
<!--            6+Trips-->
<!--        </span>-->
    </div>
</div>
