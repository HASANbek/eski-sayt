<?php

namespace common\widgets;

use yii\base\Widget;
use Yii;
use yii\helpers\Json;

/**
 * TourSchema Widget
 * Generates Schema.org JSON-LD structured data for tour pages
 *
 * Usage in tour view:
 * <?= \common\widgets\TourSchema::widget(['tour' => $model]) ?>
 */
class TourSchema extends Widget
{
    /**
     * @var \common\models\Tour Tour model instance
     */
    public $tour;

    /**
     * @var array Tour plan items (optional)
     */
    public $tourPlanItems = [];

    /**
     * @var array Reviews (optional)
     */
    public $reviews = [];

    public function run()
    {
        if (!$this->tour) {
            return '';
        }

        $lang = Yii::$app->language;

        // Get translated content based on language
        switch ($lang) {
            case 'ru':
                $title = $this->tour->title_ru;
                $description = $this->tour->description_ru;
                $duration = $this->tour->duration_ru;
                $route = $this->tour->best_time_ru;
                $content = $this->tour->content_ru;
                $destinationName = $this->tour->destination->title_ru ?? '';
                break;
            case 'en':
                $title = $this->tour->title_en;
                $description = $this->tour->description_en;
                $duration = $this->tour->duration_en;
                $route = $this->tour->best_time_en;
                $content = $this->tour->content_en;
                $destinationName = $this->tour->destination->title_en ?? '';
                break;
            case 'it':
                $title = $this->tour->title_esp;
                $description = $this->tour->description_esp;
                $duration = $this->tour->duration_esp;
                $route = $this->tour->best_time_esp;
                $content = $this->tour->content_esp;
                $destinationName = $this->tour->destination->title_esp ?? '';
                break;
            default:
                $title = $this->tour->title_en;
                $description = $this->tour->description_en;
                $duration = $this->tour->duration_en;
                $route = $this->tour->best_time_en;
                $content = $this->tour->content_en;
                $destinationName = $this->tour->destination->title_en ?? '';
        }

        // Build tour URL
        $tourUrl = Yii::$app->request->hostInfo . '/' . $lang . '/tour/' . $this->tour->alias;
        $imageUrl = Yii::$app->request->hostInfo . '/uploads/tour/' . $this->tour->image;

        // Build itinerary if tourPlanItems available
        $itinerary = [];
        if (!empty($this->tourPlanItems)) {
            $position = 1;
            foreach ($this->tourPlanItems as $planItem) {
                switch ($lang) {
                    case 'ru':
                        $planTitle = $planItem->title_ru ?? '';
                        $planContent = $planItem->content_ru ?? '';
                        break;
                    case 'en':
                        $planTitle = $planItem->title_en ?? '';
                        $planContent = $planItem->content_en ?? '';
                        break;
                    case 'it':
                        $planTitle = $planItem->title_esp ?? '';
                        $planContent = $planItem->content_esp ?? '';
                        break;
                    default:
                        $planTitle = $planItem->title_en ?? '';
                        $planContent = $planItem->content_en ?? '';
                }

                $itinerary[] = [
                    '@type' => 'ListItem',
                    'position' => $position++,
                    'name' => $planTitle,
                    'description' => strip_tags($planContent)
                ];
            }
        }

        // Build reviews if available
        $reviewsData = [];
        $totalRating = 0;
        $reviewCount = 0;

        if (!empty($this->reviews)) {
            foreach ($this->reviews as $review) {
                if ($review->status == 1) { // Only approved reviews
                    $reviewsData[] = [
                        '@type' => 'Review',
                        'author' => [
                            '@type' => 'Person',
                            'name' => $review->full_name
                        ],
                        'reviewRating' => [
                            '@type' => 'Rating',
                            'ratingValue' => $review->star,
                            'bestRating' => '5',
                            'worstRating' => '1'
                        ],
                        'reviewBody' => $review->content
                    ];
                    $totalRating += $review->star;
                    $reviewCount++;
                }
            }
        }

        // Create schema data structure
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'TouristAttraction',
            'name' => $title,
            'description' => $description,
            'url' => $tourUrl,
            'image' => $imageUrl,
            'touristType' => ['Cultural', 'Historical', 'Adventure'],
            'address' => [
                '@type' => 'Place',
                'name' => $destinationName,
                'addressCountry' => 'UZ'
            ],
            'offers' => [
                '@type' => 'Offer',
                'url' => $tourUrl,
                'priceCurrency' => 'USD',
                'price' => $this->tour->price,
                'priceRange' => '$' . $this->tour->price,
                'availability' => 'https://schema.org/InStock',
                'validFrom' => date('Y-m-d'),
                'seller' => [
                    '@type' => 'Organization',
                    'name' => 'TravelBliss LLC',
                    'url' => 'https://travel-bliss.uz'
                ]
            ],
            'provider' => [
                '@type' => 'TravelAgency',
                'name' => 'TravelBliss LLC',
                'url' => 'https://travel-bliss.uz',
                'telephone' => '+998932244333',
                'email' => 'travelblissoffice@gmail.com'
            ]
        ];

        // Add itinerary if available
        if (!empty($itinerary)) {
            $schema['itinerary'] = [
                '@type' => 'ItemList',
                'itemListElement' => $itinerary
            ];
        }

        // Add reviews and aggregate rating if available
        if ($reviewCount > 0) {
            $schema['review'] = $reviewsData;
            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => round($totalRating / $reviewCount, 1),
                'reviewCount' => $reviewCount,
                'bestRating' => '5',
                'worstRating' => '1'
            ];
        }

        // Add additional info
        $schema['additionalProperty'] = [
            [
                '@type' => 'PropertyValue',
                'name' => 'Duration',
                'value' => $duration
            ],
            [
                '@type' => 'PropertyValue',
                'name' => 'Route',
                'value' => $route
            ]
        ];

        // Output JSON-LD
        $jsonLd = Json::encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

        return '<script type="application/ld+json">' . "\n" . $jsonLd . "\n" . '</script>';
    }
}
