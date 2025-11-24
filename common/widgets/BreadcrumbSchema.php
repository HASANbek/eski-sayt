<?php

namespace common\widgets;

use yii\base\Widget;
use Yii;
use yii\helpers\Json;

/**
 * BreadcrumbSchema Widget
 * Generates Schema.org JSON-LD structured data for breadcrumb navigation
 *
 * Usage in views:
 * <?= \common\widgets\BreadcrumbSchema::widget(['items' => [
 *     ['name' => 'Home', 'url' => 'https://travel-bliss.uz'],
 *     ['name' => 'Tours', 'url' => 'https://travel-bliss.uz/tour/all'],
 *     ['name' => 'Samarkand City Tour'] // Last item without URL
 * ]]) ?>
 */
class BreadcrumbSchema extends Widget
{
    /**
     * @var array Breadcrumb items
     * Each item should have 'name' and optionally 'url'
     */
    public $items = [];

    public function run()
    {
        if (empty($this->items)) {
            return '';
        }

        $itemListElement = [];
        $position = 1;

        foreach ($this->items as $item) {
            $element = [
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => $item['name']
            ];

            // Add URL if provided (not needed for last item)
            if (isset($item['url']) && !empty($item['url'])) {
                $element['item'] = $item['url'];
            }

            $itemListElement[] = $element;
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $itemListElement
        ];

        $jsonLd = Json::encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

        return '<script type="application/ld+json">' . "\n" . $jsonLd . "\n" . '</script>';
    }
}
