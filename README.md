# Fridge Connect — Community Fridge Coordination Tool

A web app built for mutual-aid community fridge networks like [Funky Town Fridge](https://www.instagram.com/funkytownfridge/) (Fort Worth, TX). Replaces Instagram DMs and spreadsheets with a single live system for tracking fridge status, volunteer tasks, and donation pickups.

## What it does

- **Live fridge-status board** — every fridge shows its current state (stocked / low / empty / needs cleaning / out of order) and how long since it was last checked. Publicly visible without logging in.
- **Claimable volunteer tasks** — open jobs (restock, clean, repair) are posted and claimed so the load is visible and shared.
- **Donation pickup coordination** — donors offer food, volunteers claim the pickup and deliver it to a named fridge; delivery can automatically mark the fridge as stocked.

## Stack

PHP 8.1+ · CodeIgniter 4 · MySQL · Tailwind CSS (CDN) · CodeIgniter Shield (session auth)

---

## Local setup

### Prerequisites

| Tool | Version |
|------|---------|
| PHP | 8.1+ with `mysqlnd`, `mbstring`, `json`, `intl` extensions |
| Composer | 2.x |
| MySQL | 5.7+ or MariaDB 10.4+ |

### 1. Clone and install dependencies

```bash
git clone <repo-url> fridge-connect
cd fridge-connect
composer install
```

### 2. Configure environment

```bash
cp env .env
```

Open `.env` and set the following values:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = fridge_coordinator
database.default.username = your_db_user
database.default.password = your_db_password
database.default.DBDriver = MySQLi
database.default.port     = 3306
```

### 3. Create the database

```sql
CREATE DATABASE fridge_coordinator CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Run migrations

Run migrations for the app tables **and** for CodeIgniter Shield's auth tables (which live in a separate namespace):

```bash
php spark migrate --all
```

`--all` is required to include Shield's `users` / `auth_identities` tables alongside the app's own tables. Using plain `php spark migrate` will only run App namespace migrations and leave the auth tables missing.

### 5. Seed demo data

Two seeders are provided:

**`FridgeCoordinatorSeeder`** — populates fridges, volunteers, tasks, and donation pickups with realistic demo data so every screen shows something useful immediately.

**`CoordinatorSeeder`** — creates the coordinator login account.

Run both:

```bash
php spark db:seed FridgeCoordinatorSeeder
php spark db:seed CoordinatorSeeder
```

### 6. Start the development server

```bash
php spark serve
```

The app is now running at [http://localhost:8080](http://localhost:8080).

---

## Default coordinator account

| Field | Value |
|-------|-------|
| Email | `coordinator@fridgeconnect.local` |
| Password | `password` |

The status board at `/` is public. All other pages (fridges, volunteers, tasks, pickups) require this login. Change the password before any real deployment.

To create an additional coordinator, re-run the seeder with modified credentials or use Shield's CLI:

```bash
php spark shield:user add
```

---

## Resetting to a clean demo state

To wipe and re-seed from scratch:

```bash
php spark migrate:refresh --all
php spark db:seed FridgeCoordinatorSeeder
php spark db:seed CoordinatorSeeder
```

`migrate:refresh --all` rolls back all migrations (including Shield's) and re-runs them.

---

## Project context

Built to demonstrate the coordination workflow for a multi-fridge mutual-aid network. Every screen is demoed with realistic seed data — no live users required. See `PROJECT.md` for context and `ImplementationPlan.md` for the phased build plan.
