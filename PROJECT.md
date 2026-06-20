# PROJECT.md — Community Fridge Coordination Tool

*A web app that helps a mutual-aid community fridge network keep its fridges stocked by coordinating fridge status, volunteer tasks, and food donation pickups in one shared place. Built for the kind of operation Funky Town Fridge (Fort Worth, TX) runs.*

---

## At a glance

- **What:** Replaces the Instagram-DMs-and-spreadsheets coordination behind a network of free community fridges with a single live system.
- **For (design context):** Funky Town Fridge — a Fort Worth mutual-aid network running free, 24/7 community fridges across multiple locations.
- **Stack:** PHP 8.1+ · CodeIgniter 4 (MVC) · MySQL · Tailwind CSS · CodeIgniter Shield (auth) · deployed live, seeded with realistic demo data.
- **Status:** A working, demoable build presented with realistic seed data; **not** claimed to be in live use (see Status & open questions).

---

## The problem

Community fridges — free, public "take what you need, leave what you can" refrigerators — are run by volunteer mutual-aid groups with no central office and no budget for software. A network of several fridges has to be kept stocked, clean, and working, and food donations have to be picked up and delivered, all coordinated by hand. Today that happens across Instagram DMs, group chats, and Google Sheets. The documented failures:

- **Fridges sit empty because no one knew.** There's no shared view of which fridge needs restocking right now.
- **Coordination collapses onto one or two people.** When the labor isn't distributed and visible, it falls on a single organizer until they burn out — the most-cited reason these projects fail.
- **Donations fall through the cracks.** If no one is available to pick up a donation that day, it just doesn't get picked up.
- **Everything lives in one person's head and phone.** If a key volunteer steps away, the knowledge goes with them.

## Who it's for (design context)

Built around Funky Town Fridge, a Fort Worth mutual-aid network operating free 24/7 community fridges across multiple locations, with a campaign underway to open a central distribution hub. The same tool fits any small multi-fridge mutual-aid network. (See Status for honest notes on live usage.)

## What the app does (V1)

Three jobs, all aimed at making the fridges "speak" so coordination doesn't depend on one person:

1. **Live fridge-status board** — every fridge shows its current state (stocked / low / empty / needs cleaning / out of order) and how long since it was last checked. A volunteer updates it in a tap. Anyone can see at a glance which fridge needs attention now.
2. **Claimable volunteer tasks** — open jobs (restock fridge X, clean fridge Y, repair fridge Z) are posted and a volunteer claims one, so gaps are visible and the load is shared instead of silently dropped.
3. **Donation pickup coordination** — a business or neighbor offers food; a volunteer claims the pickup and delivers it to a named fridge. Replaces the DM scramble.

A simple public "where are the fridges / what they accept" view is an easy bonus.

## How it's built (technical notes)

A few notes on the approach, for anyone reading the code:

- **Data model** — fridges, volunteers, tasks, and donation pickups, with tasks and pickups linked to fridges (and optionally to the volunteer who claimed them) via foreign keys.
- **Status logic** — a fridge's "needs attention" state is derived from its status plus how stale the last check is, not just a stored flag; tasks and pickups move through simple open → claimed → done state machines.
- **Structure** — server-rendered MVC (CodeIgniter 4) with CRUD across the resources and form validation.
- **Auth** — coordinator login and access control via CodeIgniter Shield.
- **Deployment** — a standard PHP + MySQL host, with environment config kept out of version control and the document root scoped to the public folder.
- **Demo data** — seeded with a realistic multi-fridge network so every feature is visible without needing live users.

## The benefits

- **Less volunteer burnout** — the load is distributed and gaps are visible, attacking the #1 documented killer of these projects.
- **Fewer empty fridges** — "needs restock" is visible and claimable, so fridges sit empty less.
- **Reliable donations** — pickups are claimed and tracked instead of lost in DMs.
- **One source of truth** — coordination survives a volunteer stepping away, instead of living in one phone.
- **Organizer visibility** — status history ("this fridge runs empty every Thursday") informs operations and fundraising.

## What it deliberately does NOT do (scope guardrails)

V1 leaves these for later: a central distribution-hub / warehouse inventory (relevant only if the building campaign succeeds), in-app messaging/SMS, automated volunteer matching, donor CRM / fundraising, and analytics dashboards. Good ideas, but added after the core works. Building them now is the scope trap.

## Tech stack

PHP 8.1+ with CodeIgniter 4 (MVC), MySQL, Tailwind CSS, CodeIgniter Shield for login, deployed on inexpensive PHP + MySQL hosting. Full build plan in `ImplementationPlan.md`.

## Milestones & timeline

**Demoable MVP — target: Monday.** A working, deployed (or locally running) app seeded with a realistic multi-fridge network — status board, claimable tasks, and donation pickups all functioning. Entirely in the builder's control; needs no live users.

*Realistic-scope note:* prioritize the core (Phases 1–5: scaffold → database/seed → fridges + status board → tasks → donation pickups). Auth and deploy (Phases 6–7) come next if time allows; a locally running, seeded demo still tells the whole story.

**Real-world adoption — optional, after, on the network's terms.** Getting Funky Town (or a similar network) to actually use it is a bonus that upgrades the story from "built for this problem" to "used by this org." It is **not** required for the project to be presentable, and **not** on the critical path.

## Status & open questions

A working build presented with realistic seed data. **Honesty note:** the project is framed as built *for* the kind of operation Funky Town Fridge runs and is **not** claimed to be in live use unless/until the network actually adopts it — that line matters and should never be blurred in a portfolio or interview. Open items: confirm Funky Town's current activity (their Instagram is the live channel) so the framing stays accurate; if pursuing real adoption, approach as a values-aligned collaborator (mutual aid is "solidarity, not charity"), offering a tool they own.

## Future direction

- Central distribution-hub / inventory tracking if the building campaign succeeds (what's at the hub vs. each fridge).
- Multi-fridge analytics (restock frequency, chronically empty fridges).
- Public fridge directory and live status page for the community.
