<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Fridge Connect') ?> — Fridge Connect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { DEFAULT: '#16a34a', dark: '#15803d' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen text-gray-900">

<nav class="bg-green-700 text-white shadow-md">
    <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
        <a href="<?= site_url('/') ?>" class="font-bold text-lg tracking-tight">
            🧊 Fridge Connect
        </a>
        <div class="flex gap-6 text-sm font-medium">
            <a href="<?= site_url('/') ?>"        class="hover:text-green-200">Status Board</a>
            <a href="<?= site_url('fridges') ?>"  class="hover:text-green-200">Fridges</a>
        </div>
    </div>
</nav>

<main class="max-w-5xl mx-auto px-4 py-8">

    <?php if (session()->getFlashdata('success')): ?>
        <div class="mb-6 rounded-lg bg-green-50 border border-green-300 px-4 py-3 text-green-800 text-sm">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="mb-6 rounded-lg bg-red-50 border border-red-300 px-4 py-3 text-red-800 text-sm">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>

</main>

<footer class="mt-16 border-t border-gray-200 py-6 text-center text-xs text-gray-400">
    Built for mutual-aid community fridge networks · Funky Town Fridge, Fort Worth TX
</footer>

</body>
</html>
