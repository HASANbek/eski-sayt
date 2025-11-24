<?php
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \frontend\models\ContactForm */

$lang = Yii::$app->language;

$this->title = Yii::$app->params['contact'][$lang];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="breadcumb-wrapper" data-bg-src="/assets/img/bg/breadcumb-bg.webp">
    <div class="container">
        <div class="breadcumb-content">
            <h1 class="breadcumb-title">
                <?=Yii::$app->params['contact'][$lang]?>
            </h1>
            <ul class="breadcumb-menu">
                <li>
                    <a href="/">
                        <?=Yii::$app->params['homePage'][$lang]?>
                    </a>
                </li>
                <li>
                    <?=Yii::$app->params['contact'][$lang]?>
                </li>
            </ul>
        </div>
    </div>
</div>
<div class="space">
    <div class="container">
        <div class="row gy-40">
            <div class="col-xl-5">
                <div class="contact-info-wrap">
                    <div class="shape-img">
                        <img src="/assets/img/shape/contact_shape.png" alt="shape">
                    </div>
                    <h3 class="border-title2">
                        <?=Yii::$app->params['contactInfo'][$lang]?>
                    </h3>
                    <div class="contact-info-box">
                        <div class="contact-info">
                            <div class="contact-info__icon">
                                <i class="fal fa-phone"></i>
                            </div>
                            <div class="media-body">
                                <span class="contact-info__text">
                                    <a href="tel:+998932244333">+998 93 224 4333</a>
                                </span>
                            </div>
                        </div>
                        <div class="contact-info">
                            <div class="contact-info__icon bg-theme">
                                <i class="fal fa-envelope"></i>
                            </div>
                            <div class="media-body">
                                <span class="contact-info__text">
                                    <a href="mailto:travelblissoffice@gmail.com">
                                         travelblissoffice@gmail.com
                                    </a>
                                </span>
                            </div>
                        </div>
                        <div class="contact-info">
                            <div class="contact-info__icon bg-title">
                                <i class="fal fa-location-dot"></i>
                            </div>
                            <div class="media-body">
                                <span class="contact-info__text">
                                    <?=Yii::$app->params['addressTitle'][$lang]?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-7">
                <div class="contact-map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3678.369360219191!2d66.95149436728246!3d39.6750307022711!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMznCsDQwJzMwLjEiTiA2NsKwNTcnMDUuNCJF!5e0!3m2!1sru!2s!4v1682327370901!5m2!1sru!2s" width="100%" height="auto" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="space-bottom" data-bg-src="/assets/img/bg/contact_bg_1.png">
    <div class="container">
        <form id="contactFormAjax" action="<?=Url::toRoute('api/contact')?>" method="POST" class="contact-form">
            <h3 class="form-title">
                <?=Yii::$app->params['contactUs'][$lang]?>
            </h3>
            <div class="row">
                <div class="form-group col-md-6">
                    <input type="text" class="form-control style3" name="name" id="name" placeholder="<?=Yii::$app->params['yourName'][$lang]?>">
                    <i class="fal fa-user"></i>
                </div>
                <div class="form-group col-md-6">
                    <input type="email" class="form-control style3" name="email" id="email" placeholder="<?=Yii::$app->params['email'][$lang]?>">
                    <i class="fal fa-envelope"></i>
                </div>
                <div class="form-group col-md-6">
                    <input type="tel" class="form-control style3" name="number" id="number" placeholder="<?=Yii::$app->params['phone'][$lang]?>">
                    <i class="fal fa-phone"></i>
                </div>
                <div class="form-group col-md-6">
                    <input type="text" class="form-control style3" name="subject" id="subject" placeholder="<?=Yii::$app->params['subject'][$lang]?>">
                    <i class="fal fa-file-invoice"></i>
                </div>
                <div class="form-group col-12">
                    <textarea name="message" id="message" cols="30" rows="3" class="form-control style3" placeholder="<?=Yii::$app->params['yourMessage'][$lang]?>"></textarea>
                    <i class="fal fa-pencil"></i>
                </div>
                <div class="form-btn col-12">
                    <button type="submit" class="ot-btn">
                        <?=Yii::$app->params['sendButton'][$lang]?>
                    </button>
                </div>
            </div>
            <p class="form-messages mb-0 mt-3"></p>
        </form>
    </div>
</div>