<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Fridge Connect') ?> — Fridge Connect</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <style>
        /* ── Design tokens ─────────────────────────────────── */
        :root {
            --c-bg:         oklch(1.000 0.000   0);
            --c-surface:    oklch(0.972 0.008 148);
            --c-surface-2:  oklch(0.948 0.012 148);
            --c-border:     oklch(0.912 0.014 148);
            --c-ink:        oklch(0.140 0.020 148);
            --c-muted:      oklch(0.500 0.020 148);
            --c-primary:       oklch(0.430 0.158 148);
            --c-primary-dk:    oklch(0.360 0.158 148);
            --c-primary-lt:    oklch(0.955 0.038 148);
            --c-input-border:  oklch(0.828 0.025 148); /* visibly darker than card borders */

            /* status badge: light bg, dark text */
            --bs-bg:  oklch(0.960 0.038 148); --bs-fg:  oklch(0.270 0.128 148);
            --bl-bg:  oklch(0.960 0.060  85); --bl-fg:  oklch(0.400 0.148  65);
            --be-bg:  oklch(0.958 0.050  22); --be-fg:  oklch(0.380 0.188  22);
            --bc-bg:  oklch(0.960 0.062  58); --bc-fg:  oklch(0.390 0.152  55);
            --bo-bg:  oklch(0.905 0.012   0); --bo-fg:  oklch(0.260 0.020   0); /* stronger out-of-order */

            /* urgency strip: dark bg, white text */
            --us-stocked:  oklch(0.270 0.128 148);
            --us-low:      oklch(0.400 0.148  65);
            --us-empty:    oklch(0.380 0.188  22);
            --us-clean:    oklch(0.390 0.152  55);
            --us-order:    oklch(0.220 0.018   0);
        }

        /* ── Reset & base ──────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-font-smoothing: antialiased; text-rendering: optimizeLegibility; }
        body { background: var(--c-bg); color: var(--c-ink); font-family: Inter, system-ui, sans-serif; }
        a { color: inherit; }
        button { font-family: inherit; cursor: pointer; }

        /* ── Navigation ─────────────────────────────────────── */
        .nav {
            background: var(--c-bg);
            border-bottom: 1px solid var(--c-border);
            position: sticky;
            top: 0;
            z-index: 40;
        }
        .nav__inner {
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 1.5rem;
            height: 3.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .nav__brand {
            font-size: 0.9375rem;
            font-weight: 800;
            color: var(--c-primary);
            text-decoration: none;
            letter-spacing: -0.025em;
        }
        .nav__links { display: flex; gap: 1.75rem; align-items: center; }
        .nav__link {
            font-size: 0.8125rem;
            font-weight: 500;
            color: var(--c-muted);
            text-decoration: none;
            letter-spacing: 0.005em;
            transition: color 120ms ease;
        }
        .nav__link:hover { color: var(--c-ink); }
        .nav__link--active { color: var(--c-ink); font-weight: 600; }
        .nav__link--signout { color: var(--c-muted); }

        /* ── Page shell ─────────────────────────────────────── */
        .page { max-width: 1080px; margin: 0 auto; padding: 2.5rem 1.5rem 6rem; }

        /* ── Page header ─────────────────────────────────────── */
        .page-hd {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .page-hd h1 {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--c-ink);
            letter-spacing: -0.028em;
            line-height: 1.1;
            text-wrap: balance;
        }
        .page-hd__sub {
            font-size: 0.875rem;
            color: var(--c-muted);
            margin-top: 0.25rem;
        }
        .back-link {
            font-size: 0.8125rem;
            color: var(--c-muted);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            margin-bottom: 1rem;
            transition: color 120ms ease;
        }
        .back-link:hover { color: var(--c-ink); }

        /* ── Alerts ─────────────────────────────────────────── */
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
            border: 1px solid transparent;
        }
        .alert-success { background: var(--bs-bg); color: var(--bs-fg); border-color: oklch(0.880 0.055 148); }
        .alert-error   { background: var(--be-bg); color: var(--be-fg); border-color: oklch(0.870 0.070  22); }

        /* ── Status badges ───────────────────────────────────── */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.5rem;
            font-size: 0.725rem;
            font-weight: 700;
            border-radius: 4px;
            white-space: nowrap;
            letter-spacing: 0.02em;
        }
        .badge-stocked        { background: var(--bs-bg); color: var(--bs-fg); }
        .badge-low            { background: var(--bl-bg); color: var(--bl-fg); }
        .badge-empty          { background: var(--be-bg); color: var(--be-fg); }
        .badge-needs_cleaning { background: var(--bc-bg); color: var(--bc-fg); }
        .badge-out_of_order   { background: var(--bo-bg); color: var(--bo-fg); }

        /* ── Urgency card (horizontal, attention fridges) ─────── */
        .ucard {
            display: flex;           /* flex stretches children to full height reliably */
            border: 1px solid var(--c-border);
            border-radius: 8px;
            overflow: hidden;
            background: var(--c-bg);
            text-decoration: none;
            transition: box-shadow 150ms ease;
        }
        .ucard:hover { box-shadow: 0 2px 12px oklch(0.140 0.020 148 / 0.08); }

        .ucard__strip {
            flex: 0 0 96px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem 0.25rem;
        }
        .ucard__strip-text {
            color: white;
            font-size: 0.5625rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.10em;
            writing-mode: vertical-lr;
            transform: rotate(180deg);
            text-align: center;
        }
        .ustrip-stocked        { background: var(--us-stocked); }
        .ustrip-low            { background: var(--us-low); }
        .ustrip-empty          { background: var(--us-empty); }
        .ustrip-needs_cleaning { background: var(--us-clean); }
        .ustrip-out_of_order   { background: var(--us-order); }

        .ucard__body {
            flex: 1;
            padding: 1.25rem 1.375rem;
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }
        .ucard__name {
            font-size: 1.0625rem;
            font-weight: 700;
            color: var(--c-ink);
            letter-spacing: -0.018em;
            line-height: 1.2;
        }
        .ucard__area { font-size: 0.8125rem; color: var(--c-muted); }
        .ucard__location { font-size: 0.8125rem; color: oklch(0.400 0.018 148); } /* slightly darker than muted for legibility */
        .ucard__time {
            font-size: 0.75rem;
            color: var(--be-fg);
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            margin-top: 0.2rem;
        }
        .ucard__notes {
            font-size: 0.8125rem;
            color: var(--c-muted);
            font-style: italic;
            margin-top: 0.5rem;
            padding-top: 0.625rem;
            border-top: 1px solid var(--c-border);
            line-height: 1.45;
        }
        .ucard__actions {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            margin-top: 0.875rem;
        }

        /* Attention grid: first card feature-width, rest 2-col */
        .attention-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.875rem;
        }
        .attention-grid > *:first-child { grid-column: 1 / -1; }

        /* ── OK fridges (compact cards) ──────────────────────── */
        .ok-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(252px, 1fr)); /* auto-fit collapses empty tracks */
            gap: 0.75rem;
        }
        .ok-card {
            background: var(--c-bg);
            border: 1px solid var(--c-border);
            border-radius: 8px;
            padding: 1.125rem 1.25rem;
            display: flex;
            flex-direction: column;
            transition: box-shadow 150ms ease;
        }
        .ok-card:hover { box-shadow: 0 1px 8px oklch(0.140 0.020 148 / 0.05); }
        .ok-card__name {
            font-size: 0.9375rem;
            font-weight: 600;
            color: var(--c-ink);
            letter-spacing: -0.012em;
            line-height: 1.25;
        }
        .ok-card__area { font-size: 0.75rem; color: var(--c-muted); margin-top: 0.125rem; }
        .ok-card__footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
            padding-top: 0.75rem;
            margin-top: 0.875rem;
            border-top: 1px solid var(--c-surface-2);
        }
        .ok-card__time {
            font-size: 0.6875rem;
            color: var(--c-muted);
            font-variant-numeric: tabular-nums;
        }
        .ok-card__actions { display: flex; gap: 0.375rem; }

        /* ── Section rule ─────────────────────────────────────── */
        .section-rule {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            margin: 2rem 0 1.125rem;
        }
        .section-rule__label {
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--c-muted);
            white-space: nowrap;
        }
        .section-rule__line { flex: 1; height: 1px; background: var(--c-border); }

        /* ── Buttons ─────────────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            border: 1px solid transparent;
            transition: background 140ms ease, color 140ms ease, border-color 140ms ease;
        }
        .btn-sm  { font-size: 0.75rem;   padding: 0.3125rem 0.75rem; }
        .btn-md  { font-size: 0.8125rem; padding: 0.5rem    1rem; }
        .btn-lg  { font-size: 0.9375rem; padding: 0.625rem  1.375rem; }
        .btn-primary { background: var(--c-primary); color: white; }
        .btn-primary:hover { background: var(--c-primary-dk); }
        .btn-outline {
            background: transparent;
            color: var(--c-muted);
            border-color: var(--c-border);
        }
        .btn-outline:hover { color: var(--c-ink); border-color: oklch(0.850 0.020 148); }
        .btn-ghost {
            background: transparent;
            color: var(--c-muted);
            border-color: transparent;
        }
        .btn-ghost:hover { color: var(--c-ink); }
        .btn-danger-ghost { background: transparent; color: var(--be-fg); border-color: transparent; }
        .btn-danger-ghost:hover { background: var(--be-bg); }

        /* ── Forms ───────────────────────────────────────────── */
        .field { display: flex; flex-direction: column; gap: 0.375rem; }
        .field + .field { margin-top: 1.25rem; }
        .field label {
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--c-ink);
            letter-spacing: 0.005em;
        }
        .field label .req { color: var(--be-fg); }
        .field-hint {
            font-size: 0.75rem;
            color: var(--c-muted);
            margin-top: -0.125rem;
        }
        .field-error { font-size: 0.75rem; color: var(--be-fg); }

        .input, .select-input, .textarea {
            width: 100%;
            background: var(--c-bg);
            border: 1px solid var(--c-input-border); /* dedicated token, visibly darker than card borders */
            border-radius: 6px;
            padding: 0.5625rem 0.75rem;
            font-size: 0.9375rem;
            color: var(--c-ink);
            font-family: inherit;
            transition: border-color 150ms ease, box-shadow 150ms ease;
            -webkit-appearance: none;
            appearance: none;
        }
        .input:focus, .select-input:focus, .textarea:focus {
            outline: none;
            border-color: var(--c-primary);
            box-shadow: 0 0 0 3px oklch(0.430 0.158 148 / 0.12);
        }
        .input::placeholder { color: oklch(0.680 0.015 148); }
        .select-input {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='7' viewBox='0 0 12 7'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23637069' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            padding-right: 2.25rem;
            cursor: pointer;
        }
        .textarea { resize: vertical; line-height: 1.55; }

        /* ── Card ─────────────────────────────────────────────── */
        .card {
            background: var(--c-bg);
            border: 1px solid var(--c-border);
            border-radius: 8px;
        }

        /* ── Data table ────────────────────────────────────────── */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead { border-bottom: 1px solid var(--c-border); }
        .data-table th {
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--c-muted);
            padding: 0.625rem 1rem;
            text-align: left;
            white-space: nowrap;
        }
        .data-table td {
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            color: var(--c-ink);
            border-bottom: 1px solid var(--c-surface-2);
            vertical-align: middle;
        }
        .data-table tbody tr:last-child td { border-bottom: none; }
        .data-table tbody tr:hover td { background: var(--c-surface); }
        .cell-muted { color: var(--c-muted); font-size: 0.8125rem; }

        /* ── Empty state ────────────────────────────────────────── */
        .empty-state {
            border: 1.5px dashed var(--c-border);
            border-radius: 10px;
            padding: 4rem 2rem;
            text-align: center;
        }
        .empty-state p { font-size: 0.9375rem; color: var(--c-muted); }

        /* ── Attention alert ────────────────────────────────────── */
        .attention-alert {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--be-bg);
            border: 1px solid oklch(0.855 0.078 22);
            border-radius: 6px;
            padding: 0.625rem 1rem;
            margin-bottom: 1.125rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--be-fg);
        }
        .attention-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--be-fg);
            flex-shrink: 0;
        }

        /* ── Status form options ────────────────────────────────── */
        .status-opt {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.875rem 1rem;
            border: 1.5px solid var(--c-input-border); /* matches input borders for visual consistency */
            border-radius: 7px;
            cursor: pointer;
            transition: border-color 140ms ease, background 140ms ease, box-shadow 140ms ease;
            font-size: 0.9375rem;
            font-weight: 500;
            color: var(--c-ink);
        }
        .status-opt:hover { border-color: oklch(0.700 0.030 148); background: var(--c-surface); }
        .status-opt input[type=radio] { accent-color: var(--c-primary); width: 1rem; height: 1rem; flex-shrink: 0; }
        /* Selected: border + inset shadow ring = unmistakable double-line without layout shift */
        .status-opt:has(input[value="stocked"]:checked) {
            background: var(--bs-bg); border-color: var(--bs-fg);
            box-shadow: 0 0 0 1px var(--bs-fg); color: var(--bs-fg); font-weight: 600;
        }
        .status-opt:has(input[value="low"]:checked) {
            background: var(--bl-bg); border-color: var(--bl-fg);
            box-shadow: 0 0 0 1px var(--bl-fg); color: var(--bl-fg); font-weight: 600;
        }
        .status-opt:has(input[value="empty"]:checked) {
            background: var(--be-bg); border-color: var(--be-fg);
            box-shadow: 0 0 0 1px var(--be-fg); color: var(--be-fg); font-weight: 600;
        }
        .status-opt:has(input[value="needs_cleaning"]:checked) {
            background: var(--bc-bg); border-color: var(--bc-fg);
            box-shadow: 0 0 0 1px var(--bc-fg); color: var(--bc-fg); font-weight: 600;
        }
        .status-opt:has(input[value="out_of_order"]:checked) {
            background: var(--bo-bg); border-color: var(--bo-fg);
            box-shadow: 0 0 0 1px var(--bo-fg); color: var(--bo-fg); font-weight: 600;
        }

        /* ── Donor type badges ─────────────────────────────────── */
        .badge-donor-business   { background: oklch(0.953 0.032 290); color: oklch(0.330 0.120 290); }
        .badge-donor-individual { background: oklch(0.930 0.010 148); color: oklch(0.440 0.020 148); }

        /* ── Task type badges ──────────────────────────────────── */
        .badge-task-restock { background: oklch(0.952 0.040 240); color: oklch(0.310 0.140 240); }
        .badge-task-clean   { background: var(--bc-bg); color: var(--bc-fg); }
        .badge-task-repair  { background: var(--be-bg); color: var(--be-fg); }
        .badge-task-other   { background: oklch(0.930 0.010 148); color: oklch(0.440 0.020 148); }

        /* ── Task list ─────────────────────────────────────────── */
        .task-list {
            display: flex;
            flex-direction: column;
            border: 1px solid var(--c-border);
            border-radius: 8px;
            overflow: hidden;
        }
        .task-row {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.875rem 1rem;
            border-bottom: 1px solid var(--c-surface-2);
            background: var(--c-bg);
            transition: background 120ms ease;
        }
        .task-row:last-child { border-bottom: none; }
        .task-row:hover { background: var(--c-surface); }
        .task-row--done { opacity: 0.55; }
        .task-row__type { flex-shrink: 0; }
        .task-row__body {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 0.125rem;
            min-width: 0;
        }
        .task-row__desc {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--c-ink);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .task-row__fridge { font-size: 0.75rem; color: var(--c-muted); }
        .task-row__who { font-size: 0.75rem; color: var(--c-primary); font-weight: 600; }
        .task-row__meta { flex-shrink: 0; }
        .task-row__time { font-size: 0.75rem; color: var(--c-muted); font-variant-numeric: tabular-nums; }
        .task-row__actions { flex-shrink: 0; }

        /* ── Skip link (accessibility) ──────────────────────────── */
        .skip-link {
            position: absolute;
            top: -100%;
            left: 0;
            background: var(--c-primary);
            color: white;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            font-weight: 600;
            z-index: 9999;
            text-decoration: none;
            border-radius: 0 0 6px 0;
            transition: top 120ms;
        }
        .skip-link:focus { top: 0; }

        /* ── Reduced motion ─────────────────────────────────────── */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
        }

        /* ── Responsive ─────────────────────────────────────────── */
        @media (max-width: 640px) {
            /* Nav: scrollable on small screens so all links stay visible */
            .nav__inner { padding: 0 1rem; gap: 0.75rem; }
            .nav__links {
                gap: 1rem;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                padding-right: 0.25rem;
            }
            .nav__links::-webkit-scrollbar { display: none; }
            .nav__link { font-size: 0.75rem; white-space: nowrap; }

            /* Task rows: hide time column to gain width for description */
            .task-row__meta { display: none; }
            .task-row { gap: 0.625rem; padding: 0.75rem 0.875rem; }

            /* Attention grid: single column */
            .attention-grid { grid-template-columns: 1fr; }
            .attention-grid > *:first-child { grid-column: auto; }
            .ucard__strip { flex: 0 0 72px; }

            .page { padding: 1.5rem 1rem 5rem; }
        }
        @media (max-width: 400px) {
            .ucard { flex-direction: column; }
            .ucard__strip { flex: none; padding: 0.625rem 1rem; height: 2.5rem; }
            .ucard__strip-text { writing-mode: initial; transform: none; }
        }
    </style>
