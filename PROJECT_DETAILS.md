# MultiGym — Gym Management SaaS

## Overview

**MultiGym** is a multi-tenant gym-management platform built with Laravel. It allows a platform operator to onboard multiple gyms, while each gym manages its own members, trainers, memberships, attendance, workout plans, payments, reports, and revenue.

The application supports role-aware dashboards and subscription-based feature access. It also includes a demo mode for prospective users, gym-owner onboarding, membership-expiry handling, payment receipts, PDF generation, and tenant-aware data access.

## Technology stack

| Layer | Technology | Verified usage |
|---|---|---|
| Backend framework | Laravel 12 | Application bootstrapping, routing, middleware, controllers, Eloquent models, migrations, queues, authentication, and testing. |
| Programming language | PHP 8.2+ | Required by `composer.json`; used throughout the backend. |
| Database access | Laravel Eloquent ORM | Models and relationships represent gyms, users, members, trainers, payments, plans, subscriptions, and related entities. |
| Database schema | Laravel migrations | 33 migration files define the application schema and later tenant/subscription refinements. |
| Default local database | SQLite | `.env.example` uses SQLite by default; tests use an in-memory SQLite database. |
| Supported database configuration | Laravel database layer | The configuration supports switching to MySQL or another Laravel-supported database through environment variables. |
| Templating | Blade | `.blade.php` templates render dashboards, forms, landing pages, reports, receipts, and authentication screens. |
| Frontend build tool | Vite 7 | Builds frontend assets through `vite.config.js` and `laravel-vite-plugin`. |
| CSS framework | Tailwind CSS | Tailwind directives and utility-based styling are used in the application stylesheet. |
| Tailwind integration | `@tailwindcss/vite`, `@tailwindcss/forms` | Vite and form styling integration. |
| JavaScript | Modern ES modules | Frontend entry points are bundled through Vite. |
| JavaScript framework | Alpine.js 3 | Initialized in `resources/js/app.js` for lightweight browser interactions. |
| HTTP client | Axios | Included in frontend dependencies and initialized through the Laravel bootstrap file. |
| CSS processing | PostCSS and Autoprefixer | Used by the Vite/Tailwind asset pipeline. |
| Authentication | Laravel Breeze | Authentication views, routes, password reset, email verification, password confirmation, and profile flows. |
| Authorization | Custom role middleware and policies | Roles include super admin, admin, owner, trainer, and member; policies protect domain actions. |
| Multi-tenancy | Custom tenant services, scopes, traits, and middleware | Gyms are tenants, with `gym_id`-based isolation and a current-gym session key. |
| Subscription management | Custom subscription and feature-access services | Plans, trials, limits, feature entitlements, and subscription expiry are enforced by middleware and services. |
| PDF generation | `barryvdh/laravel-dompdf` | Payment PDF and receipt views are supported by the Dompdf integration. |
| Testing | Pest 3 and PHPUnit | Feature and unit tests are configured through Pest, PHPUnit, and Laravel's test runner. |
| Test database | SQLite in memory | `phpunit.xml` configures `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:`. |
| Local development | Laravel Artisan, Vite, and Concurrently | The Composer `dev` script runs the web server, queue listener, log viewer, and Vite together. |
| Queues/cache/sessions | Laravel database drivers by default | `.env.example` uses database-backed queue, cache, and session drivers. |
| Mail/broadcasting | Laravel configurable services | Local defaults use log mail and log broadcasting; providers can be configured through environment variables. |

## Application architecture

MultiGym uses a conventional Laravel server-rendered architecture:

1. A request enters through Laravel's public entry point.
2. Routes dispatch the request to controllers or route closures.
3. Middleware authenticates the user, checks roles, resolves the current gym tenant, applies demo restrictions, and enforces subscription access or limits.
4. Controllers use Eloquent models and services to read or mutate tenant-scoped data.
5. Blade templates render the response.
6. Vite compiles Tailwind and JavaScript assets for the browser.

The project is organized as a modular monolith. It does not contain a separate SPA frontend, standalone API service, or microservice deployment in the tracked repository.

## Repository structure

```text
.
├── app/
│   ├── Enums/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   ├── Policies/
│   ├── Providers/
│   ├── SaaS/Tenant/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
├── tailwind.config.js
└── vite.config.js
```

### `app/`

The main application code:

- **Models** represent users, gyms, branches, members, trainers, memberships, attendance, payments, workout plans, notifications, subscriptions, plans, feature usage, and activity logs.
- **Controllers** handle platform onboarding, dashboards, CRUD flows, attendance, payments, reports, revenue, memberships, workout plans, profile management, authentication, and subscription pages.
- **Middleware** handles admin checks, role checks, demo mode, member expiry, tenant resolution, subscription access, subscription limits, and trial state.
- **Policies** provide model-level authorization for gyms, branches, members, memberships, trainers, attendance, payments, workout plans, notifications, and settings.
- **SaaS/Tenant** contains the tenant trait, tenant scope, gym resolver, tenant middleware, and tenant helpers.
- **Services** contain reusable business logic, including subscription feature access.

### `routes/`

