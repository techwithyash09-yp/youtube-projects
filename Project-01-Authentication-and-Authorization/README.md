# Role Permission — Laravel 12 + Spatie + MySQL (XAMPP)

Only these parts exist: **Register · Login · Dashboard · Logout · Roles · Permissions**
(plus a *User roles* page: add a user with a chosen role, and change any user's role).

---

## 1. Run it on XAMPP (Windows)

You need **XAMPP with PHP 8.2 or newer** and Apache + MySQL started in the XAMPP control panel.

1. Open phpMyAdmin (`http://localhost/phpmyadmin`) and create an empty database named **`role_permissions`**
   (collation `utf8mb4_unicode_ci`).
2. Open a terminal in the project folder. If `php` is not recognised, use the full path
   `C:\xampp\php\php.exe` instead of `php`.
3. Run:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

4. Open **http://localhost:8000**

The `.env` file is already set for XAMPP (`root` user, empty password, host `127.0.0.1`, port `3306`).
If your MySQL has a password, edit `DB_PASSWORD` in `.env`.

> `vendor/` is included, so `composer install` is not needed. No Node / npm either: the design is
> plain CSS in `public/css/ui.css`.

### Demo accounts (password for all: `password`)

| Role        | Email                     | What they can do                                      |
|-------------|---------------------------|-------------------------------------------------------|
| Super Admin | superadmin@example.com    | Everything (bypasses every check)                     |
| Admin       | admin@example.com         | All 11 permissions                                    |
| Manager     | manager@example.com       | Only *view* roles / permissions / users               |
| User        | user@example.com          | Dashboard only (no permissions)                       |

Plus 8 more dummy users. On the login page, click a demo chip to fill the form.

To reset everything: `php artisan migrate:fresh --seed`

---

## 2. Authentication = "Who are you?"

| Step | Where | What happens |
|------|-------|--------------|
| Register | `RegisteredUserController@store` | Validates the form → creates the user (password stored as a **bcrypt hash**) → gives the default role **User** → logs the user in. |
| Login | `AuthenticatedSessionController@store` + `LoginRequest` | `Auth::attempt()` finds the user by e-mail and compares the password with the stored hash. On success the user id is saved in the **session** (table `sessions`). The session id is regenerated (blocks session-fixation). Five wrong tries lock that e-mail+IP for a while. |
| Stay logged in | Cookie → session | Each request sends the session cookie; Laravel reads the user id from the session and loads the user. |
| `auth` middleware | `routes/web.php` | Every page except login/register sits inside `Route::middleware('auth')`. A guest is redirected to `/login`. |
| `guest` middleware | `routes/auth.php` | A logged-in user opening `/login` is sent to `/dashboard`. |
| Logout | `AuthenticatedSessionController@destroy` | `POST /logout` (CSRF protected) → forgets the user → invalidates the session → new CSRF token. |

## 3. Authorization = "Are you allowed?"

Being logged in is **not** enough to open Roles / Permissions. Those pages check a permission.

```
Permission  = one action            "view roles", "edit roles" ...
Role        = a bundle of permissions   Manager = view roles + view permissions + view users
User        = has one or more roles
```

Tables (created by Spatie's migration): `permissions`, `roles`, `role_has_permissions`
(role ↔ permission) and `model_has_roles` (user ↔ role).

**What happens on `GET /roles`:**

1. `auth` middleware → logged in? If not → `/login`.
2. `permission:view roles` middleware (route in `routes/web.php`) → does this user have *view roles*
   through any of their roles? If not → **403 page**.
3. The controller runs and the view is rendered.
4. Inside views, `@can('create roles') ... @endcan` hides buttons and menu links the user may not use.
   (Hiding is only for looks. The real protection is the route middleware in step 2.)

**Super Admin** — `AppServiceProvider::boot()` has a `Gate::before(...)` rule that says
"if the user has the *Super Admin* role, allow everything". Everybody else is checked normally.

**Safety rules built in**
- Built-in permissions/roles (listed in `app/Support/Access.php`) cannot be renamed or deleted.
- The *Super Admin* role is locked.
- A role that still has users cannot be deleted.
- You cannot change your own roles; only a Super Admin can give or edit the Super Admin role.

---

## 4. Where things are

```
app/Support/Access.php                  built-in roles & permissions (one source of truth)
app/Providers/AppServiceProvider.php    Super Admin Gate::before
app/Http/Controllers/Auth/              login, register, logout
app/Http/Controllers/RoleController.php, PermissionController.php, UserRoleController.php
app/Http/Controllers/DashboardController.php
routes/web.php, routes/auth.php         all routes + their middleware
database/seeders/                       RolesAndPermissionsSeeder, UserSeeder (dummy data)
resources/views/                        Blade pages (components/layouts = page frames)
public/css/ui.css, public/js/app.js     design + small helpers
tests/Feature/                          login/register + permission tests
```

## 5. Add your own permission (example)

1. Log in as Admin → **Permissions → New permission** → `publish posts`.
2. **Roles → Edit** a role → tick it.
3. In code, protect a route: `->middleware('permission:publish posts')`
   or hide a button: `@can('publish posts') ... @endcan`.

## 6. Troubleshooting

| Problem | Fix |
|---------|-----|
| `SQLSTATE[HY000] [1049] Unknown database` | Create the `role_permissions` database (step 1). |
| `Connection refused` | Start **MySQL** in the XAMPP panel. |
| `php` not recognised | Use `C:\xampp\php\php.exe artisan ...` |
| Permission changes not showing | `php artisan cache:clear` |
| Want to run tests | `php artisan test` |
