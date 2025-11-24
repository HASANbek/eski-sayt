<?php

namespace common\widgets;

use Yii;

class SocialNetworks extends \yii\bootstrap\Widget
{
    public $options = [
        'class' => 'social-networks',
    ];

    public function run()
    {
        $html = '';
        $html .= '<a href="https://www.facebook.com/buentravelagency/" target="_blank" aria-label="Go to Facebook profile"><i class="fab fa-facebook-f"></i></a>';
        $html .= '<a href="https://www.instagram.com/travelblissagency/" target="_blank" aria-label="Go to Instagram profile"><i class="fab fa-instagram"></i></a>';
        $html .= '<a href="https://t.me/buentravelagency" target="_blank" aria-label="Go to Telegram chat"><i class="fab fa-telegram"></i></a>';
        $html .= '<a href="https://wa.me/message/UIES4O5GKT5XM1" target="_blank" aria-label="Contact on WhatsApp"><i class="fab fa-whatsapp"></i></a>';
        $html .= '<a href="https://www.youtube.com/" target="_blank" aria-label="Watch our YouTube video"><i class="fab fa-youtube"></i></a>';

        return $html;
    }
}