<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Live Status Board</h1>
    <a href="<?= site_url('fridges/new') ?>"
       class="rounded-lg bg-green-700 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
        + Add Fridge
    </a>
</div>

<?php if (empty($fridges)): ?>
    <div class="rounded-xl border-2 border-dashed border-gray-300 py-16 text-center text-gray-400">
        <p class="text-lg">No active fridges yet.</p>
        <a href="<?= site_url('fridges/new') ?>" class="mt-3 inline-block text-sm text-green-700 hover:underline">Add the first fridge →</a>
    </div>
<?php else: ?>

    <?php if ($attentionCount > 0): ?>
        <div class="mb-6 rounded-lg bg-amber-50 border border-amber-300 px-4 py-3 text-amber-800 text-sm font-medium">
            ⚠️  <?= $attentionCount ?> fridge<?= $attentionCount !== 1 ? 's need' : ' needs' ?> attention right now.
        </div>
    <?php endif; ?>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($fridges as $fridge): ?>
            <?php
                $needsAttention = $fridge['needs_attention'];
                $cardBorder = $needsAttention ? 'border-red-300 ring-1 ring-red-200' : 'border-gray-200';
            ?>
            <div class="rounded-xl border <?= $cardBorder ?> bg-white p-5 shadow-sm flex flex-col gap-3">

                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h2 class="font-semibold text-gray-900 leading-tight"><?= esc($fridge['name']) ?></h2>
                        <p class="text-xs text-gray-500 mt-0.5"><?= esc($fridge['area']) ?></p>
                    </div>
                    <?= statusBadge($fridge['status']) ?>
                </div>

                <p class="text-xs text-gray-500 leading-snug"><?= esc($fridge['host_location']) ?></p>

                <div class="text-xs <?= $fridge['is_stale'] ? 'text-red-600 font-medium' : 'text-gray-400' ?>">
                    <?php if ($fridge['last_checked_at']): ?>
                        Checked <?= esc($fridge['time_since_check']) ?> ago
                        <?= $fridge['is_stale'] ? '· <span class="font-semibold">stale</span>' : '' ?>
                    <?php else: ?>
                        <span class="text-red-500 font-medium">Never checked</span>
                    <?php endif; ?>
                </div>

                <?php if ($fridge['notes']): ?>
                    <p class="text-xs text-gray-500 italic border-t border-gray-100 pt-2"><?= esc($fridge['notes']) ?></p>
                <?php endif; ?>

                <div class="flex gap-2 mt-auto pt-2 border-t border-gray-100">
                    <a href="<?= site_url('fridges/' . $fridge['id'] . '/status') ?>"
                       class="flex-1 rounded-lg bg-green-700 px-3 py-1.5 text-center text-xs font-medium text-white hover:bg-green-800">
                        Update Status
                    </a>
                    <a href="<?= site_url('fridges/' . $fridge['id'] . '/edit') ?>"
                       class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs text-gray-600 hover:bg-gray-50">
                        Edit
                    </a>
                </div>

            </div>
        <?php endforeach; ?>
    </div>

<?php endif; ?>

<?= $this->endSection() ?>
