# Multivendor Store

A Laravel-based multivendor e-commerce store where users can register, upload products with images and prices, and purchase products from other users using account balance. Admins can add funds to user accounts.

## Features

- User registration and authentication
- Product upload with image and price
- Product browsing and purchasing
- Wallet system for users
- Admin panel to manage user balances

## Installation

1. Clone the repository
2. Run `composer install`
3. Run `npm install && npm run build`
4. Copy `.env.example` to `.env` and configure database
5. Run `php artisan key:generate`
6. Run `php artisan migrate`
7. Run `php artisan db:seed` to create admin user
8. Run `php artisan storage:link`
9. Run `php artisan serve`

## Usage

- Register as a user
- Login to dashboard
- Add products with images
- Browse and buy products from other users
- Admin (admin@example.com) can login and add funds to users

## Admin Access

- Email: admin@example.com
- Password: password (default from seeder)

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
