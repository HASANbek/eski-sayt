<?php
use yii\helpers\Url;

?>
<div class="gallery-card">
    <div class="gallery-img">
        <img src="/uploads/albom/<?=$model->image?>" alt="gallery image" style="width: 100%; height: auto; background-size: cover">
        <a href="/uploads/albom/<?=$model->image?>" class="gallery-btn popup-image">
            <i class="fas fa-eye"></i>
        </a>
    </div>
</div>