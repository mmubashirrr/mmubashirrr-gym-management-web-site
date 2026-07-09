# GymPro — Gym Management System

A PHP + MySQL app for running a gym's day-to-day admin: members, membership status, and payments — with separate admin and member logins and dashboards.

## Features

**Admin**
- Dashboard with total members, active members, total revenue, and the 5 most recent payments
- Add, edit, and delete members (deleting a member also deletes their login and payment history)
- Record payments and view full payment history across all members

**Member**
- Dashboard showing membership status, days remaining until expiry, and current plan (with warnings when expiring within 7 days or already expired)
- Profile page with personal details and membership info
- Personal payment history

**Shared**
- Public landing page (`index.php`) linking to sign-in
- Session-based auth with role-based redirects (`admin` → `admin/dashboard.php`, `member` → `member/dashboard.php`)
- Passwords hashed with `password_hash()` / verified with `password_verify()`

## Tech stack

- PHP (PDO, prepared statements throughout)
- MySQL / MariaDB
- Sessions for login state (`$_SESSION['user_id']`, `$_SESSION['role']`, `$_SESSION['name']`)

## Requirements

- PHP 7.4+ with the `pdo_mysql` extension enabled
- MySQL 5.7+ or MariaDB 10.3+
- Any local server stack: XAMPP, MAMP, WAMP, Laragon, or `php -S`

## Setup

1. **Clone the repo**
   ```bash
   git clone https://github.com/<your-username>/<your-repo>.git
   cd <your-repo>
   ```

2. **Create the database**
   ```bash
   mysql -u root -p < gym.sql
   ```
   This creates `gym_db`, all three tables, one admin account, and two sample members with payments.

3. **Check `config/database.php`**

   It's already set up for a local default install:
   ```php
   $host = '127.0.0.1';
   $db   = 'gym_db';
   $user = 'root';
   $pass = '';
   ```
   Update `$user` / `$pass` if your local MySQL needs credentials.

4. **Run the app**

   Point your server at the project root and visit `index.php`. Log in at `login.php` with:
   - Email: `admin@gym.com`
   - Password: `admin123`

   This works immediately — the password hash in `gym.sql` is already valid for `admin123`, so `update_pass.php` isn't required for setup. It's a leftover one-time script that resets the same password; see **Known issues** below.

## Project structure

```
.
├── index.php                  # Public landing page
├── login.php                   # Login form + role-based redirect
├── logout.php                  # Destroys session, redirects to login
├── update_pass.php             # Redundant password-reset script — delete this
├── config/
│   └── database.php            # PDO connection
├── admin/
│   ├── dashboard.php           # Stats: total/active members, revenue, recent payments
│   ├── members.php             # List, delete members
│   ├── add_member.php          # Create a user + member profile
│   ├── edit_member.php         # Update a member's details/status/plan
│   └── payments.php            # Record a payment, view full payment history
├── member/
│   ├── dashboard.php           # Membership status, days remaining, recent payments
│   ├── profile.php             # Personal details
│   └── payments.php            # Personal payment history
├── assets/
│   ├── css/style.css           # Site styling (not included in this upload)
│   └── images/                  # hero-gym, gallery-1..4, equipment-* (not included)
└── gym.sql                     # Database schema + sample data
```

## Database schema

| Table       | Key columns                                                                                   |
|-------------|------------------------------------------------------------------------------------------------|
| `users`     | `id` (PK), `name`, `email` (unique), `password` (hashed), `role` (`admin`/`member`)            |
| `members`   | `id` (PK), `user_id` (FK → users, cascades on delete), `phone`, `address`, `joining_date`, `membership_type`, `membership_expiry`, `status` |
| `payments`  | `id` (PK), `member_id` (FK → members, cascades on delete), `amount`, `payment_date`, `payment_method`, `remarks` |

`membership_type` is a free-text column (`Basic` / `Pro` / `Elite` are just the dropdown options in the UI, not a DB-level constraint) — extend it to a proper `membership_plans` table if you want the admin to manage plan names/prices instead of hard-coding them in `add_member.php` and `edit_member.php`.

## Known issues

- **`update_pass.php` should be deleted.** It resets `admin@gym.com`'s password to a hard-coded value with no authentication or CSRF check, and it's not needed for setup since `gym.sql` already ships a valid hash for `admin123`. Leaving it reachable on a live site is a standing way for anyone to reset the admin password.
- **No CSRF protection** on the member-delete form in `admin/members.php` or the add/edit/payment forms — low risk locally, worth adding (a per-session token) before any real deployment.
- **`index.php` has mixed slash styles** in image `src` paths — some use `assets\images\...` (Windows-style backslashes), others use `assets/images/...`. Backslashes won't resolve on Linux/Apache; make them all forward slashes.
- **`admin/dashboard.php` and `admin/payments.php`** surface raw `PDOException` messages (`$e->getMessage()`) directly in the page on error. Fine for local development, but swap these for a generic message before deploying anywhere public — full exception text can leak schema details.
- **`assets/css/style.css`** and all images referenced by `index.php`/the dashboards aren't in this repo yet — the app won't render correctly until those are added.

## License

Use this however you like — it's a learning project.
