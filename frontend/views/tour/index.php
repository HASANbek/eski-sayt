<?php

use yii\widgets\ListView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$lang = Yii::$app->language;
$this->title = Yii::$app->params['ourTours'][$lang];

?>
<div class="breadcumb-wrapper" data-bg-src="/assets/img/bg/breadcumb-bg.webp">
    <div class="container">
        <div class="breadcumb-content">
            <h1 class="breadcumb-title">
                <?= Yii::$app->params['ourTours'][$lang] ?>
            </h1>
            <ul class="breadcumb-menu">
                <li>
                    <a href="/">
                        <?= Yii::$app->params['homePage'][$lang] ?>
                    </a>
                </li>
                <li>
                    <?= Yii::$app->params['ourTours'][$lang] ?>
                </li>
            </ul>
        </div>
    </div>
</div>
<section class="ot-tour-wrapper space-top space-extra-bottom">
    <div class="container">
        <div class="row">
            <div class="col-xxl-4 col-lg-5">
                <aside class="sidebar-area">
                    <div class="widget widget_categories">
                        <h1 class="widget_title">
                            <?= Yii::$app->params['topDestination'][$lang] ?>
                        </h1>
                        <ul>
                            <?php foreach ($destinationItems as $destinationItem):
                                switch ($lang):
                                    case 'ru':
                                        $title = $destinationItem->title_ru;
                                        break;
                                    case 'en':
                                        $title = $destinationItem->title_en;
                                        break;
                                    case 'it':
                                        $title = $destinationItem->title_esp;
                                        break;
                                endswitch;?>
                                <li>
                                    <a href="/destination/<?= $destinationItem->alias ?>">
                                        <?= $title ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </aside>
            </div>
            <div class="col-xxl-8 col-lg-7">
                <?php echo ListView::widget([
                    'dataProvider' => $dataProvider,
                    'options' => [
                        'tag' => 'div',
                        'class' => 'row',
                        //'id' => 'list-wrapper',
                    ],
                    'itemOptions' => [
                        'tag' => 'div',
                        'class' => 'col-xl-6 col-lg-12 col-md-6 mb-30',
                        //'id' => 'list-wrapper',
                    ],
                    'itemView' => '_item.php',
                    //'summary' => '',
                    'layout' => "{summary}\n{items}\n{pager}",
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
                        'disabledListItemSubTagOptions' => ['tag' => 'span', 'class' => false],

                    ],
                ]);
                ?>
            </div>
        </div>
    </div>
</section>