# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Stack

- **Backend:** Laravel 12 (PHP 8.4)
- **Frontend:** AdminLTE 3, Bootstrap 4, jQuery, Yajra DataTables, Select2, SweetAlert2
- **Database:** MySQL 8.0
- **Cache/Queue:** Redis
- **Dev environment:** Docker Compose

## Common Commands

All commands run inside Docker. Prefix with `docker-compose exec app` when using Docker.

```bash
# Start/stop containers
docker-compose up -d
docker-compose down

# Shell access
docker-compose exec app bash

# Run tests
docker-compose exec app php artisan test
# Or via composer script:
docker-compose exec app composer test

# Clear all caches
docker-compose exec app php artisan cache:clear && php artisan config:clear && php artisan route:clear && php artisan view:clear

# Fresh database with seed
docker-compose exec app php artisan migrate:fresh --seed

# Code style (Laravel Pint)
docker-compose exec app ./vendor/bin/pint
```

Local development without Docker:
```bash
composer dev   # Starts artisan serve, queue listener, pail log viewer, and vite concurrently
composer test  # Clears config cache then runs phpunit
```

App runs at **http://localhost:8001** | MySQL: `3308` | Redis: `6381`

## Architecture

### Request Flow
`Route → Controller → Service → Model`

Controllers are thin — they resolve the authenticated action, delegate to a Service, and return either a view or a `ResponseHelper` JSON response. All AJAX responses use `App\Helpers\ResponseHelper` (auto-loaded globally via `composer.json`).

### Permission System

Access control is menu-code-driven:

1. **`config/menu.php`** defines the sidebar structure. Each entry has a unique `code` string (e.g. `users`, `user_groups`).
2. **`group_menu_access` table** (model: `GroupMenuAccess`) links `group_id` + `menu_code` to four boolean columns: `can_create`, `can_read`, `can_update`, `can_delete`.
3. **`CheckMenuAccess` middleware** (alias: `check.menu`) enforces permissions per action. Controllers apply it in their constructor:
   ```php
   $this->middleware('check.menu:users,can_read')->only(['index', 'datatable', 'show']);
   $this->middleware('check.menu:users,can_create')->only(['create', 'store']);
   ```
4. **`MenuSeeder`** auto-reads all codes from `config/menu.php` and grants full CRUD to group_id 1 (Super Admin).

### Adding a New Module

1. Add entry to `config/menu.php` with a unique `code`.
2. Create `app/Services/YourService.php` with business logic.
3. Create `app/Http/Controllers/YourController.php` — apply `check.menu` middleware using the new `code`.
4. Add routes under `routes/web.php` inside the `auth` middleware group.
5. Create views under `resources/views/{module}/index.blade.php` and `form.blade.php`.
6. Run `php artisan db:seed --class=MenuSeeder` to grant Super Admin access to the new menu.

### Frontend Patterns

- All CRUD operations use AJAX modals — no full-page form submissions.
- DataTables server-side rendering via `datatable()` controller method + Yajra.
- SweetAlert2 for delete confirmations.
- Select2 for enhanced dropdowns.
- Assets served from `public/plugins/` (AdminLTE plugin files) and `public/css/`.
- Base layout: `resources/views/layout.blade.php`; dynamic sidebar: `resources/views/side_nav.blade.php`.

### Key Directories

```
app/
  Helpers/ResponseHelper.php   # Global JSON response helper (auto-loaded)
  Http/
    Controllers/
      Auth/LoginController.php
      System/UserController.php
      System/UserGroupController.php
    Middleware/CheckMenuAccess.php
  Models/
    User.php, UserGroup.php, GroupMenuAccess.php
  Services/
    UserService.php, UserGroupService.php
config/menu.php                # Menu definitions & permission codes
resources/views/
  layout.blade.php             # Master layout (AdminLTE)
  side_nav.blade.php           # Sidebar rendered from config/menu.php
  system/{user,user_group}/    # Module views
```
