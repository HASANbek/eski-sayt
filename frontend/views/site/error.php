<?php

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;
frontend\assets\JqueryAsset::register($this);
$lang = Yii::$app->language;
$this->title = $name;
?>
<!-- Start-Package-Section -->
<section class="same-section-spacing bg-fixed">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-md-12 ">
                <div class="bg-error" style="background-image: url(<?=Yii::$app->request->baseUrl?>/images/error-box.png);">
                    <div class="error-box">
                        <h2><?= Html::encode($this->title) ?></h2>
                        <br />
                        <p>
                            <?=Yii::$app->params['errorContent'][$lang]?>
                            <br />
                            <br />
                            <?=Yii::$app->params['error'][$lang]?>
                        </p>
                        <a href="<?=Yii::$app->homeUrl?>" class="error-btn">
                            <?=Yii::$app->params['errorBtn'][$lang]?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End-Package-Section -->