- `web.php` contains the main public, authenticated, role-protected, tenant-aware, and subscription-aware application routes.
- `platform.php` contains platform dashboard, gym-owner registration, subscription selection, onboarding completion, and demo-login routes.
- `auth.php` contains Laravel authentication routes.
- `console.php` contains console command route definitions.

### `resources/views/`

Blade templates cover:

- Public landing pages and marketing sections.
- Authentication and profile management.
- Platform registration and onboarding.
- Platform dashboard and gym/subscription cards.
- Admin, owner, trainer, and member dashboards.
- Gym, owner, member, trainer, membership, attendance, payment, and workout-plan CRUD screens.
- Payment receipts and PDF views.
- Reports, revenue, subscription upgrade, and expiry pages.
- Reusable navigation, form, button, alert, hero, pricing, testimonial, and landing-page components.

### `database/`

The database layer includes factories, seeders, and migrations for the core application, tenant isolation, branches, gym settings, activity logs, notification architecture, subscriptions, plan limits, trials, indexes, UUIDs, and foreign-key refinements.

### `tests/`

The test suite includes authentication, email verification, password flows, profile management, demo mode, platform onboarding, subscription access, registration plans, and baseline unit/feature tests.

## Core product capabilities

### Platform and SaaS onboarding

- Public platform landing pages for product discovery.
- Gym-owner registration.
- Subscription-plan selection during onboarding.
- Onboarding completion flow.
- Platform dashboard for authenticated users.
- Gym launch action from the platform dashboard.
- Legacy onboarding URLs retained for compatibility.

### Multi-tenant gym management

- A gym is the primary tenant model.
- Tenant-aware records use `gym_id`.
- The current tenant is stored using the `current_gym_id` session key.
- `GymResolver` determines the active gym.
- `HasTenant` and `TenantScope` support automatic tenant-aware model behavior.
- Tenant middleware protects gym-specific application areas.
- Branches and gym settings are modeled as tenant-related resources.

### Roles and access control

The route and policy layers support these roles:

- `super_admin`: platform-level management of gyms and owners.
- `admin`: gym administration, operational resources, reporting, and revenue access.
- `owner`: gym ownership and operational management.
- `trainer`: member and workout-plan workflows, plus trainer dashboard access.
- `member`: member dashboard and view-only access to assigned workout plans.

Access is enforced through:

- Laravel authentication middleware.
- Custom `role` middleware.
- Model policies.
- Subscription feature middleware.
- Subscription limit middleware.
- Member-expiry checks.
- Demo-mode restrictions.

### Member management

- Create, list, view, edit, and delete member records.
- Member dashboard.
- Membership association and expiry handling.
- Member-specific workout-plan visibility.
- Expired-member page and expiry middleware.

### Trainer management

- Create, list, view, edit, and delete trainers.
- Trainer dashboard.
- Trainer member view.
- Subscription-based trainer limits.
- User association for trainer accounts.

### Membership management

- Membership CRUD screens.
- Membership fields and date-related migration support.
- Membership expiry enforcement.
- Member status and expiry-aware navigation.

### Attendance

- Attendance CRUD routes and views.
- Attendance access controlled by subscription feature access.
- Attendance records are tenant-aware and linked to members.

### Workout plans

- Admin, owner, and trainer users can create, edit, update, and delete workout plans.
- Admin, owner, trainer, and member users can view workout plans.
- Members are restricted to their own assigned plans by controller-level scoping.
- Workout-plan access is subscription-controlled.

### Payments and receipts

- Payment CRUD screens.
- Payment receipt display.
- PDF receipt/download workflow through Dompdf.
- WhatsApp payment action endpoint.
- Invoice number support.
- Payment access controlled by subscription feature access.

### Reports and revenue

- Reports dashboard for admin and owner roles.
- Revenue dashboard for admin and owner roles.
- Separate subscription entitlements for reports and analytics.

### Subscriptions and feature entitlements

- Subscription plans.
- Plan limits.
- Trial columns and trial-state handling.
- Subscription access middleware.
- Per-feature access checks such as reports, analytics, attendance, workout plans, and basic payments.
- Resource limits for members and trainers.
- Subscription expired and upgrade pages.
- Subscription access service for centralized business rules.

### Demo mode

- Demo login entry point.
- Owner, trainer, and member demo login flows.
- Demo-mode middleware on authenticated routes.
- Demo-mode UI alert component.
- Read-only or restricted behavior intended for product demonstrations.

### Notifications and activity tracking

The data model and migration set include:

- Notifications.
- Notification logs.
- Notification templates.
- Activity logs.
- Feature usage tracking.

The repository includes the architecture for these capabilities; individual notification delivery providers are configured through Laravel's normal service configuration.

## Main route groups

### Public

```text
GET /
```

Displays the public landing page.

### Authenticated dashboard

```text
GET /dashboard
```

Protected by authentication, demo-mode handling, and subscription access checks.

### Platform

