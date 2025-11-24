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
        $content = $model->content_ru;
        break;
    case 'en':
        $title = $model->title_en;
        $description = $model->description_en;
        $content = $model->content_en;
        break;
    case 'it':
        $title = $model->title_esp;
        $description = $model->description_esp;
        $content = $model->content_esp;
        break;
endswitch;
$this->title = $title;
?>

<div class="breadcumb-wrapper" data-bg-src="/uploads/destination/<?=$model->image?>">
    <div class="container">
        <div class="breadcumb-content">
            <h1 class="breadcumb-title">
                <?=$title?>
            </h1>
            <ul class="breadcumb-menu">
                <li>
                    <a href="/">
                        <?=Yii::$app->params['homePage'][$lang]?>
                    </a>
                </li>
                <li>
                    <a href="/destination/all">
                        <?=Yii::$app->params['destination'][$lang]?>
                    </a>
                </li>
                <li>
                    <?=$title?>
                </li>
            </ul>
        </div>
    </div>
</div>
<section class="space-top space-extra-bottom">
    <div class="container">
        <h3 class="h4 mb-20">
            <?=Yii::$app->params['ourTours'][$lang]?>
        </h3>
        <div class="row mb-30" data-slide-show="3" data-md-slide-show="2" data-sm-slide-show="1">
            <?php echo \common\widgets\PopularTour::widget([
                'var' => [
                    'class' => 'col-lg-4 col-md-6',
                    'tour_id' => 'all',
                    'destination_id' => $model->id,
                    'limit' => 'all'
                ]
            ]); ?>
        </div>

        <div class="destination-details">
            <h2 class="h3 destination-title">
                <i class="fas fa-location-dot"></i>
                <?=$title?>
            </h2>
            <p class="mb-4">
                <?=$content?>
            </p>
        </div>
    </div>
</section>
