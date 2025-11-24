<?php

use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model common\models\Tour */

$lang = Yii::$app->language;
switch ($lang):
    case 'ru':
        $title = $model->title_ru;
        $desc = $model->description_ru;
        $duration = $model->duration_ru;
        $best_time = $model->best_time_ru;
        $destination = $model->destination->title_ru;
        $content = $model->content_ru;
        break;
    case 'en':
        $title = $model->title_en;
        $desc = $model->description_en;
        $duration = $model->duration_en;
        $best_time = $model->best_time_en;
        $destination = $model->destination->title_en;
        $content = $model->content_en;
        break;
    case 'it':
        $title = $model->title_esp;
        $desc = $model->description_esp;
        $duration = $model->duration_esp;
        $best_time = $model->best_time_esp;
        $destination = $model->destination->title_esp;
        $content = $model->content_esp;
        break;
endswitch;

// Optimized Title with suffix
$titleSuffix = ' | TravelBliss - Uzbekistan Tours';
$this->title = $title . ': ' . $duration . $titleSuffix;

// SEO Meta Description
$metaDescription = $desc
    ? mb_substr(strip_tags($desc), 0, 155) . '...'
    : $title . ' - ' . $duration . '. ' . Yii::$app->params['from'][$lang] . ' $' . $model->price . '. ' . Yii::$app->params['bookTour'][$lang];

$this->registerMetaTag([
    'name' => 'description',
    'content' => $metaDescription
]);

// Open Graph Tags for Social Media
$this->registerMetaTag(['property' => 'og:title', 'content' => $title . $titleSuffix]);
$this->registerMetaTag(['property' => 'og:description', 'content' => $metaDescription]);
$this->registerMetaTag(['property' => 'og:image', 'content' => Yii::$app->request->hostInfo . '/uploads/tour/' . $model->image]);
$this->registerMetaTag(['property' => 'og:url', 'content' => Yii::$app->request->absoluteUrl]);
$this->registerMetaTag(['property' => 'og:type', 'content' => 'website']);
$this->registerMetaTag(['property' => 'og:site_name', 'content' => 'TravelBliss']);

// Twitter Card
$this->registerMetaTag(['name' => 'twitter:card', 'content' => 'summary_large_image']);
$this->registerMetaTag(['name' => 'twitter:title', 'content' => $title . $titleSuffix]);
$this->registerMetaTag(['name' => 'twitter:description', 'content' => $metaDescription]);
$this->registerMetaTag(['name' => 'twitter:image', 'content' => Yii::$app->request->hostInfo . '/uploads/tour/' . $model->image]);

// Canonical URL
$this->registerLinkTag([
    'rel' => 'canonical',
    'href' => Yii::$app->request->absoluteUrl
]);

// Register TourSchema widget for SEO
$reviewItems = \common\models\Review::find()->where(['tour_id' => $model->id, 'status' => 1])->all();
echo \common\widgets\TourSchema::widget([
    'tour' => $model,
    'tourPlanItems' => $tourPlanItems,
    'reviews' => $reviewItems
]);

// Register BreadcrumbSchema for SEO
echo \common\widgets\BreadcrumbSchema::widget([
    'items' => [
        [
            'name' => Yii::$app->params['homePage'][$lang],
            'url' => Yii::$app->request->hostInfo . '/' . $lang
        ],
        [
            'name' => Yii::$app->params['ourTours'][$lang],
            'url' => Yii::$app->request->hostInfo . '/' . $lang . '/tour/all'
        ],
        [
            'name' => $title
        ]
    ]
]);
?>

<div class="breadcumb-wrapper" data-bg-src="/assets/img/bg/breadcumb-bg.webp">
    <div class="container">
        <div class="breadcumb-content">
            <h1 class="breadcumb-title">
                <?= $title ?>
            </h1>
            <ul class="breadcumb-menu">
                <li>
                    <a href="/">
                        <?= Yii::$app->params['homePage'][$lang] ?>
                    </a>
                </li>
                <li>
                    <a href="/tour/all">
                        <?= Yii::$app->params['ourTours'][$lang] ?>
                    </a>
                </li>
                <li>
                    <?= $title ?>
                </li>
            </ul>
        </div>
    </div>
