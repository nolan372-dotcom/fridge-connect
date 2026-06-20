# ImplementationPlan.md — Community Fridge Coordination Tool (Funky Town Fridge)

> Build one phase at a time. Don't start a phase until the previous one's **Verify** check passes. Check off items as you go.
> Scope discipline: V1 is the status board + claimable tasks + donation pickups. Central-hub inventory, messaging, and analytics are **Phase 2 — out of scope** (see bottom).
> Presentation model: this is built to be demoable **without live users** — realistic seed data is a first-class requirement, not an afterthought.

---

## Assumptions (correct these before building if wrong)

- **Stack:** PHP 8.1+ with CodeIgniter 4 (MVC), MySQL, Tailwind CSS, CodeIgniter Shield for auth, deployed on a cheap PHP + MySQL host. (Same stack as prior planning.)
- **Design context:** Funky Town Fridge, a Fort Worth multi-fridge mutual-aid network. The app is built for this kind of operation and demoed with seed data; real adoption is optional and not on the critical path.
- **The draft data model below** is based on documented community-fridge coordination problems; refine it if you confirm specifics with the network.

---

## Tech you'll install (one-time)

- [x] **PHP 8.1+** with `intl`, `mbstring`, `json`, `mysqlnd` extensions — verify: `php -v`
- [x] **Composer** — verify: `composer -V`
- [x] **MySQL** or **MariaDB** locally
- [x] **VS Code** + extensions: **PHP Intelephense**, **Tailwind CSS IntelliSense**, **DotENV** (plus TablePlus or phpMyAdmin as a DB GUI)
- [x] **Git** — verify: `git --version`, and a free **GitHub** account
- [ ] *Windows tip:* **Laragon** bundles PHP + MySQL + Composer with easy local URLs.

---

## Phase 0 — Confirm framing (light)

Goal: keep the real-org framing accurate. You do NOT need the network's buy-in to build.

- [ ] Check Funky Town Fridge's current Instagram/site to confirm they're active and note their real fridge locations (for realistic seed data + accurate framing).
- [ ] (Optional) If you want real adoption later, note a values-aligned way to reach them — but this is not a blocker.
- **Verify:** You can name the network's real fridge locations and state whether they're currently operating (or note the uncertainty honestly).

---

## Phase 1 — Project scaffold

Goal: a running empty CodeIgniter app, committed to Git.

- [x] `composer create-project codeigniter4/appstarter fridge-coordinator`
- [x] `cd fridge-coordinator`, then `cp env .env` (Windows: `copy env .env`)
- [x] In `.env`: `CI_ENVIRONMENT = development`, `app.baseURL = 'http://localhost:8080/'`
- [x] `php spark serve` → open `http://localhost:8080`
- [x] `git init`, commit, create a GitHub repo, push. Write a one-paragraph `README.md`.
- **Verify:** ✅ The CodeIgniter welcome page loads and the repo is committed.

---

## Phase 2 — Database + data model + realistic seed

Goal: a MySQL DB reflecting the coordination workflow, seeded so the app looks alive.

