<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use frontend\assets\AppAsset;
use cinghie\multilanguage\widgets\MultiLanguageWidget;
use common\widgets\SocialNetworks;
use common\models\Destination;
use common\models\Seo;
use common\models\Meta;

$lang = Yii::$app->language;
$menuItems = \common\models\Menu::find()->where(['type' => 0])->orderBy(['position' => SORT_ASC])->all();
AppAsset::register($this);

if (strlen(substr(Yii::$app->request->url, 3)) > 0) {
    $seo = Seo::find()->where(['url' => substr(Yii::$app->request->url, 3)])->andWhere(['status' => 1])->one();
} else {
    $seo = Seo::find()->where(['url' => '/'])->andWhere(['status' => 1])->one();
}

if (!empty($seo)) {
    switch ($lang):
        case 'ru':
            $seoTitle = $seo->title_ru;
            break;
        case 'en':
            $seoTitle = $seo->title_en;
            break;
        case 'it':
            $seoTitle = $seo->title_esp;
            break;
    endswitch;
}
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title>
        <?php if (!empty($seo)) {?>
            <?=$seoTitle?>
        <?php } else {?>
            Travel Bliss LLC offers you the hiking, culture, history, architecture and adventure tours in Uzbekistan, Uzbekistan Tours 2025/2026 - Tour Packages to Uzbekistan
        <?php }?>
    </title>
    <?php if (!empty($seo)) {
        $metaItems = Meta::find()->where(['seo_id' => $seo->id])->all();
        if (!empty($metaItems)) {
           foreach ($metaItems as $metaItem){
               switch ($lang):
                   case 'ru':
                       $metaContent = $metaItem->content_ru;
                       break;
                   case 'en':
                       $metaContent = $metaItem->content_en;
                       break;
                   case 'it':
                       $metaContent = $metaItem->content_esp;
                       break;
               endswitch;
               if ($metaItem->type == 0){?>
                   <meta name="<?=$metaItem->name?>" content="<?=$metaContent?>">
               <?php } else {?>
                   <meta property="<?=$metaItem->name?>" content="<?=$metaContent?>">
        <?php } } } else {?>
            <meta name="description" content="Discover ancient Silk Road destinations with private custom-made tours by local tour operators. Explore the ancient cities of the Central Asia and South Caucasus that connected East and West with caravan routes.Uzbekistan Tours 2024/2025. Private and Group Tours to Uzbekistan. Cultural Tours. VIP Tours. Uzbekistan Tour Operator. Best price!">
            <meta name="keywords" content="hotels, tours, travel, agency, agent, tourism, information, vacation, transportation, holiday Uzbekistan, Tours, 2024, 2025, tour packages, Uzbekistan tour, tours">
            <meta property="og:title" content="Travel Bliss LLC offers you the hiking, culture, history, architecture and adventure tours in Uzbekistan, Uzbekistan Tours 2025/2026 - Tour Packages to Uzbekistan">
            <meta property="og:description" content="Discover ancient Silk Road destinations with private custom-made tours by local tour operators. Explore the ancient cities of the Central Asia and South Caucasus that connected East and West with caravan routes.Uzbekistan Tours 2024/2025. Private and Group Tours to Uzbekistan. Cultural Tours. VIP Tours. Uzbekistan Tour Operator. Best price!">
        <?php } } else {?>
        <meta name="description" content="Discover ancient Silk Road destinations with private custom-made tours by local tour operators. Explore the ancient cities of the Central Asia and South Caucasus that connected East and West with caravan routes.Uzbekistan Tours 2024/2025. Private and Group Tours to Uzbekistan. Cultural Tours. VIP Tours. Uzbekistan Tour Operator. Best price!">
        <meta name="keywords" content="hotels, tours, travel, agency, agent, tourism, information, vacation, transportation, holiday Uzbekistan, Tours, 2024, 2025, tour packages, Uzbekistan tour, tours">
        <meta property="og:title" content="Travel Bliss LLC offers you the hiking, culture, history, architecture and adventure tours in Uzbekistan, Uzbekistan Tours 2025/2026 - Tour Packages to Uzbekistan">
        <meta property="og:description" content="Discover ancient Silk Road destinations with private custom-made tours by local tour operators. Explore the ancient cities of the Central Asia and South Caucasus that connected East and West with caravan routes.Uzbekistan Tours 2024/2025. Private and Group Tours to Uzbekistan. Cultural Tours. VIP Tours. Uzbekistan Tour Operator. Best price!">
    <?php }?>
    <meta name="telegram:channel" content="@travelbliss_llc">
    <meta name="author" content="TravelBliss LLC">
    <meta property="og:url" content="<?=Yii::$app->request->hostInfo?><?=Yii::$app->request->url?>">
    <meta property="og:image" content="https://www.travel-bliss.uz/img/registan.jpg">
    <link rel="icon" type="image/png" href="/img/favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/img/favicon/favicon.svg" />
    <link rel="shortcut icon" href="/img/favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="/img/favicon/apple-touch-icon.png" />
    <link rel="manifest" href="/img/favicon/site.webmanifest" />
    <script src="https://www.google.com/recaptcha/api.js?render=6LcnhNkqAAAAAJCkSdmHlIFi94no8MXhP10VUBpW"></script>
    <!-- Yandex.Metrika counter -->
    <script type="text/javascript" >
        (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
        (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

        ym(99968455, "init", {
            clickmap:true,
            trackLinks:true,
            accurateTrackBounce:true,
            webvisor:true
        });
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/99968455" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->
    <?php $this->head() ?>

    <!-- Hreflang Tags for Multi-language SEO -->
    <?php
    $currentUrl = Yii::$app->request->url;
    $urlPath = substr($currentUrl, 3);
    if (strlen($urlPath) == 0 || $urlPath == '/') {
        $urlPath = '';
    }
    $baseUrl = Yii::$app->request->hostInfo;
    $languages = ['ru', 'en', 'it'];
    foreach ($languages as $hreflangLang) {
        $hreflangUrl = $baseUrl . '/' . $hreflangLang . $urlPath;
        echo '<link rel="alternate" hreflang="' . $hreflangLang . '" href="' . $hreflangUrl . '" />' . "\n    ";
    }
    $defaultUrl = $baseUrl . '/en' . $urlPath;
    echo '<link rel="alternate" hreflang="x-default" href="' . $defaultUrl . '" />' . "\n    ";
    ?>

    <style>
        .page-link {
            padding: 0;
        }
    </style>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-G22KKZSHNG"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-G22KKZSHNG');
    </script>

    <!-- Schema.org Structured Data - Organization & LocalBusiness -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": ["TravelAgency", "LocalBusiness", "Organization"],
        "name": "TravelBliss LLC",
        "alternateName": "Travel Bliss",
        "description": "TravelBliss LLC has been in the travel industry since 2016, providing excursions and tours throughout Uzbekistan and Central Asia",
        "url": "https://travel-bliss.uz",
        "logo": "https://travel-bliss.uz/img/logo-header.png",
        "image": "https://travel-bliss.uz/img/registan.webp",
        "telephone": "+998932244333",
        "email": "travelblissoffice@gmail.com",
        "foundingDate": "2016",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Rudaki street 172A",
            "addressLocality": "Samarkand",
            "addressCountry": "UZ",
            "postalCode": "140100"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": "39.6542",
            "longitude": "66.9597"
        },
        "areaServed": [
            {
                "@type": "Country",
                "name": "Uzbekistan"
            },
            {
                "@type": "Place",
                "name": "Central Asia"
            }
        ],
        "priceRange": "$30 - $350",
        "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": [
                "Monday",
                "Tuesday",
                "Wednesday",
                "Thursday",
                "Friday",
                "Saturday",
                "Sunday"
            ],
            "opens": "09:00",
            "closes": "18:00"
        },
        "sameAs": [
            "https://www.facebook.com/travelbliss.llc",
            "https://www.instagram.com/travelbliss_llc/",
            "https://t.me/travelbliss_llc",
            "https://www.youtube.com/@TravelBlissLLC",
            "https://www.tripadvisor.com/Attraction_Review-g298068-d26852419-Reviews-Travel_Bliss-Samarkand_Samarqand_Province.html"
        ],
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+998932244333",
            "contactType": "customer service",
            "email": "travelblissoffice@gmail.com",
            "availableLanguage": ["Russian", "English", "Italian", "Uzbek"]
        },
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": "4.8",
            "reviewCount": "15",
            "bestRating": "5",
            "worstRating": "1"
        }
    }
    </script>