</div>
<section class="ot-tour-wrapper space-top space-extra-bottom">
    <div class="container">
        <div class="row">
            <div class="col-xxl-8 col-lg-7">
                <div class="tour-details">
                    <div class="tour-header">
                        <h1 class="tour-title">
                            <?= $title ?>
                        </h1>
                        <div class="meta-box-wrap">
                            <div class="meta-box">
                                <div class="meta-box_icon">
                                    <i class="fal fa-circle-dollar"></i>
                                </div>
                                <div class="media-body">
                                    <h6 class="meta-box_title">
                                        <?= Yii::$app->params['from'][$lang] ?>
                                    </h6>
                                    <p class="meta-box_text">
                                        $<?= $model->price ?>
                                    </p>
                                </div>
                            </div>
                            <div class="meta-box">
                                <div class="meta-box_icon">
                                    <i class="fal fa-clock"></i>
                                </div>
                                <div class="media-body">
                                    <h6 class="meta-box_title">
                                        <?= Yii::$app->params['duration'][$lang] ?>
                                    </h6>
                                    <p class="meta-box_text">
                                        <?= $duration ?>
                                    </p>
                                </div>
                            </div>
                            <div class="meta-box">
                                <div class="meta-box_icon">
                                    <i class="fal fa-location-dot"></i>
                                </div>
                                <div class="media-body">
                                    <h6 class="meta-box_title">
                                        <?= Yii::$app->params['destinationTitle'][$lang] ?>
                                    </h6>
                                    <p class="meta-box_text">
                                        <?= $destination ?>
                                    </p>
                                </div>
                            </div>
                            <?php if ($model->file != null){?>
                                <div class="meta-box">
                                    <div class="meta-box_icon">
                                        <i class="fal fa-file-pdf"></i>
                                    </div>
                                    <div class="media-body">
                                        <h6 class="meta-box_title">
                                            <?= Yii::$app->params['filePdf'][$lang] ?>
                                        </h6>
                                        <p class="meta-box_text">
                                            <a href="<?=Yii::$app->request->hostInfo?><?= $model->file ?>" target="_blank">
                                                <?= Yii::$app->params['downloadFile'][$lang] ?>
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            <?php }?>
                            <div class="meta-box">
                                <div class="meta-box_icon">
                                    <i class="fal fa-route"></i>
                                </div>
                                <div class="media-body">
                                    <h5 class="meta-box_title">
                                        <?= Yii::$app->params['routes'][$lang] ?>
                                    </h5>
                                    <p class="meta-box_text">
                                        <?= $best_time ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tour-img">
                        <img src="/uploads/tour/<?=$model->image?>" alt="<?=$title?>">
                    </div>
                    <ul class="nav tour-tab" id="tourTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link ot-btn active" id="description-tab" data-bs-toggle="tab" href="#tourDescription" role="tab" aria-controls="tourDescription" aria-selected="true">
                                <?= Yii::$app->params['tourInformation'][$lang] ?>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link ot-btn" id="plan-tab" data-bs-toggle="tab" href="#plan" role="tab" aria-controls="plan" aria-selected="false">
                                <?= Yii::$app->params['tourPlan'][$lang] ?>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link ot-btn" id="photos-tab" data-bs-toggle="tab" href="#photos" role="tab" aria-controls="photos" aria-selected="false">
                                <?= Yii::$app->params['tourPhoto'][$lang] ?>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link ot-btn" id="location-tab" data-bs-toggle="tab" href="#location" role="tab" aria-controls="location" aria-selected="false">
                                <?= Yii::$app->params['tourRoute'][$lang] ?>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content" id="productTabContent">
                        <div class="tab-pane fade show active" id="tourDescription" role="tabpanel"
                             aria-labelledby="description-tab">
                            <div class="tour-description">
                                <h3 class="inner-title">
                                    <?= Yii::$app->params['description'][$lang] ?>
                                </h3>
                                <div class="tour-text">
                                    <?= $content ?>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="plan" role="tabpanel" aria-labelledby="plan-tab">
                            <div class="tour-plan">
                                <h3 class="inner-title">
                                    <?= Yii::$app->params['ourCreativePlan'][$lang] ?>
                                </h3>
                                <div class="accordion" id="planAccordion">
                                    <?php foreach ($tourPlanItems as $tourPlanItem):
                                    switch ($lang):
                                        case 'ru':
                                            $title = $tourPlanItem->title_ru;
                                            $content = $tourPlanItem->content_ru;
                                            break;
                                        case 'en':
                                            $title = $tourPlanItem->title_en;
                                            $content = $tourPlanItem->content_en;
                                            break;
                                        case 'it':
                                            $title = $tourPlanItem->title_esp;
                                            $content = $tourPlanItem->content_esp;
                                            break;
                                    endswitch; ?>
                                        <div class="accordion-header" id="collapse-item-<?=$tourPlanItem->id?>">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?=$tourPlanItem->id?>" aria-expanded="false" aria-controls="collapse-1">

                                                <?= $title ?>
                                            </button>
                                        </div>
                                        <div id="collapse-<?=$tourPlanItem->id?>" class="accordion-collapse collapse" aria-labelledby="collapse-item-<?=$tourPlanItem->id?>" data-bs-parent="#planAccordion">
                                            <div class="accordion-body">
                                                <p class="faq-text">
                                                    <?= $content ?>
                                                </p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="photos" role="tabpanel" aria-labelledby="photos-tab">
                            <div class="tour-photos">
                                <div class="row g-4 masonary-active">
                                    <?php foreach ($photoItems as $photoItem):?>
                                    <div class="col-md-4 filter-item">
                                        <div class="tour-photo">
                                            <a href="/uploads/tour/<?=$photoItem->image?>" class="gallery-btn popup-image">
                                                <img src="/uploads/tour/<?=$photoItem->image?>" alt="gallery image" style="width: 100%; height: auto; background-size: cover">
                                            </a>
                                        </div>
                                    </div>
                                    <?php endforeach;?>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="location" role="tabpanel" aria-labelledby="location-tab">
                            <div class="tour-location">
                                <img src="/uploads/tour/<?=$model->map_image?>" class="img-fluid img-thumbnail" style="width: 100%; height: auto; background-size: cover">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-4 col-lg-5">
                <aside class="sidebar-area">
                    <div class="widget widget_book">
                        <div class="widget-tour-book">
                            <div class="top">
                                <h4 class="title">
                                    <?=Yii::$app->params['bookTour'][$lang]?>:
                                </h4>
                                <p class="price">
                                    $<?= $model->price ?> <?=Yii::$app->params['perPerson'][$lang]?>
                                </p>
                            </div>
                            <form id="bookingForm" action="<?=Url::toRoute('api/booking')?>" method="POST" class="widget-form">
                                <input type="hidden" name="<?= Yii::$app->request->csrfParam; ?>" value="<?= Yii::$app->request->csrfToken; ?>" />
                                <input type="hidden" name="tour_id" value="<?=$model->id?>">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="first_name" id="first_name" placeholder="<?=Yii::$app->params['yourName'][$lang]?>*" required>
                                    <i class="fal fa-user"></i>
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="last_name" id="last_name" placeholder="<?=Yii::$app->params['yourLastName'][$lang]?>">
                                    <i class="fal fa-user"></i>
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control" name="email" id="email" placeholder="<?=Yii::$app->params['email'][$lang]?>*" required>
                                    <i class="fal fa-envelope"></i>
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="hotel_name" id="hotel_name" placeholder="<?=Yii::$app->params['hotel_name'][$lang]?>*" required>
                                    <i class="fal fa-hotel"></i>
                                </div>
                                <div class="row">
                                    <div class="col-6 form-group">
                                        <input type="date" class="form-control" name="date" id="date" placeholder="<?=date('d.m.Y')?>" value="<?=date('d.m.Y')?>" required>
                                        <i class="fal fa-calendar-alt"></i>
                                    </div>
                                    <div class="col-6 form-group">
                                        <input type="time" class="form-control" name="time" id="time" placeholder="12:00 (pm)" value="12:00">
                                        <i class="fal fa-clock"></i>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6 form-group">
                                        <input type="number" class="form-control" name="adult" id="adult" min="1" placeholder="<?=Yii::$app->params['adult'][$lang]?>*" required>
                                        <i class="fal fa-user"></i>
                                    </div>
                                    <div class="col-6 form-group">
                                        <input type="number" class="form-control" name="child" id="phone" min="0" placeholder="<?=Yii::$app->params['phone'][$lang]?>">
                                        <i class="fal fa-phone"></i>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <textarea name="message" id="message" cols="30" rows="3" class="form-control" placeholder="<?=Yii::$app->params['yourMessage'][$lang]?>"></textarea>
                                    <i class="fal fa-pencil"></i>
                                </div>
                                <div class="form-btn">
                                    <button class="ot-btn w-100">
                                        <?=Yii::$app->params['bookNow'][$lang]?>
                                    </button>
                                </div>
                                <p class="form-messages mb-0 mt-3"></p>
                            </form>

                            <h6 class="text-center mt-10">
                                <?=Yii::$app->params['payment'][$lang]?>
                            </h6>
                            <div class="payment-method" style="display: flex;justify-content: space-evenly;align-items: center;flex-direction: row;flex-wrap: wrap;align-content: center; margin-bottom: 20px">
                                <div class="payment-method-item" style="background-color: #fff; color: #000; border: 1px solid #f5f5f5; border-radius: 5px; padding: 10px;">
                                    <img src="/img/visa.svg" alt="Visa" style="width: 100px; height: 50px">
                                </div>
                                <div class="payment-method-item" style="background-color: #fff; color: #000; border: 1px solid #f5f5f5; border-radius: 5px; padding: 10px;">
                                    <img src="/img/mastercard.svg" alt="Mastercard" style="width: 100px; height: 50px">
                                </div>
                                <div class="payment-method-item" style="background-color: #fff; color: #198754; border: 1px solid #f5f5f5; border-radius: 5px; padding: 20px 10px;">
                                    <b style="font-size: 28px">
                                        CASH
                                    </b>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>

                <aside class="sidebar-area">
                    <div class="widget widget_book">
                        <div class="widget-tour-book">
                            <div class="top">
                                <h4 class="title">
                                    <?=Yii::$app->params['yourFeedback'][$lang]?>
                                </h4>
                                <p class="price">
                                    <?=Yii::$app->params['yourFeedbackContent'][$lang]?>
                                </p>
                            </div>
                            <div id="TA_cdswritereviewlgvi807" class="TA_cdswritereviewlgvi">
                                <ul id="bFpFVzkWNK8Y" class="TA_links ylj0Zxs8FJ">
                                    <li id="fzB7zTd" class="ycGOtvdZ81ys">
                                        <a target="_blank" href="https://www.tripadvisor.com/"><img src="https://static.tacdn.com/img2/brand_refresh/Tripadvisor_lockup_horizontal_secondary_registered.svg" alt="TripAdvisor"/></a>
                                    </li>
                                </ul>
                            </div>
                            <style>
                                #CDSWIDWRL {
                                    width: 100% !important;
                                    max-width: 500px;
                                }
                            </style>

                        </div>
                    </div>
                </aside>

            </div>
        </div>
        <div class="row">
            <h3 class="h4 mb-20">
                <?=Yii::$app->params['ourTours'][$lang]?>
            </h3>
            <div class="row mb-30" data-slide-show="3" data-md-slide-show="2" data-sm-slide-show="1">
                <?php echo \common\widgets\PopularTour::widget([
                    'var' => [
                        'class' => 'col-lg-4 col-md-6',
                        'tour_id' => 'all',
                        'destination_id' => $model->destination->id,
                        'limit' => 'all'
                    ]
                ]); ?>
            </div>
        </div>
    </div>
</section>
<input type="hidden" id="booking-page-status" value="active">