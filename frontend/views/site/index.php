<?php

/* @var $this yii\web\View */
frontend\assets\JqueryAsset::register($this);
$lang = Yii::$app->language;

// Optimized Homepage Title
switch ($lang):
    case 'ru':
        $this->title = 'Туры по Узбекистану 2025 | Путешествия по Шелковому Пути | TravelBliss';
        $metaDesc = 'Откройте для себя древние города Узбекистана: Самарканд, Бухару, Хиву. Экскурсии по Великому Шелковому Пути от $45. Лицензированный туроператор TravelBliss.';
        break;
    case 'en':
        $this->title = 'Uzbekistan Tours 2025 | Silk Road Adventures | TravelBliss';
        $metaDesc = 'Discover ancient Uzbekistan: Samarkand, Bukhara, Khiva tours. Authentic Silk Road experiences from $45. Licensed tour operator since 2020.';
        break;
    case 'it':
        $this->title = 'Tour in Uzbekistan 2025 | Avventure sulla Via della Seta | TravelBliss';
        $metaDesc = 'Scopri l\'antico Uzbekistan: tour di Samarcanda, Bukhara, Khiva. Esperienze autentiche della Via della Seta da $45. Operatore turistico autorizzato.';
        break;
endswitch;

// Meta Description
$this->registerMetaTag([
    'name' => 'description',
    'content' => $metaDesc
]);

// Open Graph Tags
$this->registerMetaTag(['property' => 'og:title', 'content' => $this->title]);
$this->registerMetaTag(['property' => 'og:description', 'content' => $metaDesc]);
$this->registerMetaTag(['property' => 'og:image', 'content' => Yii::$app->request->hostInfo . '/img/registan.webp']);
$this->registerMetaTag(['property' => 'og:url', 'content' => Yii::$app->request->absoluteUrl]);
$this->registerMetaTag(['property' => 'og:type', 'content' => 'website']);
$this->registerMetaTag(['property' => 'og:site_name', 'content' => 'TravelBliss']);

// Twitter Card
$this->registerMetaTag(['name' => 'twitter:card', 'content' => 'summary_large_image']);
$this->registerMetaTag(['name' => 'twitter:title', 'content' => $this->title]);
$this->registerMetaTag(['name' => 'twitter:description', 'content' => $metaDesc]);
$this->registerMetaTag(['name' => 'twitter:image', 'content' => Yii::$app->request->hostInfo . '/img/registan.webp']);

// Canonical URL
$this->registerLinkTag([
    'rel' => 'canonical',
    'href' => Yii::$app->request->hostInfo . '/' . $lang
]);
?>
<div class="ot-hero-wrapper hero-1">
    <div class="hero-slider ot-carousel" data-fade="true">
        <div class="ot-hero-slide">
            <div class="ot-hero-bg" data-bg-src="/img/registan.webp"></div>
            <div class="container z-index-common">
                <div class="hero-style1">
                    <span class="sub-title hero-subtitle" data-ani="slideinup" data-ani-delay="0.1s">
                        TravelBliss LLC
                        <span class="shape right">
                            <span class="dots"></span>
                        </span>
                    </span>
                    <h1 class="hero-title" data-ani="slideinup" data-ani-delay="0.2s">
                        <?= Yii::$app->params['bannerTitle'][$lang] ?>
                    </h1>
                    <p class="hero-text" data-ani="slideinup" data-ani-delay="0.4s">
                        <?= Yii::$app->params['bannerContent'][$lang] ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<section class="space bg-repeat bg-smoke" id="tour-sec" data-bg-src="/assets/img/bg/bg_map_2.webp">
    <div class="container">
        <div class="title-area text-center">
            <span class="sub-title justify-content-center">
                <span class="shape left">
                    <span class="dots"></span>
                </span>
                <?=Yii::$app->params['ourTours'][$lang]?>
                <span class="shape right">
                    <span class="dots"></span>
                </span>
            </span>
            <h2 class="sec-title">
                <?=Yii::$app->params['popularTours'][$lang]?>
            </h2>
        </div>
        <div class="row gy-30">
            <?php echo \common\widgets\PopularTour::widget([
                'var' => [
                    'class' => 'col-xl-4 col-lg-4 col-md-6',
                    'tour_id' => 'all',
                    'destination_id' => 'all',
                    'limit' => '9'
                ]
            ]); ?>
            <div class="col-md-12 text-center">
                <a href="/tour/all" class="ot-btn">
                    <?=Yii::$app->params['allTour'][$lang]?>
                </a>
            </div>
        </div>
    </div>
