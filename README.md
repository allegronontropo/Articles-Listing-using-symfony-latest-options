# Articles Listing (Symfony)

Simple Symfony app for managing article listings with categories, authors, and comments.

## Domain
- Article belongs to one Category
- Article belongs to one Author
- Article has many Comments

## Quick start
1. `composer install`
2. Configure `.env` database URL
3. `php bin/console doctrine:migrations:migrate`
4. `symfony server:start` or `php -S localhost:8000 -t public`