</head>
<body>
<?php $this->beginBody() ?>
<div class="sidemenu-wrapper d-none d-lg-block">
    <div class="sidemenu-content">
        <button class="closeButton sideMenuCls">
            <i class="far fa-times"></i>
        </button>
        <div class="widget footer-widget">
            <div class="ot-widget-about">
                <div class="about-logo">
                    <a href="/">
                        <img src="/img/logo-header.png" alt="Travel Bliss">
                    </a>
                </div>
                <p class="about-text">
                    <?=Yii::$app->params['aboutUs'][$lang]?>
                </p>
                <div class="ot-social">
                    <?= SocialNetworks::widget() ?>
                </div>
            </div>
        </div>
        <div class="widget footer-widget">
            <h3 class="widget_title">
                <?=Yii::$app->params['contactUs'][$lang]?>
            </h3>
            <div class="ot-widget-contact">
                <div class="info-box">
                    <div class="info-box_icon">
                        <i class="fas fa-location-dot"></i>
                    </div>
                    <p class="info-box_text">
                        <?=Yii::$app->params['addressTitle'][$lang]?>
                    </p>
                </div>
                <div class="info-box">
                    <div class="info-box_icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <p class="info-box_text">
                        <a href="tel:+998932244333" class="info-box_link">+998 93 224 4333</a>
                    </p>
                </div>
                <div class="info-box">
                    <div class="info-box_icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <p class="info-box_text">
                        <a href="mailto:travelblissoffice@gmail.com" class="info-box_link">travelblissoffice@gmail.com</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ot-menu-wrapper">
    <div class="ot-menu-area text-center">
        <button class="ot-menu-toggle">
            <i class="fal fa-times"></i>
        </button>
        <div class="mobile-logo">
            <a href="/">
                <img src="/img/logo-header.png" alt="TravelBliss">
            </a>
        </div>
        <div class="ot-mobile-menu">
            <ul>
                <?php foreach ($menuItems as $menuItem):
                    $subMenuItems = \common\models\Menu::find()->where(['type' => 1])->andWhere(['menu_id' => $menuItem->id])->all();
                    $subMenuItemsCount = \common\models\Menu::find()->where(['type' => 1])->andWhere(['menu_id' => $menuItem->id])->count();
                    switch ($lang):
                        case 'ru':
                            $name = $menuItem->name_ru;
                            break;
                        case 'en':
                            $name = $menuItem->name_en;
                            break;
                        case 'it':
                            $name = $menuItem->name_uz;
                            break;
                    endswitch;
                ?>
                    <li <?php if ($subMenuItemsCount > 0){?>class="menu-item-has-children"<?php }?>>
                        <a href="<?=$menuItem->alias?>">
                            <?=$name?>
                        </a>
                        <?php if ($subMenuItemsCount > 0){?>
                            <ul class="sub-menu">
                                <?php foreach ($subMenuItems as $subMenuItem):
                                    switch ($lang):
                                        case 'ru':
                                            $subName = $subMenuItem->name_ru;
                                            break;
                                        case 'en':
                                            $subName = $subMenuItem->name_en;
                                            break;
                                        case 'it':
                                            $subName = $subMenuItem->name_uz;
                                            break;
                                    endswitch;?>
                                    <li>
                                        <a href="<?=$subMenuItem->alias?>">
                                            <?=$subName?>
                                        </a>
                                    </li>
                                <?php endforeach;?>
                            </ul>
                        <?php }?>
                    </li>
                <?php endforeach;?>
                <?= MultiLanguageWidget::widget([
                    'addCurrentLang' => false, // add current lang
                    'calling_controller' => $this->context,
                    'image_type'  => 'classic', // classic or rounded
                    'link_home'   => false, // true or false
                    'widget_type' => 'selector', // classic or selector
                    'width'       => '24'
                ]); ?>
            </ul>
        </div>
    </div>
