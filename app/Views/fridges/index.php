<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Fridges</h1>
    <a href="<?= site_url('fridges/new') ?>"
       class="rounded-lg bg-green-700 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
        + Add Fridge
    </a>
</div>

<?php if (empty($fridges)): ?>
    <div class="rounded-xl border-2 border-dashed border-gray-300 py-16 text-center text-gray-400">
        <p class="text-lg">No fridges yet.</p>
        <a href="<?= site_url('fridges/new') ?>" class="mt-3 inline-block text-sm text-green-700 hover:underline">Add the first fridge →</a>
    </div>
<?php else: ?>
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                <tr>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left hidden sm:table-cell">Area</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Last Checked</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Active</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($fridges as $fridge): ?>
                    <tr class="hover:bg-gray-50 <?= !$fridge['active'] ? 'opacity-50' : '' ?>">
                        <td class="px-4 py-3 font-medium text-gray-900">
                            <?= esc($fridge['name']) ?>
                        </td>
                        <td class="px-4 py-3 text-gray-500 hidden sm:table-cell"><?= esc($fridge['area']) ?></td>
                        <td class="px-4 py-3"><?= statusBadge($fridge['status']) ?></td>
                        <td class="px-4 py-3 text-gray-400 text-xs hidden md:table-cell">
                            <?= $fridge['last_checked_at'] ? esc($fridge['last_checked_at']) : '—' ?>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell">
                            <?= $fridge['active'] ? '<span class="text-green-600">Yes</span>' : '<span class="text-gray-400">No</span>' ?>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="<?= site_url('fridges/' . $fridge['id'] . '/status') ?>"
                               class="mr-2 text-green-700 hover:underline text-xs font-medium">Status</a>
                            <a href="<?= site_url('fridges/' . $fridge['id'] . '/edit') ?>"
                               class="mr-2 text-blue-600 hover:underline text-xs">Edit</a>
                            <?php if ($fridge['active']): ?>
                                <form method="post" action="<?= site_url('fridges/' . $fridge['id'] . '/deactivate') ?>"
                                      class="inline" onsubmit="return confirm('Deactivate this fridge?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-red-400 hover:underline text-xs">Deactivate</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
