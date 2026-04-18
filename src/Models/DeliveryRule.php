<?php
namespace Acme\Models;

readonly class DeliveryRule {
    public function __construct(
        public float $threshold,
        public float $cost
    ) {}
}