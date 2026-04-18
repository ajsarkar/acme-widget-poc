<?php
namespace Acme\Offers;

interface OfferInterface {
    public function apply(array $items): float;
}