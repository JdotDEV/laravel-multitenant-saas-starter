# Laravel Multi-Tenant SaaS Starter

A production-ready, API-first Laravel starter for building multi-tenant SaaS applications, designed around real startup architecture.

## Features

- **Authentication**: Stateless API auth using Laravel Sanctum (Register, Login, Logout, Me).
- **Multi-Tenancy**: Single-database, tenant-based isolation using `workspaces` and `workspace_user` pivot.
- **RBAC**: Workspace-scoped roles (Owner, Admin, Member) and permissions via Policies.
- **Subscriptions**: Database structure for Plans and Subscriptions with limits (JSON).
- **API-First**: Clean JSON responses, strict separation of concerns.

## Tech Stack

- **Framework**: Laravel 12
- **Database**: SQLite (default), MySQL compatible.
- **Auth**: Sanctum
- **Architecture**: Service-oriented, Actions, Enums.

## Setup

1. **Clone & Install**
   ```bash
   git clone <repo>
   cd laravel-multitenant-saas-starter
   composer install
   ```

2. **Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   touch database/database.sqlite
   ```

3. **Migrate & Seed**
   ```bash
   php artisan migrate
   php artisan db:seed --class=PlanSeeder
   ```

4. **Serve**
   ```bash
   php artisan serve
   ```

## API Documentation

### Auth
- `POST /api/v1/auth/register`
- `POST /api/v1/auth/login`
- `GET /api/v1/auth/me`

### Workspaces
- `GET /api/v1/workspaces` (List my workspaces)
- `POST /api/v1/workspaces` (Create workspace)
- `POST /api/v1/workspaces/{id}/switch` (Switch context)
- `POST /api/v1/workspaces/{id}/invite` (Invite user)

## Architecture

- **Models**: User, Workspace, Plan, Subscription.
- **Enums**: WorkspaceRole (Owner, Admin, Member).
- **Policies**: WorkspacePolicy for RBAC checks.

## License

MIT