</div>
<header class="ot-header header-layout1">
    <div class="header-top">
        <div class="container">
            <div class="row justify-content-center justify-content-lg-between align-items-center">
                <div class="col-auto d-none d-lg-block">
                    <div class="header-links">
                        <ul>
                            <li>
                                <i class="fal fa-phone"></i>
                                <a href="tel:+998932244333">
                                    +998 93 224 4333
                                </a>
                            </li>
                            <li class="d-none d-xl-inline-block">
                                <i class="fal fa-envelope"></i>
                                <a href="mailtotravelblissoffice@gmail.com">
                                    travelblissoffice@gmail.com
                                </a>
                            </li>
                            <li>
                                <i class="fal fa-location-dot"></i>
                                <?=Yii::$app->params['addressTitle'][$lang]?>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="header-links">
                        <ul>
                            <li>
                                <div class="header-social">
                                    <span class="social-title"><?=Yii::$app->params['socialTitle'][Yii::$app->language]?></span>
                                    <?= SocialNetworks::widget()?>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="sticky-wrapper">
        <div class="menu-area">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto">
                        <div class="header-logo">
                            <a href="/" aria-label="Go to home page">
                                <img src="/img/logo-header.png" alt="TravelBliss" width="200px">
                            </a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <nav class="main-menu d-none d-lg-inline-block">
                            <ul>
                                <?php foreach ($menuItems as $menuItem):
                                    $subMenuItems = \common\models\Menu::find()->where(['type' => 1])->andWhere(['menu_id' => $menuItem->id])->all();
                                    $subMenuItemsCount = \common\models\Menu::find()->where(['type' => 1])->andWhere(['menu_id' => $menuItem->id])->count();
                                    switch ($lang):
                                        case 'ru':
                                            $name = $menuItem->name_ru;
                                            break;
                                        case 'en':
                                            $name = $menuItem->name_en;
                                            break;
                                        case 'it':
                                            $name = $menuItem->name_uz;
                                            break;
                                    endswitch;
                                    ?>
                                    <li <?php if ($subMenuItemsCount > 0){?>class="menu-item-has-children"<?php }?>>
                                        <a href="<?=$menuItem->alias?>">
                                            <?=$name?>
                                        </a>
                                        <?php if ($subMenuItemsCount > 0){?>
                                            <ul class="sub-menu">
                                                <?php foreach ($subMenuItems as $subMenuItem):
                                                    switch ($lang):
                                                        case 'ru':
                                                            $subName = $subMenuItem->name_ru;
                                                            break;
                                                        case 'en':
                                                            $subName = $subMenuItem->name_en;
                                                            break;
                                                        case 'it':
                                                            $subName = $subMenuItem->name_uz;
                                                            break;
                                                    endswitch;?>
                                                    <li>
                                                        <a href="<?=$subMenuItem->alias?>">
                                                            <?=$subName?>
                                                        </a>
                                                    </li>
                                                <?php endforeach;?>
                                            </ul>
                                        <?php }?>
                                    </li>
                                <?php endforeach;?>
                                <?= MultiLanguageWidget::widget([
                                    'addCurrentLang' => false, // add current lang
                                    'calling_controller' => $this->context,
                                    'image_type'  => 'classic', // classic or rounded
                                    'link_home'   => false, // true or false
                                    'widget_type' => 'selector', // classic or selector
                                    'width'       => '24'
                                ]); ?>
                            </ul>
                        </nav>
                        <button type="button" class="ot-menu-toggle d-inline-block d-lg-none" aria-label="Open mobile menu">
                            <i class="far fa-bars"></i>
                        </button>
                    </div>
                    <div class="col-auto d-none d-xl-block">
                        <div class="header-button">
                            <a href="#" class="icon-btn sideMenuToggler" aria-label="Open mobile menu">
                                <i class="fa-regular fa-bars"></i>
                            </a>
                            <a href="/tour/all" class="ot-btn ml-25">
                                <span><?=Yii::$app->params['bookingButton'][$lang]?></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="logo-bg"></div>
        </div>
    </div>
