<?php
namespace Acme\Offers;

class RedWidgetOffer implements OfferInterface {
    public function apply(array $items): float {
        $redWidgets = array_filter($items, fn($item) => $item->code === 'R01');
        $count = count($redWidgets);
        
        if ($count < 2) return 0.0;

        // Discount half of one Red Widget ($32.95 / 2) for every pair
        $numDiscounts = floor($count / 2);
        return $numDiscounts * 16.475;
    }
}