<?php
use yii\widgets\ListView;

$lang = Yii::$app->language;
$this->title = Yii::$app->params['album'][$lang];
 ?>

<div class="breadcumb-wrapper" data-bg-src="/assets/img/bg/breadcumb-bg.webp">
    <div class="container">
        <div class="breadcumb-content">
            <h1 class="breadcumb-title">
                <?=$this->title?>
            </h1>
            <ul class="breadcumb-menu">
                <li>
                    <a href="index.html">
                        <?=Yii::$app->params['homePage'][$lang]?>
                    </a>
                </li>
                <li>
                    <?=$this->title?>
                </li>
            </ul>
        </div>
    </div>
</div>
<section class="ot-blog-wrapper space-top space-extra-bottom">
    <div class="container">
        <?php echo ListView::widget([
            'dataProvider' => $dataProvider,
            'options' => [
                'tag' => 'div',
                'class' => 'row',
                //'id' => 'list-wrapper',
            ],
            'itemOptions' => [
                'tag' => 'div',
                'class' => 'col-xxl-4 col-lg-4',
                //'id' => 'list-wrapper',
            ],
            'itemView' => '_itemAlbum.php',
            'summary' => '',
            'layout' => "{items}\n{summary}\n{pager}",
            'pager' => [
                'options' => [
                    'tag' => 'nav',
                    'class' => 'pagination-outer mt-4 col-md-12 mb-5'
                ],
                'optionItems' => [
                    'tag' => 'ul',
                    'class' => 'pagination'
                ],
                'linkOptions' => ['class' => 'page-link'],
                'linkContainerOptions' => ['class' => 'page-item'],
                'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link'],

            ],
        ]);
        ?>
    </div>
</section>