</header>
    <?= $content ?>
<footer class="footer-wrapper footer-layout1">
    <div class="widget-area">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-md-6 col-xl-3">
                    <div class="widget footer-widget">
                        <div class="ot-widget-about">
                            <div class="about-logo">
                                <a href="/">
                                    <img src="/img/logo-footer.png" width="75%" alt="Buen travel">
                                </a>
                            </div>
                            <p class="about-text">
                                <?=Yii::$app->params['aboutUs'][$lang]?>
                            </p>
                            <div class="ot-social">
                                <?= SocialNetworks::widget()?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="widget widget_nav_menu footer-widget">
                        <h1 class="widget_title">
                            <?=Yii::$app->params['footerMenuTitle'][$lang]?>
                        </h1>
                        <div class="menu-all-pages-container">
                            <ul class="menu">
                                <?php foreach ($menuItems as $menuItem):
                                    switch ($lang):
                                        case 'ru':
                                            $name = $menuItem->name_ru;
                                            break;
                                        case 'en':
                                            $name = $menuItem->name_en;
                                            break;
                                        case 'it':
                                            $name = $menuItem->name_uz;
                                            break;
                                    endswitch;
                                    ?>
                                    <li>
                                        <a href="<?=$menuItem->alias?>">
                                            <?=$name?>
                                        </a>
                                    </li>
                                <?php endforeach;?>
                                <li>
                                    <a href="/page/public-offer-agreement">
                                        <?=Yii::$app->params['publicOffer'][$lang]?>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="widget widget_nav_menu footer-widget">
                        <h1 class="widget_title">
                            <?=Yii::$app->params['destination'][$lang]?>
                        </h1>
                        <div class="menu-all-pages-container">
                            <ul class="menu">
                                <?php $destinationItems = Destination::find()->all();
                                foreach ($destinationItems as $destinationItem):
                                    switch ($lang):
                                        case 'ru':
                                            $name = $destinationItem->title_ru;
                                            break;
                                        case 'en':
                                            $name = $destinationItem->title_en;
                                            break;
                                        case 'it':
                                            $name = $destinationItem->title_esp;
                                            break;
                                    endswitch;
                                    ?>
                                    <li>
                                        <a href="/destination/<?=$destinationItem->alias?>" title="<?=$name?>">
                                            <?=$name?>
                                        </a>
                                    </li>
                                <?php endforeach;?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-xl-3">
                    <div class="widget footer-widget">
                        <h1 class="widget_title">
                            <?=Yii::$app->params['contactUs'][$lang]?>
                        </h1>
                        <div class="ot-widget-contact">
                            <div class="info-box">
                                <div class="info-box_icon">
                                    <i class="fas fa-location-dot"></i>
                                </div>
                                <p class="info-box_text">
                                    <?=Yii::$app->params['addressTitle'][$lang]?>
                                </p>
                            </div>
                            <div class="info-box">
                                <div class="info-box_icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <p class="info-box_text">
                                    <a href="tel:+998932244333" class="info-box_link">
                                        +998 93 224 4333
                                    </a>
                                </p>
                            </div>
                            <div class="info-box">
                                <div class="info-box_icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <p class="info-box_text">
                                    <a href="mailto:travelblissoffice@gmail.com" class="info-box_link">
                                        travelblissoffice@gmail.com
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="widget footer-widget">
                        <h1 class="widget_title">
                            <?=Yii::$app->params['payment'][$lang]?>
                        </h1>
                        <div class="ot-widget-contact" style="display: flex;justify-content: space-between;">
                            <a style="box-shadow: 0 0 10px rgba(0,0,0,0.1);padding: 10px;border-radius: 5px; background-color: #fff;">
                                <img src="/img/visa.svg" alt="visa" style="width: 60px;height: 30px;">
                            </a>
                            <a style="box-shadow: 0 0 10px rgba(0,0,0,0.1);padding: 10px;border-radius: 5px; background-color: #fff;">
                                <img src="/img/mastercard.svg" alt="mastercard" style="width: 60px;height: 30px;">
                            </a>
                            <a style="box-shadow: 0 0 10px rgba(0,0,0,0.1);padding: 10px;border-radius: 5px; background-color: #fff; color: #198754; font-size: 24px; font-weight: bold">
                                CASH
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright-wrap">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-6">
                    <div class="footer-links">
                        <p>
                            Copyright <i class="fal fa-copyright"></i> 2016 - <?=date('Y')?>
                            <a href="/">Travel Bliss LLC</a>.
                            All Rights Reserved.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6 text-end d-none d-lg-block">
                    <div class="footer-links">
                        <p>
                            Powered by
                            <a href="https://www.zealsoft.uz/" target="_blank">
                                <b>
                                    ZealSoft
                                </b>
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<div class="scroll-top">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;"></path>
    </svg>