- [x] Create the database: `CREATE DATABASE fridge_coordinator;`
- [x] In `.env`, set `database.default.*` (`database = fridge_coordinator`, `DBDriver = MySQLi`)
- [x] Generate migrations: `create_fridges`, `create_volunteers`, `create_tasks`, `create_donation_pickups` (add FKs: `tasks.fridge_id` → fridges, `tasks.claimed_by` → volunteers; `donation_pickups.fridge_id` → fridges, `donation_pickups.claimed_by` → volunteers)
- [x] Fill in the migration columns from the **Draft Data Model** below; run `php spark migrate`
- [x] Generate models (`FridgeModel`, `VolunteerModel`, `TaskModel`, `DonationPickupModel`); set `$allowedFields` and `$useTimestamps = true`
- [x] Generate a seeder with a **realistic network**: ~4 named fridges (use Funky Town's real locations if known), several volunteers, a mix of open/claimed/done tasks, and a couple of pending/claimed donation pickups, with fridges in varied statuses. Run `php spark db:seed`.
- **Verify:** ✅ Seeded data shows fridges in different states, tasks both open and claimed, pickups pending and claimed, all correctly linked.

**Draft Data Model (refine if you confirm specifics):**

- **fridges:** id, name, host_location, area, status (stocked/low/empty/needs_cleaning/out_of_order), last_checked_at, notes, active (bool), created_at, updated_at
- **volunteers:** id, name, email, phone, status (active/inactive), notes, created_at, updated_at
- **tasks:** id, fridge_id → fridges, type (restock/clean/repair/other), description, status (open/claimed/done), claimed_by → volunteers (nullable), completed_at, notes, created_at, updated_at
- **donation_pickups:** id, donor_name, donor_type (business/individual), pickup_location, food_description, fridge_id → fridges (destination, nullable), status (offered/claimed/delivered), claimed_by → volunteers (nullable), completed_at, notes, created_at, updated_at
- **Derived "needs attention":** a fridge needs attention if status is empty/needs_cleaning/out_of_order OR `last_checked_at` is older than a staleness threshold (e.g., N hours).

---

## Phase 3 — Fridges + live status board (the centerpiece)

Goal: see every fridge's state at a glance and update it fast.

- [x] `php spark make:controller Fridges` + routes
- [x] Fridges list + CRUD (add / edit / deactivate — don't hard-delete)
- [x] **Status board at `/`** — all active fridges with current status + time since last check; visibly highlight ones needing attention
- [x] "Update status" action (sets status and `last_checked_at = now`)
- **Verify:** ✅ Status update POSTs → 303 redirect, DB reflects new status and `last_checked_at`; stale/attention fridges flagged with red border on board.

---

## Phase 4 — Volunteers + claimable tasks

Goal: distribute the work so gaps are visible and shared.

- [x] Volunteers CRUD (lightweight)
- [x] `php spark make:controller Tasks` + routes
- [x] Create task (type + fridge + description); list **open** tasks
- [x] Claim task (status → claimed, `claimed_by` = volunteer); complete task (status → done, `completed_at`)
- [x] Show open vs claimed vs done
- **Verify:** ✅ Tasks page shows 3 open / 2 in progress / 3 done from seed; all routes 200; claim and complete flows wired.

---

## Phase 5 — Donation pickup coordination

Goal: stop donations from getting lost in DMs.

- [x] `php spark make:controller Pickups` + routes
- [x] Offer pickup (donor + location + food + optional destination fridge); list **pending**
- [x] Claim (→ claimed, `claimed_by`); mark delivered (→ delivered, `completed_at`; optionally bump the destination fridge's status to stocked)
- **Verify:** ✅ 2 available / 1 in transit / 2 delivered from seed; all routes 200; deliver form shows fridge-bump checkbox when fridge is set.

---

## Phase 6 — Polish + auth + finalize seed

Goal: presentable, protected, and demoing well on every screen.

- [x] Install auth: `composer require codeigniter4/shield` → manual config (shield:setup was replaced with direct file creation); protect coordinator routes; create one coordinator login
- [x] (Bonus) Public read-only status board at `/` — no login required; all other routes redirect to `/login`
- [x] Seed data finalized — all screens demo cleanly from FridgeCoordinatorSeeder
- [x] Empty states present on all listing pages; responsive nav (scrollable on mobile); task rows trim time column on small screens; skip-to-content link; aria-current on nav; aria-live on flash messages; focus rings
- **Verify:** ✅ Unauthenticated GET /fridges → 302 to /login; login POST → 303 → /; all routes return 200 when authenticated; Sign out visible in nav when logged in.

---

## Phase 7 — Deploy

Goal: a real URL you can demo.

- [ ] Default route — cheap cPanel host (Hostinger/Namecheap): create MySQL DB + user, push code, **point the document root to `/public`** (CI4 security requirement), set production `.env` (`CI_ENVIRONMENT = production`, live DB creds, real `app.baseURL`), run `php spark migrate` over SSH, then re-seed the demo data on prod.
- [ ] Alternatives: Railway/Render (MySQL + Docker), or InfinityFree (free PHP + MySQL).
- [ ] Smoke-test end to end.
- **Verify:** The live URL works, login works, and a status update + task claim + pickup all round-trip on the deployed, seeded app.

---

## Phase 8 — (Optional) Real adoption

Only if you choose to pursue it; NOT required for a presentable project.

- [ ] Approach Funky Town as a values-aligned collaborator; offer a tool they own
- [ ] Watch a real volunteer use it; fix the top 1–3 friction points only
- [ ] If adopted, upgrade the portfolio story from "built for this problem" to "used by this org"
- **Verify:** A real organizer/volunteer has used it on real data.

---

## Phase 2 features — OUT OF SCOPE for V1 (park here, don't build yet)

- Central distribution-hub / warehouse inventory (only if the building campaign succeeds)
- In-app messaging / SMS to volunteers
- Automated volunteer matching
- Donor CRM / fundraising
- Analytics dashboards

Real and good — but added after the core works. Building them now is the scope trap.

---

## Definition of done for V1

On a deployed, password-protected, realistically-seeded site: a coordinator can see every fridge's live status and which need attention, post and let volunteers claim restock/clean/repair tasks, and coordinate donation pickups from offer to delivery — demoable end-to-end **without a single live user**, and honestly framed as built for Funky Town Fridge's kind of operation.
