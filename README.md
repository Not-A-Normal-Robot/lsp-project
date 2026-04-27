# School Project

This is a school project.

## Dependencies

You'll need:
1. A database
2. `php` 8.4+
3. `pnpm`

## Setup

1. Set up `.env`. Copy `.env.example` to `.env` and adjust its contents accordingly.
2. Install js dependencies:
```
pnpm i
```
3. Perform db migrations:
```
php artisan migrate
```
4. Optionally, run db seeders:
```
php artisan db:seed
```

## Running

In the repo root, run these two commands in two terminals:
- `npm run dev`
- `php artisan serve`

The dev server will be started at `http://localhost:8000/`.