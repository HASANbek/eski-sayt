<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class JqueryAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $js = [
        //'/js/jquery.1.12.4.js',
    ];
    public $jsOptions = ['position' => \yii\web\View::POS_HEAD];

}
