<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\captcha\Captcha;
use dosamigos\datepicker\DatePicker;

frontend\assets\JqueryAsset::register($this);
$lang = Yii::$app->language;
$this->title = Yii::$app->params['booking'][$lang];

?>

<!-- Banner-area -->
<section class="same-section-spacing bg-banner">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="banner-box">
                    <h2>
                        <?=Yii::$app->params['booking'][$lang]?>
                    </h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="<?=Yii::$app->homeUrl?>">
                                    <?=Yii::$app->params['homePage'][$lang]?>
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <?=Yii::$app->params['booking'][$lang]?>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End-banner-area -->
<!-- Start-Package-Section -->
<section class="same-section-spacing">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="search_area search_area_two booking-tour">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="center-title ">
                                <h2 class="title">
                                    <?=Yii::$app->params['bookingTitle'][$lang]?>
                                </h2>
<!--                                <h4 class="sub-title">-->
<!--                                    Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed-->
<!--                                    do eiusmod-->
<!--                                    tempor incididunt ut labore et dolore magna aliqua minim veniam.-->
<!--                                </h4>-->
                            </div>
                        </div>
                    </div>
                    <!--Search Form-->
                    <div class="search_area-inner">
                        <?php $form = ActiveForm::begin([
                            'enableClientScript' => false,
                            'options' => [
                                'class' => 'contact-form',
                                'autocomplete' => 'off'
                            ],
                            'fieldConfig' => [
                                'options' => [
                                    'tag' => false,
                                ],
                            ],
                        ]); ?>
                            <div class="row">
                                <div class="col-lg-6 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <?= $form->field($model, 'full_name')->textInput(['placeholder' => Yii::$app->params['fullName'][$lang]])->label(false) ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <?= $form->field($model, 'email')->textInput(['placeholder' => Yii::$app->params['email'][$lang]])->label(false) ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <?= $form->field($model, 'phone')->textInput(['class' => 'phone-mask', 'placeholder' => Yii::$app->params['phone'][$lang]])->label(false) ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-12">
                                    <div class="form-group">
                                        <?= $form->field($model, 'person')->textInput(['type' => 'number', 'placeholder' => Yii::$app->params['adult'][$lang]])->label(false) ?>
                                    </div>

                                </div>
                                <div class="col-lg-3  col-md-6 col-sm-12 pl-0">
                                    <div class="form-group">
                                        <?= $form->field($model, 'child')->textInput(['type' => 'number', 'placeholder' => Yii::$app->params['child'][$lang]])->label(false) ?>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12 col-sm-12">
                                    <div class="form-group date input-datepicker">
                                        <?= $form->field($model, 'begin_date')->textInput(['class' => 'form-control', 'id' => 'datepicker-2', 'data-date-format' => 'yyyy-mm-dd', 'placeholder' => Yii::$app->params['start_date'][$lang]])->label(false) ?>
                                        <span class="input-group-addon"><i class="far fa-calendar-alt"></i></span>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-12">
                                    <div class="form-group  input-datepicker">
                                        <?= $form->field($model, 'finish_date')->textInput(['class' => 'form-control', 'id' => 'datepicker-3', 'data-date-format' => 'yyyy-mm-dd', 'placeholder' => Yii::$app->params['finish_date'][$lang]])->label(false) ?>
                                        <span class="input-group-addon"><i class="far fa-calendar-alt"></i></span>
                                    </div>
                                </div>

                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <?= $form->field($model, 'message')->textarea(['rows' => '6', 'class' => 'form-control text-area-input', 'placeholder' => Yii::$app->params['message'][$lang]])->label(false) ?>
                                    </div>
                                </div>

                                <div class="col-lg-8 col-md-12 col-sm-12 mt-2 pt-2">
                                    <div class="form-group">
                                        <?= $form->field($model, 'verifyCode')->widget(Captcha::className(), [
                                            'template' => '<div class="row"><div class="col-lg-4">{image}</div><div class="col-lg-6">{input}</div></div>',
                                            'options' => [
                                                'placeholder' => Yii::$app->params['captcha'][$lang]
                                            ],
                                        ])->label(false) ?>
                                    </div>
                                </div>

                                <div class="col-lg-4 mt-3 text-right">
                                    <button type="submit" class="btn-tour">
                                        <?=Yii::$app->params['bookingBtn'][$lang]?>
                                    </button>
                                </div>
                            </div>
                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End-Package-Section -->