</div>

<!-- Modal -->
<div class="modal fade" id="message-alert" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="alertMessageLabel">
                    Modal title
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="alertMessageContent">
                ...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <?=Yii::$app->params['closeButton'][$lang]?>
                </button>
            </div>
        </div>
    </div>
</div>
<input type="hidden" id="lang" value="<?=$lang?>">

<div class="home-scoail-right">
    <div class="home-social">
        <ul>
            <li>
                <a href="https://wa.me/message/UIES4O5GKT5XM1" target="_blank">
                    <img src="/img/whatsapp.svg" alt="social">
                </a>
            </li>
        </ul>
    </div>
</div>

<?php $this->endBody() ?>
<script>
    $('#amount').val($('#amount_val').val() * 100);
    $('#amount_val').keyup(function () {
        $('#amount').val($(this).val() * 100);
    });
</script>
<script>
    function onClick(e) {
        e.preventDefault();
        grecaptcha.ready(function() {
            grecaptcha.execute('6LcnhNkqAAAAAEEiYKqagXFr3XjomNxDG-6KlZY3', {action: 'submit'}).then(function(token) {
                // Add your logic to submit to your backend server here.
            });
        });
    }
</script>
<script src="https://static.elfsight.com/platform/platform.js" data-use-service-core defer></script>
<script async src="https://www.jscache.com/wejs?wtype=cdswritereviewlgvi&amp;uniq=807&amp;locationId=26852419&amp;lang=en_US&amp;lang=en_US&amp;display_version=2" data-loadtrk onload="this.loadtrk=true"></script>
</body>
</html>
<?php $this->endPage() ?>
