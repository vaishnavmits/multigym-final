# MultiGym Interview Preparation Guide

A practical guide to understanding the codebase and explaining the project in an interview. It is based on the current repository implementation; use it alongside `PROJECT_DETAILS.md` for a broader feature inventory.

## 1. Project in one minute

**MultiGym is a Laravel-based, multi-tenant gym-management application.** It gives gym owners and staff tools to manage members, trainers, memberships, attendance, workout plans, payments, receipts, and reports. The platform also models SaaS subscriptions: gyms can be associated with plans, and the application checks plan features and resource limits. Different user roles get different views and permissions.

The application is a **modular monolith**, not a separate SPA plus API or a set of microservices. Laravel handles routing, authentication, business logic, database access, and server-rendered Blade pages. Vite builds the frontend assets.

### Short interview pitch

> “I worked on/understand MultiGym, a gym-management SaaS built with Laravel. The platform supports multiple gyms, role-based dashboards, and everyday gym workflows such as member and trainer management, attendance, workout plans, and payments. A key design challenge is keeping each gym’s data separate while also enforcing subscription features and limits. The application uses Laravel routes, middleware, Eloquent models and policies, Blade views, and a relational database. I would highlight tenant isolation and subscription enforcement as the areas where correctness matters most.”

Personalize the first sentence to accurately describe **your own** contribution. The repository alone cannot establish which parts you personally implemented.

## 2. What problem it solves

A gym often needs separate systems or spreadsheets for membership records, attendance, trainer assignments, payment history, and reports. MultiGym brings these workflows together in one web application. The SaaS layer makes it possible for a platform operator to onboard multiple gyms and offer different plans, while each gym's users work within their assigned role and gym context.

The core product areas are:

- **Platform onboarding:** gym-owner registration, subscription selection, onboarding completion, platform dashboard, and demo-login entry points.
- **Gym operations:** members, trainers, memberships, attendance, and branches/settings.
- **Member services:** member dashboards, membership expiry handling, and access to assigned workout plans.
- **Billing and reporting:** gym payment records, receipts/PDFs, reports, revenue views, and subscription upgrades.
- **SaaS controls:** subscription status, feature entitlements, trials, and member/trainer/branch limits.

## 3. Technology stack

| Area | Technologies and role |
|---|---|
| Backend | PHP 8.2+ and Laravel 12 |
| Database | Laravel database layer and Eloquent ORM; SQLite is the local/test default in the checked-in configuration, with other Laravel-supported databases configurable |
| UI | Blade server-rendered templates, Tailwind CSS, Alpine.js, and Axios |
| Asset build | Vite 7, PostCSS, Tailwind CSS, and Autoprefixer |
| Authentication | Laravel Breeze-based authentication and profile flows |
| Authorization | Role middleware, Laravel policies, tenant scopes, and subscription middleware/services |
| Receipts | `barryvdh/laravel-dompdf` for PDF output |
| Tests | Pest 3 / PHPUnit; tests are configured to use in-memory SQLite |

Useful files: `composer.json`, `package.json`, `phpunit.xml`, `bootstrap/app.php`, and `vite.config.js`.

## 4. Architecture and request lifecycle

The main application flow is:

```text
Browser
  -> Laravel web route
  -> authentication / role / demo / subscription / expiry middleware
  -> controller or route closure
  -> Eloquent models, tenant behavior, and services
  -> Blade view (plus Vite-built CSS/JavaScript)
  -> HTML response or generated PDF
```

This arrangement keeps backend responsibilities in Laravel while still allowing lightweight browser-side interactions with Alpine.js. Controllers process requests and coordinate models/services; Blade templates render the pages. There is no separate frontend application in the repository.

### Where to look in the repository

| Path | What to inspect |
|---|---|
| `routes/web.php` | Main landing, dashboard, role-protected gym operations, reports, payments, and workout-plan routes |
| `routes/platform.php` | Gym-owner onboarding, subscription choice, demo login, and platform dashboard routes |
| `routes/auth.php` | Authentication routes |
| `app/Http/Controllers/` | Request handling for dashboards, members, trainers, memberships, attendance, payments, reports, revenue, and workouts |
| `app/Http/Middleware/` | Role, demo, expiry, subscription access/limit, and trial checks |
| `app/SaaS/Tenant/` | Tenant trait, global scope, tenant resolver, and tenant middleware |
| `app/Services/SubscriptionAccessService.php` | Shared subscription, feature-access, and plan-limit rules |
| `app/Models/` | Eloquent entities and relationships |
| `app/Policies/` | Resource-level authorization rules |
| `database/migrations/` | Schema history, relationships, indexes, and SaaS additions |
| `resources/views/` | Blade pages and reusable UI components |
| `tests/Feature/` and `tests/Unit/` | Automated behavior coverage |

## 5. Roles and access control

The codebase uses role-aware route groups and policies. Common roles are:

