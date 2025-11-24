<?php
use yii\helpers\Url;
use yii\widgets\ListView;

$lang = Yii::$app->language;
switch ($lang):
    case 'ru':
        $title = $model->title_ru;
        break;
    case 'en':
        $title = $model->title_en;
        break;
    case 'it':
        $title = $model->title_esp;
        break;
endswitch;
$this->title = $title;
?>
<div class="breadcumb-wrapper" data-bg-src="/assets/img/bg/breadcumb-bg.webp">
    <div class="container">
        <div class="breadcumb-content">
            <h1 class="breadcumb-title">
                <?=$this->title?>
            </h1>
            <ul class="breadcumb-menu">
                <li>
                    <a href="/">
                        <?=Yii::$app->params['homePage'][$lang]?>
                    </a>
                </li>
                <li>
                    <a href="/album/all">
                        <?=Yii::$app->params['album'][$lang]?>
                    </a>
                </li>
                <li>
                    <?=$this->title?>
                </li>
            </ul>
        </div>
    </div>
</div>
<div class="space">
    <div class="container">
        <div class="title-area text-center">
            <span class="sub-title justify-content-center">
                <span class="shape left">
                    <span class="dots"></span>
                </span>
                Travel Image
                <span class="shape right">
                    <span class="dots"></span>
                </span>
            </span>
            <h2 class="sec-title">
                Image Gallery
            </h2>
        </div>
        <?php echo ListView::widget([
            'dataProvider' => $dataProvider,
            'options' => [
                'tag' => 'div',
                'class' => 'row gy-30 masonary-active',
                //'id' => 'list-wrapper',
            ],
            'itemOptions' => [
                'tag' => 'div',
                'class' => 'col-md-4 col-xxl-3 filter-item',
                //'id' => 'list-wrapper',
            ],
            'itemView' => '_itemPhoto.php',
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
</div>