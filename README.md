# Fridge Connect — Community Fridge Coordination Tool

A web app built for mutual-aid community fridge networks like [Funky Town Fridge](https://www.instagram.com/funkytownfridge/) (Fort Worth, TX). Replaces Instagram DMs and spreadsheets with a single live system for tracking fridge status, volunteer tasks, and donation pickups.

## What it does

- **Live fridge-status board** — every fridge shows its current state (stocked / low / empty / needs cleaning / out of order) and how long since it was last checked
- **Claimable volunteer tasks** — open jobs (restock, clean, repair) are posted and claimed so the load is visible and shared
- **Donation pickup coordination** — donors offer food, volunteers claim the pickup and deliver it to a named fridge

## Stack

PHP 8.2+ · CodeIgniter 4 · MySQL · Tailwind CSS · CodeIgniter Shield (auth)

## Local setup

```bash
cp env .env
# Edit .env: set CI_ENVIRONMENT, app.baseURL, and database credentials
php spark serve
```

Requires PHP 8.2+, Composer, and MySQL.

## Project context

Built to demonstrate the coordination workflow for a multi-fridge mutual-aid network. Demoed with realistic seed data — no live users required. See `PROJECT.md` for full context and `ImplementationPlan.md` for the build plan.
