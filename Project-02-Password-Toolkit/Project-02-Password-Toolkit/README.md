# Password Lab (Laravel): where does your password go?

A small Laravel project that follows the reel "Password hashing and salting" scene by scene.
Three servers save the same password in three different ways. You then "leak the database" and
play hacker.

| Server | How the password is saved | Where it lives in the code |
|--------|---------------------------|----------------------------|
| 1. Plain text | exactly as typed | `PasswordService::store()` mode `plain` |
| 2. Hash, no salt | SHA-256 | mode `sha` |
| 3. Salted bcrypt | Laravel `Hash` (bcrypt, random salt, slow) | mode `salted` |

> Server 1 is deliberately insecure, and Server 2 is a teaching example (SHA-256 is fast, so it is
> not suitable for passwords). Run this only on your own computer and never deploy it.
> I could not run PHP where this was generated, so please follow the quick check in section 3 before class.

## 1. Requirements
PHP 8.2+, Composer, a fresh Laravel 11 or newer project (SQLite default is fine).

## 2. Setup (about 5 minutes)
```bash
composer create-project laravel/laravel password-lab
cd password-lab
# Copy this folder's contents over the project (merge folders, overwrite files).
# Overwritten defaults: bootstrap/app.php, routes/web.php, database/seeders/DatabaseSeeder.php
# If your bootstrap/app.php is customized, only add the line:   api: __DIR__.'/../routes/api.php',
php artisan migrate --seed
php artisan serve
```
Open http://127.0.0.1:8000

This project creates its own three tables (`lab_plain_users`, `lab_sha_users`, `lab_salted_users`).
It does not touch Laravel's normal `users` table.

## 3. Quick check before class
```bash
php artisan route:list --path=api       # 6 routes: hash, reset, and register, login, leak, attack for each {mode}
curl -s -X POST http://127.0.0.1:8000/api/hash -H "Accept: application/json" \
  -H "Content-Type: application/json" -d '{"text":"password123"}'
```
You should see a 64-character `sha256` value. If the lane buttons show an error, run `php artisan migrate --seed`.

## 4. Demo users
| Name | Email | Password |
|------|-------|----------|
| Rahul | rahul@lab.test | 123456 |
| Aman | aman@lab.test | 123456 (same as Rahul on purpose) |
| Priya | priya@lab.test | qwerty123 |
| Neha | neha@lab.test | Gr33n-Mango#Sky2026 (strong) |

## 5. Scene-by-scene class plan (about 35 minutes)

| Reel scene | What to do in the lab | What to say |
|------------|-----------------------|-------------|
| 1. Hook | Show the three servers. Use **Register once, stored three ways** with a new user. | "Same password, three different things in the database." |
| 2. The wrong way | Server 1: **Leak the database**. | "Anyone who reads the database reads every password." |
| 3. Juice machine | **Hash machine**: type `password123`, then `password124`. Try to go backwards (you can't). | "Fruit in, juice out. Juice never becomes fruit again." |
| 4. How login works | Servers 2 and 3: **Log in**. Read the numbered steps. Then try a wrong password. | "The server hashes what you typed and compares it with the saved hash." |
| 5. The catch | Server 2: **Leak the database**. Rahul and Aman have identical hashes. Press **Hacker: crack passwords**. | "Equal password, equal hash. One list cracks everyone." |
| 6. Salt | Server 3: **Leak the database** (equal passwords, different hashes). Read the colored split: algorithm, salt, hash. Press **Hacker: crack passwords** and compare the operations and time with Server 2. | "Salt makes every hash different. The hacker must guess user by user, and each guess is slow." |
| 7. Recap | Show the checklist below. | "Hash is one way, salt is random extra text, use bcrypt or Argon2." |

### An honest point to tell students
Salt and bcrypt do **not** make weak passwords safe. In this lab Server 3 still finds `123456` and
`qwerty123`, because they are on the hacker's list. What changes is the cost: no ready-made table,
one user at a time, and every guess is slow. The strong password (Neha) survives on both servers.
That is why you also need strong passwords, login rate limits and 2FA.

## 6. Where to look in the code
| File | Teaches |
|------|---------|
| `app/Services/PasswordService.php` | The three ways of saving, and how each one is verified (short on purpose) |
| `app/Http/Controllers/Lab/PasswordLabController.php` | Register, login steps, leak, and the two attack methods |
| `config/passwordlab.php` | Demo users, the hacker's common-password list, bcrypt cost |
| `resources/views/password-lab.blade.php` | The classroom page |

## 7. Real-world checklist
- Never store plain passwords. Never invent your own hashing.
- In normal Laravel apps use `Hash::make()` and `Hash::check()` (or just the built-in auth). Salt is automatic.
- Use bcrypt or Argon2 (not SHA-256 or MD5) for passwords. Keep Laravel's default cost (12) or higher. The lab uses 10 only to keep the demo quick.
- Ask for long passwords and block the most common ones.
- Limit login attempts and add 2FA (see the OTP reels).
- Use `Hash::needsRehash()` to upgrade old hashes when users log in.

## 8. Exercises
1. Register the same password twice on Server 3. Are the two saved values equal?
2. Change `bcrypt_rounds` from 10 to 12 in `config/passwordlab.php`, reset, and run the attack again. What happens to the time?
3. Add 10 more passwords to the hacker's list. Which users fall on each server?
4. Add a rule that rejects passwords shorter than 10 characters in `register()`.
5. Add Laravel's `throttle` middleware to the login route. What does the hacker lose?
6. Why does Server 3 need no separate salt column?
7. Switch the `salted` mode to Argon2 (`Hash::driver('argon2id')`) and compare.

## 9. Troubleshooting
- **404 on `/api/...`:** `bootstrap/app.php` is missing the `api:` line.
- **"Server did not return JSON":** run `php artisan migrate --seed`.
- **Server 3 attack feels slow:** that is the point. Lower `bcrypt_rounds` if the class is waiting.
- **Class not found:** run `composer dump-autoload`.
