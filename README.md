# Furniture Store API

REST API for an online furniture store: catalogue, stock, orders, reviews and customer accounts.

## Features

- **Catalogue**: categories, products with photos, attributes and values, related products
- **Orders**: order statuses, delivery methods, confirmed, shipping and delivered notifications
- **Customers**: addresses, saved payment cards, favourites, personal settings
- **Reviews and discounts**
- **Access control**: roles for admin, editor, shop manager, helpdesk and customer, plus policies
- **Translations** for content fields

## Main endpoints

| Path | Purpose |
|---|---|
| `POST /register`, `POST /login`, `POST /logout` | Accounts with Sanctum tokens |
| `/products`, `/products/{id}/related`, `/products/{id}/reviews` | Catalogue |
| `/categories`, `/categories/{id}/products` | Categories |
| `/orders`, `/statuses/{id}/orders` | Orders |
| `/favorites`, `/user-addresses`, `/user-payment-cards` | Customer data |

Paths are relative to the API prefix.

## Tech stack

PHP 8.2, Laravel 12, Sanctum, spatie/laravel-permission, spatie/laravel-translatable

## Getting started

```bash
git clone https://github.com/mirmakhmudx/Furniture_Api.git
cd Furniture_Api
composer install
cp .env.example .env
php artisan key:generate
# set the DB_* values in .env, then:
php artisan migrate --seed
php artisan serve
```

## Author

Mirmakhmud Kamilov · [GitHub](https://github.com/mirmakhmudx) · [LinkedIn](https://www.linkedin.com/in/mirmakhmud-kamilov-a2bb53335)
