<?php
use common\models\Lang;

/* @var $this yii\web\View */
/* @var $model common\models\Destination */

$lang = Yii::$app->language;
switch ($lang):
    case 'ru':
        $title = $model->title_ru;
        $content = $model->content_ru;
        break;
    case 'en':
        $title = $model->title_en;
        $content = $model->content_en;
        break;
    case 'it':
        $title = $model->title_esp;
        $content = $model->content_esp;
        break;
endswitch;
$this->title = $title;
?>

<div class="breadcumb-wrapper" data-bg-src="/assets/img/bg/breadcumb-bg.webp">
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
                    <?=$title?>
                </li>
            </ul>
        </div>
    </div>
</div>
<section class="space-top space-extra-bottom">
    <div class="container">
        <div class="destination-details">
            <p class="mb-4">
                <?=$content?>
            </p>

            <?php if (count($teamItems) > 0 && Yii::$app->request->url == '/' . $lang . '/page/about'):?>
                <div class="row gy-30">
                    <?php foreach ($teamItems as $teamItem):?>
                    <div class="col-md-6 col-lg-4 col-xl-3 ">
                        <div class="ot-team team-box">
                            <div class="team-img">
                                <img decoding="async" src="/uploads/team/<?=$teamItem->image?>" alt="<?=$teamItem->name?>">
                                <div class="team-social">
                                    <div class="play-btn">
                                        <i class="far fa-plus"></i>
                                    </div>
                                    <div class="ot-social">
                                        <a href="#" class="icon-bg-custom">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="#" class="icon-bg-custom">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                        <a href="#" class="icon-bg-custom">
                                            <i class="fa-brands fa-dribbble"></i>
                                        </a>
                                        <a href="http://linedin.com" class="icon-bg-custom">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="team-content">
                                <h3 class="box-title">
                                    <a href="javascript:void(0)">
                                        <?=$teamItem->name?>
                                    </a>
                                </h3>
                                <span class="team-desig">
                                    <?=$teamItem->position?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach;?>
                    <hr>
                </div>
            <?php endif;?>

            <h1 class="h4 mb-20">
                <?=Yii::$app->params['ourTours'][$lang]?>
            </h1>
            <div class="row mb-30 ot-carousel slider-shadow" data-slide-show="3" data-md-slide-show="2" data-sm-slide-show="1">

                <?php echo \common\widgets\PopularTour::widget([
                        'var' => [
                            'class' => 'col-lg-4 col-md-6',
                            'tour_id' => 'all',
                            'destination_id' => 'all',
                            'limit' => '3'
                        ]
                ]); ?>
            </div>
        </div>
    </div>
</section>
