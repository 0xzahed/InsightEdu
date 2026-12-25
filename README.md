# InsightEdu

A learning platform for instructors and students.

## Features

- Courses, course groups and materials
- Assignments with submissions
- Exams, attempts and questions
- Grades with categories and rules
- Announcements, search and email verification
- Social sign-in

## Getting started

You need PHP 8.2 or newer, Composer and Node.js.

```bash
git clone https://github.com/0xzahed/InsightEdu.git
cd InsightEdu
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Set the database and mail values in `.env` before running `migrate`. Use your own keys and never commit `.env`.

## Project structure

```text
app/Http/Controllers/   request handling
app/Models/             database models
database/migrations/    database tables
resources/              views, styles and scripts
routes/web.php          page routes
```

## Built with

Laravel 12, PHP, Vite and Tailwind CSS.
