# Project Report — OpsDesk

**Project ID:** 72 · **Category:** Full Stack Development · **Category No.:** 03
**Date created:** 2026-12-02

## Summary

OpsDesk is a full-stack IT service desk and asset management platform built
with Vue 3 + TypeScript on the frontend and PHP 8.3 / Laravel 11 (Sanctum)
on the backend, backed by MySQL. It covers ticketing with role-based
workflows (Admin / IT Staff / Employee), an asset inventory linked to both
employees and tickets, a statistics dashboard, and a REST API with search,
filtering, pagination and validation throughout.

## What was built

- **Database:** 9 migrations — departments, users (with role/department),
  ticket categories, tickets, ticket comments, assets, asset assignments,
  an asset↔ticket pivot, plus Sanctum's personal access tokens table.
- **Backend:** Eloquent models with relationships for every entity; 8 API
  controllers (Auth, Dashboard, Tickets, Ticket Comments, Ticket Categories,
  Assets, Users, Departments); a `role:` route middleware plus record-level
  checks (e.g. employees can only see/comment on their own tickets, and
  never post internal notes); factories and a `DatabaseSeeder` producing
  realistic demo data (6 departments, 7 categories, an admin, 3 IT staff,
  12 employees, 30 assets with 18 active assignments, 40 tickets in mixed
  states with comments).
- **Frontend:** Vue 3 (`<script setup>`, TypeScript) with Vue Router
  (role-gated routes) and Pinia stores (`auth`, `tickets`, `assets`); views
  for login, dashboard, ticket list/detail/create, asset list/detail, and
  admin screens for users/departments/categories; shared components for
  navigation, status badges and pagination; an Axios client with Sanctum
  bearer-token auth and a 401 interceptor.
- **Tests:** PHPUnit feature tests (`AuthTest`, `TicketTest`, `AssetTest`,
  `RoleAccessTest` — 18 tests) covering login, role-based ticket/asset
  permissions, comment visibility rules, and asset assign/return. Vitest
  unit tests for the auth store and `StatusBadge` component.
- **Delivery:** Dockerfiles for backend (php-fpm) and frontend (nginx,
  multi-stage build), a root `docker-compose.yml` wiring MySQL + backend +
  nginx + frontend, `.env.example` for both apps, and this README/report.

## Verification actually performed

This sandboxed build environment has **no outbound network access**
(confirmed: `composer install` and `npm install` both failed to reach
their registries). As a result:

- ✅ **All 60+ PHP files** (`app/`, `database/`, `routes/`, `tests/`,
  `config/`, `bootstrap/`) passed `php -l` (syntax check) with zero errors.
- ✅ `package.json` and `tsconfig.json` parsed as valid JSON.
- ❌ **Not executed:** `composer install`, `php artisan migrate`, `php
  artisan test` / PHPUnit, `npm install`, `vue-tsc`, `vite build`, and
  `vitest` — none of these could run because the Laravel framework,
  Sanctum, PHPUnit, Vue, and the TypeScript toolchain are external
  dependencies that this environment cannot download.

**Honest bottom line:** the source code is complete, internally consistent
(migration order, model relationships, route names, and store/API
contracts were manually cross-checked), and the PHP is syntax-clean, but
the test suites described above have **not actually been run**, and the
frontend build/type-check has **not actually been run**, in this session.
Running `composer install && php artisan migrate --seed && php artisan
test` and `npm install && npm run test && npm run build` in an environment
with internet access is the remaining verification step.

## Scope notes

Per the brief, this is intentionally a practical, medium-sized system: no
microservices, no AI features, no payment processing, and no complex
infrastructure beyond the Docker Compose stack described above.
