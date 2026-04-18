<?php
namespace Acme\Models;

readonly class Product {
    public function __construct(
        public string $code,
        public float $price
    ) {}
}