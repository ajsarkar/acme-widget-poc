# Acme Widget Proof of Concept

A small PHP CLI checkout proof-of-concept for a shopping basket with product catalog, promotion rules, and delivery pricing.

## Overview

This repository demonstrates a lightweight basket system with:

- a product catalog
- a basket that calculates subtotal, discounts, and shipping
- offer support via pluggable offer classes
- command-line input for product codes

## Products

The current product catalog includes:

- `R01` — Red Widget — $32.95
- `G01` — Green Widget — $24.95
- `B01` — Blue Widget — $7.95

## Offers

Implemented offer:

- `RedWidgetOffer` — buy 2 or more Red Widgets and receive 50% off one Red Widget for each pair

## Shipping rules

Delivery is applied after offers:

- Order total < $50.00 → $4.95 shipping
- Order total >= $50.00 and < $90.00 → $2.95 shipping
- Order total >= $90.00 → free shipping

## Usage

Clone the repository, change into the project folder, and run the CLI command:

```bash
git clone <repository-url>
cd acme-widget-poc
php index.php CODE1 CODE2 ...
```

Run the application from the repo root with PHP CLI:

Available product codes: `R01`, `G01`, `B01`

Example:

```bash
php index.php R01 G01 B01
```

Output:

```text
Products: R01, G01, B01
Total: $68.80
```

Example with invalid code (only valid codes are calculated):

```bash
php index.php B01 B01 R01 R01 R011
```

Output:

```text
Warning: Invalid product code 'R011' ignored. Valid codes are: R01, G01, B01
Products: B01, B01, R01, R01
Total: $68.27
```

## Repository structure

- `index.php` — CLI entry point
- `src/Basket.php` — basket logic, total calculation, offer application, shipping rules
- `src/Models/DeliveryRule.php` — delivery rule model
- `src/Models/Product.php` — product model
- `src/Offers/OfferInterface.php` — offer contract
- `src/Offers/RedWidgetOffer.php` — sample promotional offer

## Extending the project

To add new pricing rules or discounts:

1. Add a new offer class implementing `Acme\Offers\OfferInterface`
2. Register it in `index.php` by adding it to the `$offers` array

To add new products:

- update the `$catalog` array in `index.php`

## Notes

- Product codes are normalized to uppercase and trimmed
- Totals are rounded to two decimals after shipping and discounts are applied
- Invalid product codes trigger a warning message listing valid codes and are excluded from the basket calculation
