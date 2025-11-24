<?php
use yii\widgets\ListView;
use common\models\Lang;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$lang = Yii::$app->language;
$this->title = Yii::$app->params['topDestination'][$lang];

?>

<div class="breadcumb-wrapper" data-bg-src="/assets/img/bg/breadcumb-bg.webp">
    <div class="container">
        <div class="breadcumb-content">
            <h1 class="breadcumb-title">
                <?= Yii::$app->params['topDestination'][$lang] ?>
            </h1>
            <ul class="breadcumb-menu">
                <li>
                    <a href="/">
                        <?= Yii::$app->params['homePage'][$lang] ?>
                    </a>
                </li>
                <li>
                    <?= Yii::$app->params['destination'][$lang] ?>
                </li>
            </ul>
        </div>
    </div>
</div>
<section class="space-top space-extra-bottom">
    <div class="container">
        <?php echo ListView::widget([
            'dataProvider' => $dataProvider,
            'options' => [
                'tag' => 'div',
                'class' => 'row masonry-item mb-5',
                //'id' => 'list-wrapper',
            ],
            'itemOptions' => [
                'tag' => 'div',
                'class' => 'col-xl-3 col-lg-4 col-md-6 mb-35',
                //'id' => 'list-wrapper',
            ],
            'itemView' => '_item.php',
            'summary' => '',
            'layout' => "{items}\n{summary}\n{pager}",
            'pager' => [
                'options' => [
                    'tag' => 'div',
                    'class' => 'ot-pagination mt-3 text-center'
                ],
                'optionItems' => [
                    'tag' => 'ul',
                    'class' => false
                ],
                'linkOptions' => ['class' => 'page-link'],
                'linkContainerOptions' => ['class' => 'page-item'],
                'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => false],

            ],
        ]);
        ?>
    </div>
</section>
