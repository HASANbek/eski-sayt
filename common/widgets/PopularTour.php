<?php

namespace common\widgets;

use yii\base\Widget;
use Yii;
use common\models\Tour;

class PopularTour extends Widget
{

    public $var = [
        'class' => 'col-lg-4 col-md-6',
        'tour_id' => '',
        'destination_id' => '',
        'limit' => '',
    ];

    public function run()
    {
        if ($this->var['destination_id'] == 'all') {
            if ($this->var['tour_id'] == 'all') {
                if ($this->var['limit'] == 'all') {
                    $tours = Tour::find()->orderBy(['position' => SORT_ASC])->all();
                } else {
                    $tours = Tour::find()->orderBy(['position' => SORT_ASC])->limit($this->var['limit'])->all();
                }
            } else {
                if ($this->var['limit'] == 'all') {
                    $tours = Tour::find()->where(['!=', 'id', $this->var['tour_id']])->orderBy(['position' => SORT_ASC])->all();
                } else {
                    $tours = Tour::find()->where(['!=', 'id', $this->var['tour_id']])->orderBy(['position' => SORT_ASC])->limit($this->var['limit'])->all();
                }
            }
        } else {
            if ($this->var['tour_id'] == 'all') {
                if ($this->var['limit'] == 'all') {
                    $tours = Tour::find()->where(['destination_id' => $this->var['destination_id']])->orderBy(['position' => SORT_ASC])->all();
                } else {
                    $tours = Tour::find()->where(['destination_id' => $this->var['destination_id']])->orderBy(['position' => SORT_ASC])->limit($this->var['limit'])->all();
                }
            } else {
                if ($this->var['limit'] == 'all') {
                    $tours = Tour::find()->where(['!=', 'id', $this->var['tour_id']])->andWhere(['destination_id' => $this->var['destination_id']])->orderBy(['position' => SORT_ASC])->all();
                } else {
                    $tours = Tour::find()->where(['!=', 'id', $this->var['tour_id']])->andWhere(['destination_id' => $this->var['destination_id']])->orderBy(['position' => SORT_ASC])->limit($this->var['limit'])->all();
                }
            }
        }

        $html = '';
        foreach ($tours as $tour) {
            switch (Yii::$app->language):
                case 'ru':
                    $title = $tour->title_ru;
                    $desc = $tour->description_ru;
                    $duration = $tour->duration_ru;
                    $best_time = $tour->best_time_ru;
                    $destination = $tour->destination->title_ru;
                    break;
                case 'en':
                    $title = $tour->title_en;
                    $desc = $tour->description_en;
                    $duration = $tour->duration_en;
                    $best_time = $tour->best_time_en;
                    $destination = $tour->destination->title_en;
                    break;
                case 'it':
                    $title = $tour->title_esp;
                    $desc = $tour->description_esp;
                    $duration = $tour->duration_esp;
                    $best_time = $tour->best_time_esp;
                    $destination = $tour->destination->title_esp;
                    break;
            endswitch;

            $html .= '<div class="' . $this->var['class'] .' mb-30"><div class="tour-card"><div class="tour-card__img" style="aspect-ratio: 16 / 9;">';

            // Generate WebP path
            $webpImage = preg_replace('/\.(jpg|jpeg|png|JPG|JPEG|PNG)$/', '.webp', $tour->image);

            $html .='<picture>';
            $html .='<source srcset="/uploads/tour/' . $webpImage . '" type="image/webp">';
            $html .='<img src="/uploads/tour/' . $tour->image .'" alt="' . $title . ' - Travel Bliss Tour" width="100%" height="280px" loading="lazy">';
            $html .='</picture></div>';
            $html .= '<div class="tour-card__content"><div class="tour-card__top"><a class="tour-card__location" href="/destination/' . $tour->destination->alias . '"><i class="fa-light fa-location-dot"></i>' . $destination .'</a><div class="tour-card__rating"><i class="fa-solid fa-star-sharp"></i><i class="fa-solid fa-star-sharp"></i><i class="fa-solid fa-star-sharp"></i><i class="fa-solid fa-star-sharp"></i><i class="fa-solid fa-star-sharp"></i></div></div>';
            $html .= '<h1 class="tour-card__title"><a href="/tour/' . $tour->alias . '">' . $title . '</a></h1><div class="tour-meta"><span><b><i class="fa-light fa-clock fa-lg"></i> ' . Yii::$app->params['duration'][Yii::$app->language] . ':</b> ' . $duration . '</span><span><br><b><i class="fa-light fa-route fa-lg"></i> ' . Yii::$app->params['routes'][Yii::$app->language] . ':</b> ' . $best_time .'</span></div>';
            $html .= '<div class="tour-card__bottom"><span class="tour-card__price">' . Yii::$app->params['from'][Yii::$app->language] . ' <span class="price">$' . $tour->price . '</span></span><a href="/tour/' . $tour->alias . '" class="link-btn">' . Yii::$app->params['seeDetails'][Yii::$app->language] . '<i class="fas fa-arrow-up-right"></i></a></div>';
            $html .= '</div></div></div>';
        }
        return $html;
    }
}