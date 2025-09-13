# Minimal Laravel 12 HasOne + scopeBindings Example

## Setup

1. `composer install`
2. `php artisan migrate`
3. Seed one supplier and one portfolio if needed:
`php artisan db:seed`

```php
Supplier::create(['name' => 'Test Supplier'])->portfolio()->create(['file' => 'test.pdf']);