</head>
<?php
$_seg = service('uri')->getSegment(1) ?? '';
$_navLink = static function (string $href, string $label, string $seg) use ($_seg): string {
    $active = $_seg === $seg;
    return sprintf(
        '<a href="%s" class="nav__link%s"%s>%s</a>',
        site_url($href),
        $active ? ' nav__link--active' : '',
        $active ? ' aria-current="page"' : '',
        $label
    );
};
?>
<body>

<a href="#main-content" class="skip-link">Skip to main content</a>

<nav class="nav" aria-label="Main navigation">
    <div class="nav__inner">
        <a href="<?= site_url('/') ?>" class="nav__brand">Fridge Connect</a>
        <div class="nav__links">
            <?= $_navLink('/', 'Status', '') ?>
            <?= $_navLink('fridges', 'Fridges', 'fridges') ?>
            <?= $_navLink('volunteers', 'Volunteers', 'volunteers') ?>
            <?= $_navLink('tasks', 'Tasks', 'tasks') ?>
            <?= $_navLink('pickups', 'Pickups', 'pickups') ?>
            <?php if (auth()->loggedIn()): ?>
                <a href="<?= site_url('logout') ?>" class="nav__link nav__link--signout">Sign out</a>
            <?php else: ?>
                <?= $_navLink('login', 'Sign in', 'login') ?>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="page" id="main-content">

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" role="status" aria-live="polite">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error" role="alert" aria-live="assertive">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>

</main>

<footer style="border-top: 1px solid var(--c-border); margin-top: 4rem; padding: 1.5rem; text-align: center;">
    <p style="font-size: 0.75rem; color: var(--c-muted); letter-spacing: 0.01em;">
        Fridge Connect &mdash; built for mutual-aid community fridge networks &mdash; Fort Worth, TX
    </p>
</footer>

</body>
</html>
