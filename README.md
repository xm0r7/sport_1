# Sports Club Management System

Graduation project for the Bachelor of Software Engineering and Information Systems at the Syrian Private University (SPU).

A web system for running a sports club day to day: managing memberships, staff, payments and related club operations.

## Features

- Member management and membership subscriptions
- Staff management
- Payments tracking
- Daily club operations
- User authentication and an admin dashboard

## Tech stack

- PHP, Laravel
- MySQL
- Blade, Tailwind CSS, Vite

## Run locally

```bash
git clone https://github.com/xm0r7/sport_1.git
cd sport_1
composer install
npm install
cp .env.example .env
php artisan key:generate
# set your database settings in .env, then:
php artisan migrate
npm run build
php artisan serve
```

## Author

**Omar Youzbasha** · [LinkedIn](https://www.linkedin.com/in/omar-youzbasha-576803356/)