- **`super_admin`**: platform-level administration, including gym and owner management.
- **`admin`**: gym operations and reporting routes as permitted by the application.
- **`owner`**: gym operations, reports, and revenue views.
- **`trainer`**: member/workout-plan workflows and trainer dashboard.
- **`member`**: member dashboard and view access to workout plans.

Authentication answers “who is signed in?” Role middleware answers “which broad category of user may enter this route?” Policies are intended to answer whether that user may perform an action on a particular model/resource. Subscription middleware adds a separate product-entitlement check. These are complementary checks, not substitutes for one another.

Examples visible in `routes/web.php` include:

- `/gyms` and `/owners` resource routes restricted to `super_admin`.
- Member and attendance resource routes protected by role, demo, subscription, and relevant plan-limit/feature middleware.
- Workout-plan creation and editing routes for staff roles, with index/show routes that also allow members.
- Member dashboard routes that apply the member-expiry check.
- Reports and revenue endpoints that check the corresponding plan features.

## 6. Multi-tenancy: how to explain it

A **gym is the tenant**. Gym-owned records are associated with a `gym_id`. The `HasTenant` trait provides tenant-aware Eloquent behavior:

1. It adds a `TenantScope` global scope to models using the trait when their table has a `gym_id` column.
2. The scope filters ordinary queries to the current gym context; demo-mode sessions are limited to the seeded demo gym.
3. On creation, the trait fills `gym_id` from `current_gym_id()` when it is not already set.
4. It provides the `gym()` relationship and a `forTenant` query scope.

`GymResolver` and the tenant helper/middleware files provide the surrounding tenant-context machinery. The alias `ensure.gym` is registered in `bootstrap/app.php`. Check the current model trait usage and actual route middleware before describing a particular endpoint as tenant-protected; tenant safety depends on consistent scope use, authorization, and tests for cross-gym access.

### Why tenant isolation matters

Without a tenant filter, a valid user could potentially read or change another gym's records. A good explanation is that tenant isolation needs defense in depth: tenant-scoped queries, authorization policies, validated relationships, and tests that attempt cross-tenant access. Global scopes are convenient defaults, but privileged roles and intentionally unscoped queries need special attention.

### Example interview answer

> “We model each gym as a tenant and associate gym data with `gym_id`. The tenant trait applies an Eloquent global scope and can populate that key when creating records, so normal model queries use the current gym context. I would still test access with two gyms and different roles, because a global scope is only one part of authorization and code can deliberately bypass it.”

## 7. Subscriptions and plan entitlements

`SubscriptionAccessService` centralizes key subscription decisions. It resolves the signed-in user's gym, the latest subscription for that gym, and the associated plan. The service answers questions such as:

- Is there an active subscription or trial?
- Has the subscription expired or been cancelled?
- Does the plan include a requested feature?
- Can the gym create another member, trainer, or branch under its configured limit?
- How many resources remain under a limit?

Middleware uses these decisions to protect routes or resource creation. The service also exposes subscription context for UI use. Platform administrators receive special handling, and the Enterprise plan is treated as having all feature entitlements in the current service implementation.

### Why this design is useful

Keeping plan logic in a service reduces the risk of every controller implementing a different interpretation of subscription status or plan limits. Middleware provides a reusable enforcement point, while controllers remain focused on their request workflow.

## 8. Typical user and data flows

### Gym-owner onboarding

1. A visitor opens the platform registration form.
2. The registration route submits owner/gym details.
3. The owner chooses a subscription plan.
4. The onboarding completion route finalizes the flow.
5. The owner can access the platform dashboard and launch the gym.

The current routes live in `routes/platform.php`; implementation is under `app/Http/Controllers/Platform/`.

### Member management

1. A staff user enters the member workflow.
2. Authentication and role middleware determine whether the user may reach the route.
3. Subscription-limit middleware checks whether the plan permits another member.
4. The controller validates input and uses Eloquent to create/update the record.
5. Tenant-aware model behavior associates and scopes records to the current gym.
6. A Blade view shows the result.

For member accounts, expiry middleware can redirect an expired member to the expired-membership flow. Verify exact validation and model behavior in the relevant controller/model before citing implementation specifics.

### Payment and receipt

The payment routes support the payment resource plus receipt, PDF, and WhatsApp-related actions. Payment routes are role-protected, demo-mode-aware, and associated with the `basic_payments` entitlement. A payment receipt can be rendered as a normal page or used for PDF generation through the Dompdf integration.

### Workout plans

Staff roles can create and manage plans when the plan feature is available. Members can reach plan listing/detail routes, while the controller is responsible for returning only plans appropriate to the member. This is a useful example to discuss the difference between route-level access and record-level scoping.

## 9. Data model overview

The main domain concepts include:

