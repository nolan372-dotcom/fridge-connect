<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in — Fridge Connect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'] } } }
        }
    </script>
    <style>
        :root {
            --c-bg:           oklch(1.000 0.000   0);
            --c-surface:      oklch(0.972 0.008 148);
            --c-border:       oklch(0.912 0.014 148);
            --c-ink:          oklch(0.140 0.020 148);
            --c-muted:        oklch(0.500 0.020 148);
            --c-primary:      oklch(0.430 0.158 148);
            --c-primary-dk:   oklch(0.360 0.158 148);
            --c-input-border: oklch(0.828 0.025 148);
            --be-bg:          oklch(0.958 0.050  22);
            --be-fg:          oklch(0.380 0.188  22);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-font-smoothing: antialiased; }
        body {
            background: var(--c-surface);
            color: var(--c-ink);
            font-family: Inter, system-ui, sans-serif;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-card {
            background: var(--c-bg);
            border: 1px solid var(--c-border);
            border-radius: 12px;
            padding: 2.25rem 2rem;
            width: 100%;
            max-width: 380px;
        }
        .login-brand {
            font-size: 1rem;
            font-weight: 800;
            color: var(--c-primary);
            letter-spacing: -0.025em;
            margin-bottom: 0.25rem;
        }
        .login-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--c-ink);
            letter-spacing: -0.024em;
            margin-bottom: 1.75rem;
        }
        .field { display: flex; flex-direction: column; gap: 0.375rem; margin-bottom: 1rem; }
        .field label { font-size: 0.8125rem; font-weight: 600; color: var(--c-ink); }
        .input {
            width: 100%;
            background: var(--c-bg);
            border: 1px solid var(--c-input-border);
            border-radius: 6px;
            padding: 0.5625rem 0.75rem;
            font-size: 0.9375rem;
            color: var(--c-ink);
            font-family: inherit;
            transition: border-color 150ms, box-shadow 150ms;
        }
        .input:focus {
            outline: none;
            border-color: var(--c-primary);
            box-shadow: 0 0 0 3px oklch(0.430 0.158 148 / 0.12);
        }
        .alert-error {
            background: var(--be-bg);
            color: var(--be-fg);
            border: 1px solid oklch(0.870 0.070 22);
            border-radius: 6px;
            padding: 0.625rem 0.875rem;
            font-size: 0.8125rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
        }
        .btn-submit {
            display: block;
            width: 100%;
            background: var(--c-primary);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 0.625rem 1rem;
            font-size: 0.9375rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            margin-top: 1.5rem;
            transition: background 140ms;
        }
        .btn-submit:hover { background: var(--c-primary-dk); }
        .remember-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.875rem;
        }
        .remember-row label { font-size: 0.8125rem; color: var(--c-muted); cursor: pointer; }
        .login-footer {
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--c-border);
            font-size: 0.75rem;
            color: var(--c-muted);
            text-align: center;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: 0.01ms !important; }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <p class="login-brand">Fridge Connect</p>
        <h1 class="login-title">Coordinator sign in</h1>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-error" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php if (isset($errors) && $errors): ?>
            <div class="alert-error" role="alert">
                <?php foreach ($errors as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('login') ?>">
            <?= csrf_field() ?>

            <div class="field">
                <label for="email">Email</label>
                <input class="input" type="email" id="email" name="email"
                       autocomplete="email" required autofocus
                       value="<?= esc(old('email', '')) ?>">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input class="input" type="password" id="password" name="password"
                       autocomplete="current-password" required>
            </div>

            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember" value="1"
                       style="accent-color: var(--c-primary); width: 1rem; height: 1rem;">
                <label for="remember">Keep me signed in</label>
            </div>

            <button type="submit" class="btn-submit">Sign in</button>
        </form>

        <p class="login-footer">
            Fridge Connect &mdash; Fort Worth mutual-aid fridge network
        </p>
    </div>
</body>
</html>
