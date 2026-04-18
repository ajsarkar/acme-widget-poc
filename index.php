<?php
// Autoloading/Requires
require_once 'src/Models/Product.php';
require_once 'src/Models/DeliveryRule.php';
require_once 'src/Offers/OfferInterface.php';
require_once 'src/Offers/RedWidgetOffer.php';
require_once 'src/Basket.php';

use Acme\Models\Product;
use Acme\Offers\RedWidgetOffer;
use Acme\Basket;

// 1. Initialize the Catalog
$catalog = [
    'R01' => new Product('R01', 32.95),
    'G01' => new Product('G01', 24.95),
    'B01' => new Product('B01', 7.95),
];

// 2. Initialize Rules & Offers
$offers = [new RedWidgetOffer()];
$basket = new Basket($catalog, [], $offers);

// 3. Handle Dynamic Input from Command Line
// $argv[0] is the filename, $argv[1...] are your product codes
$inputs = array_slice($argv, 1);

if (empty($inputs)) {
    echo "Usage: php index.php CODE1 CODE2 ...\n";
    echo "Available product codes: R01, G01, B01\n";
    echo "Example: php index.php B01 G01\n";
    exit(1);
}

$validCodes = [];
foreach ($inputs as $code) {
    // Convert to uppercase to be case-insensitive
    $upperCode = strtoupper(trim($code, ', '));
    if (isset($catalog[$upperCode])) {
        $validCodes[] = $upperCode;
        $basket->add($upperCode);
    } else {
        $validCodesList = implode(', ', array_keys($catalog));
        echo "Warning: Invalid product code '$upperCode'. Valid codes are: $validCodesList\n";
    }
}

// 4. Output the Result
echo "Products: " . implode(', ', $validCodes) . "\n";
echo "Total: $" . $basket->total() . "\n";
