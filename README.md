# Activity Seeder

This is a Laravel project that provides a database seeder for generating fake activity data, including users, posts, and products.

## About this Project

This project is built with Laravel 12 and uses Faker to generate realistic fake data. It's designed to help you quickly populate your database with sample data for testing and development purposes.

## Getting Started

To use this project, you'll need to have a PHP and Laravel development environment set up. You can follow the official Laravel documentation for instructions on how to do this: [https://laravel.com/docs/12.x/installation](https://laravel.com/docs/12.x/installation)

Once you have your environment set up, you can clone this repository and install the dependencies:

```bash
git clone https://github.com/your-username/activity-seeder.git
cd activity-seeder
composer install
```

Next, you'll need to create a `.env` file and generate an application key. You can do this by copying the `.env.example` file:

```bash
cp .env.example .env
php artisan key:generate
```

Finally, you can run the database migrations and seed the database with fake data:

```bash
php artisan migrate
php artisan db:seed
```

## Seeders

This project includes the following seeders:

*   **`UserSeeder`**: Creates 50 fake users.
*   **`PostSeeder`**: Creates 100 fake posts.
*   **`ProductSeeder`**: Creates 100 fake products.

You can run these seeders individually or all at once using the `DatabaseSeeder`.

To run all seeders, use the following command:

```bash
php artisan db:seed
```

To run a specific seeder, use the `--class` option:

```bash
php artisan db:seed --class=UserSeeder
```

## Default Credentials

All fake users are created with the following default password:

**Password:** `password123`

You can use this password to log in as any of the fake users.