```text
GET  /platform/register
POST /platform/register
GET  /platform/choose-subscription
POST /platform/choose-subscription
GET  /platform/onboarding/complete
GET  /platform/demo-login
GET|POST /platform/demo-login/owner
GET|POST /platform/demo-login/trainer
GET|POST /platform/demo-login/member
GET  /platform/dashboard
POST /platform/gyms/{gym}/launch
```

### Super administrator

```text
Resource routes: /gyms
Resource routes: /owners
GET /admin
GET /admin/dashboard
```

### Gym administration

```text
Resource routes: /trainers
Resource routes: /memberships
Resource routes: /payments
GET /payments/{id}/pdf
GET /payments/{id}/whatsapp
GET /payments/{id}/receipt
```

### Members, attendance, and workouts

```text
Resource routes: /members
Resource routes: /attendances
GET|POST /workout-plans
GET|PUT|PATCH|DELETE /workout-plans/{id}
```

The exact route middleware determines which roles and subscription entitlements can access each operation.

## Data model

The primary models found in the repository are:

| Model | Responsibility |
|---|---|
| `User` | Authenticated platform, gym, trainer, owner, admin, and member identities |
| `Gym` | Primary tenant |
| `Branch` | Gym branch/location |
| `GymSetting` | Tenant-specific settings |
| `Member` | Gym member records and membership-related information |
| `Trainer` | Trainer records and user associations |
| `Membership` | Member membership information |
| `Attendance` | Member attendance records |
| `Payment` | Payment and invoice information |
| `WorkoutPlan` | Workout plans assigned to members |
| `Subscription` | Tenant/platform subscription state |
| `SubscriptionPlan` | Available SaaS plans and limits |
| `TenantFeature` | Feature entitlements for tenants |
| `FeatureUsage` | Usage tracking against plan limits |
| `Notification` | User notifications |
| `NotificationLog` | Notification delivery/history records |
| `NotificationTemplate` | Reusable notification templates |
| `ActivityLog` | Audit/activity history |

The migrations add UUID columns, tenant indexes, refined foreign keys, branches, settings, activity logging, notification tables, SaaS subscription tables, plan limits, and trial support on top of the Laravel base schema.

## Configuration and environment

Important `.env` values include:

```dotenv
APP_NAME=Laravel
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=sqlite
SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
FILESYSTEM_DISK=local
MAIL_MAILER=log
BROADCAST_CONNECTION=log
```

The repository's example environment is configured for local development. Production deployments should use a generated application key, `APP_DEBUG=false`, HTTPS, secure database credentials, a production mail provider, a persistent queue worker, and an appropriate cache/session backend.

## Local setup

### Requirements

- PHP 8.2 or newer.
- Composer.
- Node.js and npm.
- SQLite for the default local setup, or another Laravel-supported database.
- A web server or PHP's local development server.

### Automated setup

The Composer setup script performs the main bootstrap steps:

```bash
composer run setup
```

It installs PHP dependencies, creates `.env` if needed, generates an application key, runs migrations, installs npm dependencies, and builds frontend assets.

### Manual setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

For active frontend development:

```bash
npm run dev
```

The Composer development script can run the web server, queue listener, log viewer, and Vite concurrently:

```bash
composer run dev
```

## Testing

Run the configured suite with:

```bash
composer test
```

or:

```bash
php artisan test
```

Tests use an in-memory SQLite database and array/synchronous test services where appropriate. The feature suite covers authentication, registration, profile operations, platform onboarding, demo mode, subscription access, and plan-selection flows.

## Security and reliability notes

Positive implementation characteristics:

- Route middleware provides layered authentication, role, tenant, demo, expiry, and subscription checks.
- Policies exist for major domain resources.
- Laravel's framework protections cover CSRF handling, session management, validation patterns, password hashing, and signed framework features.
- Tenant scopes and tenant middleware are explicitly represented in the codebase.
- Payment receipt generation is separated into Blade views suitable for HTML and PDF output.
- Automated feature tests cover important onboarding and subscription paths.

Recommended production checks:

- Set `APP_DEBUG=false` and use a strong generated `APP_KEY`.
- Verify every tenant-owned model uses the correct tenant scope and authorization policy.
- Configure secure, HTTP-only, same-site session cookies and HTTPS.
- Use a production database and review all migration indexes and foreign keys.
- Run queue workers continuously for database-backed queued work.
- Configure real mail, storage, and notification providers where required.
- Protect demo accounts and ensure demo mode cannot mutate production data.
- Review payment and WhatsApp endpoints for authorization, rate limiting, and sensitive-data exposure.
- Add operational monitoring for failed queues, notification delivery, and subscription enforcement.
- Keep secrets out of source control and use deployment-specific environment variables.

## Project status and repository notes

- The repository is a Laravel application with a substantial gym-management and SaaS feature set.
- The checked-out branch is `nak2`.
- The top-level `README.md` is still the standard Laravel starter README and does not describe the MultiGym product in detail.
- `route-list.json` is present as a generated route reference.
- The project includes `composer.lock` and `package-lock.json` for dependency reproducibility.
- No separate deployment manifest or container configuration was found in the inspected repository tree.
- A license field of `MIT` is declared in `composer.json`; confirm whether that reflects the intended license for the complete application before distributing it.