</section>
<div class="space overflow-hidden">
    <div class="container">
        <div class="title-area text-center">
            <span class="sub-title justify-content-center">
                <span class="shape left">
                    <span class="dots"></span>
                </span>
                <?=Yii::$app->params['topDestination'][$lang]?>
                <span class="shape right">
                    <span class="dots"></span>
                </span>
            </span>
            <h2 class="sec-title">
                <?=Yii::$app->params['theBestDestination'][$lang]?>
            </h2>
        </div>
        <div class="row align-items-center">
            <div class="col-xl-3 mb-40 mb-xl-0">
                <div class="trip-details-slide ot-carousel" data-fade="true">
                    <?php foreach ($destinationItems as $destinationItem):
                        switch ($lang):
                            case 'ru':
                                $title = $destinationItem->title_ru;
                                $description = $destinationItem->description_ru;
                                break;
                            case 'en':
                                $title = $destinationItem->title_en;
                                $description = $destinationItem->description_en;
                                break;
                            case 'it':
                                $title = $destinationItem->title_esp;
                                $description = $destinationItem->description_esp;
                                break;
                        endswitch;?>
                        <div>
                            <div class="trip-card-details">
                                <h1 class="trip-title" aria-hidden="true">
                                    <a href="/destination/<?=$destinationItem->alias?>">
                                        <?=$title?>
                                    </a>
                                </h1>
                                <p class="trip-text" aria-hidden="true">
                                    <?=$description?>
                                </p>
                            </div>
                            <a href="/destination/<?=$destinationItem->alias?>" class="ot-btn mb-15" aria-hidden="true">
                                <?=Yii::$app->params['exploreAll'][$lang]?>
                            </a>
                        </div>
                    <?php endforeach;?>
                </div>
                <div class="icon-box text-center text-xl-start">
                    <button data-slick-prev=".trip-details-slide" class="slick-arrow default" aria-label="Left slide">
                        <i class="far fa-arrow-left"></i>
                    </button>
                    <button data-slick-next=".trip-details-slide" class="slick-arrow default" aria-label="Next slide">
                        <i class="far fa-arrow-right"></i>
                    </button>
                </div>
            </div>
            <div class="col-xl-9">
                <div class="trip-tab" data-asnavfor=".trip-details-slide">
                    <?php $i = 1;
                    foreach ($destinationItems as $destinationItem):
                        switch ($lang):
                            case 'ru':
                                $title = $destinationItem->title_ru;
                                $description = $destinationItem->description_ru;
                                break;
                            case 'en':
                                $title = $destinationItem->title_en;
                                $description = $destinationItem->description_en;
                                break;
                            case 'it':
                                $title = $destinationItem->title_esp;
                                $description = $destinationItem->description_esp;
                                break;
                        endswitch;?>
                        <div class="trip-card <?php if ($i == 1){?>active<?php }?>">
                            <div class="trip-card__img">
                                <img src="/uploads/destination/<?=$destinationItem->image?>" alt="Trip image">
                            </div>
                            <div class="trip-card__content">
                                <div class="trip-card__location">
                                    <i class="fas fa-location-dot"></i>
                                </div>
                                <h2 class="trip-card__title box-title" aria-hidden="true">
                                    <a href="/destination/<?=$destinationItem->alias?>">
                                        <?=$title?>
                                    </a>
                                </h2>
                                <span class="trip-card__count" aria-hidden="true">
                                    6+ Trips
                                </span>
                            </div>
                        </div>
                    <?php $i++; endforeach;?>
                </div>
            </div>
        </div>
    </div>
    <div class="shape-mockup jump-reverse d-none d-lg-block" data-top="2%" data-left="0%">
        <img src="/assets/img/shape/plane_shape_1.svg" alt="shapes">
    </div>
    <div class="shape-mockup jump d-none d-xl-block" data-bottom="2%" data-right="0%">
        <img src="/assets/img/shape/plane_shape_2.svg" alt="shapes">
    </div>
</div>
<?php if ($reviewCount > 0):?>
<section class="space-bottom">
    <div class="testi-sec space" data-bg-src="/assets/img/bg/bg_map_2.png">
        <div class="container">
            <div class="title-area text-center">
                <span class="sub-title justify-content-center">
                    <span class="shape left">
                        <span class="dots"></span>
                    </span>
                    <?=Yii::$app->params['reviewTitle'][$lang]?>
                    <span class="shape right">
                        <span class="dots"></span>
                    </span>
                </span>
                <h2 class="sec-title">
                    <?=Yii::$app->params['ourClientReview'][$lang]?>
                </h2>
            </div>
            <div class="row slider-shadow ot-carousel" id="testiSlide1" data-slide-show="3" data-lg-slide-show="2" data-md-slide-show="2" data-sm-slide-show="1">
                <?php foreach ($reviewItems as $reviewItem):?>
                    <div class="col-lg-6">
                        <div class="testi-card">
                            <div class="testi-card__rating">
                                <?php for ($i = 1; $i <= $reviewItem->star; $i++):?>
                                    <i class="fa-solid fa-star-sharp"></i>
                                <?php endfor;?>
                            </div>
                            <p class="testi-card__text">
                                <?=$reviewItem->content?>
                            </p>
                            <div class="testi-card__profile">
                                <div class="media-body">
                                    <h3 class="testi-card__name">
                                        <?=$reviewItem->full_name?>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach;?>
            </div>
        </div>
    </div>
</section>
<?php endif;?>

<section class="space-bottom" style="padding-bottom: 0">
    <div class="testi-sec background-image" style="background-image: url('/assets/img/bg/bg_map_2.webp'); padding: 30px 0 0;">
        <div class="container">
            <iframe src='https://6029eb79588b42caad936c181be637ba.elf.site' title="tripadvisor" width='100%' height='600' frameborder='0'></iframe>
        </div>
    </div>
</section>
