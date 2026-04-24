# Custom CRM System (Laravel)

A production-ready CRM built with Laravel 11. It features a complete sales pipeline, contact management, task tracking, and an interactive dashboard.

## Features
- **Dashboard**: Track overall revenue, total deals, and tasks.
- **Sales Pipeline**: Group deals by stages in a Kanban-like layout.
- **Customer Management**: Add and manage Companies and individual Contacts.
- **Activity & Task Tracking**: Attach activities/notes and tasks using Polymorphic relationships.
- **CSV Export**: Instantly export your contacts to CSV format.
- **Email Notifications**: Simulated email notifications when deals are marked 'Won'.

## Setup

```bash
cp .env.example .env
composer install
npm install
npm run build
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Schema Structure

```mermaid
erDiagram
    Users ||--o{ Deals : owns
    Companies ||--o{ Contacts : has
    Companies ||--o{ Deals : has
    Contacts ||--o{ Deals : has

    Companies ||--o{ Tasks : "morphs (taskable)"
    Contacts ||--o{ Tasks : "morphs (taskable)"
    Deals ||--o{ Tasks : "morphs (taskable)"

    Companies ||--o{ ActivityNotes : "morphs (notable)"
    Contacts ||--o{ ActivityNotes : "morphs (notable)"
    Deals ||--o{ ActivityNotes : "morphs (notable)"
```

## Tech Stack
- Laravel 11
- SQLite (Local) / MySQL (Prod)
- Tailwind CSS
- Laravel Breeze (Blade/Alpine)
- Chart.js
