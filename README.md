# OpsDesk — IT Service Desk & Asset Management Platform

OpsDesk is a medium-sized, full-stack IT service desk and asset management
system: employees raise support tickets, IT staff triage and resolve them,
and admins manage users, departments, categories and the hardware/software
asset inventory that tickets and people are tied to.

## Stack

- **Frontend:** Vue 3 (Composition API) + TypeScript + Vite + Pinia + Vue Router
- **Backend:** PHP 8.3 + Laravel 11 + Laravel Sanctum (SPA token auth)
- **Database:** MySQL 8
- **Tests:** PHPUnit (backend, Feature tests) + Vitest (frontend, unit tests)

## Features

- Secure login with role-based access: **Admin**, **IT Staff**, **Employee**.
- Employees create, view and track their own tickets and comment on them.
- IT staff assign, prioritize, categorize, comment on (including internal
  staff-only notes) and resolve any ticket.
- Admins manage users, departments, ticket categories and account status.
- Asset inventory: register, update, assign/return, and retire hardware and
  software assets; assets can be linked to employees and to tickets.
- Dashboard with ticket status/priority breakdowns, overdue/unassigned
  counts, and asset status/type summaries.
- Search, filtering and pagination on tickets and assets; server-side
  validation and consistent JSON error responses throughout the API.
- A REST API (`/api/*`) consumed entirely by the Vue SPA over Sanctum's
  stateful, cookie+token hybrid auth.

## Project layout

```
OpsDesk/
├── backend/         Laravel API (app/, database/, routes/, tests/)
├── frontend/         Vue 3 + TS SPA (src/)
├── docker/           Shared nginx config for the backend container
├── docker-compose.yml
└── PROJECT_REPORT.md
```

## Local setup

### Backend

```
cd backend
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Seeded demo accounts (password for all: `password`):

| Role      | Email                  |
|-----------|-------------------------|
| Admin     | admin@opsdesk.test      |
| IT Staff  | ian.technician@opsdesk.test |
| Employee  | any seeded employee (see `php artisan tinker` → `User::where('role','employee')->first()`) |

### Frontend

```
cd frontend
npm install
cp .env.example .env   # set VITE_API_URL if the API isn't on localhost:8000
npm run dev
```

### Tests

```
cd backend && php artisan test     # or: composer test
cd frontend && npm run test
```

### Docker

```
docker compose up --build
```

This brings up MySQL, the Laravel API (behind nginx on :8080) and the built
frontend (nginx on :5173). Run migrations/seeders once the containers are up:

```
docker compose exec backend php artisan migrate --seed
```

## API overview

All endpoints are under `/api`. Authentication is via Sanctum personal
access tokens (`Authorization: Bearer <token>`), issued by `POST /login`.

| Area | Endpoints |
|---|---|
| Auth | `POST /login`, `POST /logout`, `GET /me` |
| Dashboard | `GET /dashboard` |
| Tickets | `GET,POST /tickets`, `GET,PUT,DELETE /tickets/{id}`, `POST /tickets/{id}/comments` |
| Categories | `GET /ticket-categories` (all roles), `POST,PUT,DELETE` (admin/IT staff) |
| Assets | `GET /assets`, `GET /assets/{id}` (all roles); `POST,PUT,DELETE`, `/assign`, `/unassign`, `/link-ticket` (admin/IT staff) |
| Admin | `GET,POST,PUT,DELETE /users`, `GET,POST,PUT,DELETE /departments` (admin only) |

Role checks are enforced both by route middleware (`role:admin,it_staff`)
and inside controllers for record-level rules (e.g. an employee may only
view/comment on their own tickets).
