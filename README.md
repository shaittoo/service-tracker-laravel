# Service Tracker (Laravel)

A small appliance repair service request tracker. Staff can log a customer's request, edit it, delete it, and change its status right from the list without reloading the page.

I built this in December 2026 to learn Laravel, coming from PHP MVC work in CodeIgniter 4 and full-stack work in Next.js.

## Features

- Create, list, edit and delete service requests (customer, appliance, issue, status)
- Server-side validation with error messages and old input kept in the form
- Status changes saved through a JSON API with `fetch()` (AJAX), no page reload
- JSON endpoint with an optional status filter
- Feature tests for the form and the API

## Stack

- Laravel 13, PHP 8.5
- SQLite (local), Eloquent ORM, migrations
- Blade templates with Bootstrap 5
- Vanilla JavaScript (`fetch`, JSON)
- Pest for tests, Pint for code style

## Routes

| Method | URL | What it does |
|---|---|---|
| GET | `/service-requests` | List all requests |
| GET | `/service-requests/create` | New request form |
| POST | `/service-requests` | Save a new request |
| GET | `/service-requests/{id}/edit` | Edit form |
| PUT | `/service-requests/{id}` | Save changes |
| DELETE | `/service-requests/{id}` | Delete a request |
| GET | `/api/service-requests?status=new` | JSON list, optional status filter |
| PATCH | `/api/service-requests/{id}/status` | Update only the status, returns JSON |

## Run it locally

Requires PHP 8.3 or newer and Composer.

```bash
git clone https://github.com/shaittoo/service-tracker-laravel.git
cd service-tracker-laravel
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Then open http://localhost:8000.

## Run the tests

```bash
php artisan test
```

## How I built it

I set up the project with Laravel Herd and the Laravel installer, and I used AI assistance (Claude) to write parts of the code. I then ran it, tested it in the browser, and reviewed each file until I could explain how it works.

## What I'd add next

- Login, so only staff can manage requests
- Form Request classes to move validation out of the controller
- API Resources to control the JSON output
- Model factories and a seeder for demo data
- Pagination and search on the list