- **User**: account identity and role.
- **Gym**: tenant and core business account.
- **Branch / GymSetting**: gym locations and configuration.
- **Member / Trainer**: people receiving or delivering gym services.
- **Membership**: membership information and expiry-related state.
- **Attendance**: member attendance records.
- **WorkoutPlan**: workout instructions associated with members/trainers.
- **Payment**: payment/invoice information and receipts.
- **Subscription / SubscriptionPlan**: a gym's plan and its state/features/limits.
- **FeatureUsage / TenantFeature**: usage and feature-entitlement data.
- **Notification / NotificationLog / NotificationTemplate**: notification data and history.
- **ActivityLog**: activity/audit history.

Migrations are the source of truth for actual columns and constraints. Use `database/migrations/` and model relationships if an interviewer asks for precise schema details rather than assuming every listed concept has identical lifecycle behavior.

## 10. Interview questions to rehearse

### “Why Laravel and a modular monolith?”

Laravel provides routing, middleware, validation, authentication, ORM relationships, migrations, queues, and testing in one framework. For a business application with related operational workflows, a modular monolith keeps deployment and local development simpler while allowing responsibilities to be organized into controllers, services, models, and policies. Separate services could be considered later if scale or ownership boundaries justify the operational cost.

### “How do you prevent one gym from seeing another gym’s data?”

Explain `gym_id`, `HasTenant`, and `TenantScope`, then describe the safeguards you would validate: authorization policies, current-tenant resolution, safe relation binding, and tests where a user from Gym A tries to access Gym B's records. Do not claim a scope alone makes every query safe.

### “How do you enforce subscription limits?”

Explain that `SubscriptionAccessService` resolves the current gym's subscription/plan and centralizes active/expired, feature, and limit decisions. Middleware applies those checks to routes or creation workflows. Mention testing at both boundaries: a plan that permits an action and one that denies it.

### “What is middleware doing here?”

Middleware runs before the controller and can reject a request based on authentication, role, demo mode, subscription entitlement/limits, trial state, or membership expiry. It is suited to checks shared by many routes; model-specific authorization still belongs in policies or equivalent resource checks.

### “How would you test the most important behavior?”

Use feature tests for request-level behavior: correct roles can reach a route, incorrect roles are denied, subscription states/limits are enforced, and records remain within the correct gym. Use unit tests for isolated service decisions where appropriate. The repository configures the test database as in-memory SQLite; run the suite with `composer test` or `php artisan test`.

### “What would you improve next?”

Pick a specific improvement you have validated in the code and frame it as a proposal, not as an existing feature. Strong options to investigate include cross-tenant access regression tests, consistent policy coverage, query/index performance for dashboards and reports, and clearer subscription lifecycle tests. Explain the problem, the smallest change, and how you would verify it.

## 11. Local setup and commands

Requirements: PHP 8.2+, Composer, Node.js/npm, and SQLite for the default configuration.

```bash
composer run setup
composer run dev
```

The setup script bootstraps dependencies, environment, key, database migrations, and frontend assets. The development script starts the configured local services. Alternatively, the documented manual flow is:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

For frontend asset development, use `npm run dev`. Run tests with:

```bash
composer test
# or
php artisan test
```

Never commit a real `.env` file or production credentials. `.env.example` contains configuration defaults for local development.

## 12. Honest discussion points and limitations

- **Describe the code, not just the intended architecture.** Before claiming a route uses a particular middleware or policy, check that route and controller.
- **Be precise about tenant isolation.** Confirm which models use the tenant trait and test behavior for multiple gyms, demo mode, and privileged roles.
- **Do not call it a microservice system or SPA.** The tracked repository is a Laravel modular monolith with Blade-rendered pages.
- **Do not claim payment processing if discussing payment records/receipts.** The visible feature set includes payment management and receipt flows; a third-party payment gateway integration should only be claimed if you verify one in the code.
- **Be clear about your personal contribution.** Repository files describe the project, not who authored each feature.
- **Treat production hardening separately from local setup.** Production requires secure environment values, HTTPS, a production database, configured mail/storage/queues, backups, and monitoring.

## 13. A simple revision plan

1. Read this guide and `PROJECT_DETAILS.md`.
2. Trace one complete flow in code, such as onboarding or member creation: route → middleware → controller → model/service → Blade view → tests.
3. Practice the one-minute pitch and tenant-isolation answer aloud.
4. Review the tests and choose one meaningful test to explain.
5. Be ready to describe your own contribution, one technical challenge, how you verified the result, and one improvement you would make next.

## 14. Key files to open during interview preparation

- `routes/web.php`
- `routes/platform.php`
- `bootstrap/app.php`
- `app/Services/SubscriptionAccessService.php`
- `app/SaaS/Tenant/Traits/HasTenant.php`
- `app/SaaS/Tenant/Scopes/TenantScope.php`
- `app/SaaS/Tenant/Services/GymResolver.php`
- `app/Http/Controllers/MemberController.php`
- `app/Http/Controllers/PaymentController.php`
- `app/Http/Controllers/WorkoutPlanController.php`
- `database/migrations/`
- `tests/Feature/`
