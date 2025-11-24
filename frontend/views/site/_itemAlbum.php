<?php
use yii\helpers\Url;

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
?>
<div class="ot-blog blog-single has-post-thumbnail">
    <div class="blog-img">
        <a href="/album/<?=$model->id?>">
            <img src="/uploads/albom/<?=$model->image?>" style="width: 100%; height: 300px; background-size: cover" alt="<?=$title?>">
        </a>
    </div>
    <div class="blog-content">
        <h5>
            <a href="/album/<?=$model->id?>">
                <?=$title?>
            </a>
        </h5>
    </div>
</div>