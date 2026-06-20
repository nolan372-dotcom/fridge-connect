<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-sm">
    <div class="mb-6">
        <a href="<?= site_url('/') ?>" class="text-sm text-gray-500 hover:text-gray-700">← Status Board</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Update Status</h1>
        <p class="text-gray-500 text-sm mt-1"><?= esc($fridge['name']) ?></p>
        <p class="text-gray-400 text-xs"><?= esc($fridge['host_location']) ?></p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <form method="post" action="<?= site_url('fridges/' . $fridge['id'] . '/status') ?>">
            <?= csrf_field() ?>

            <label class="block text-sm font-medium text-gray-700 mb-3">Current status</label>

            <div class="space-y-2">
                <?php foreach (['stocked', 'low', 'empty', 'needs_cleaning', 'out_of_order'] as $s): ?>
                    <?php
                        $colors = [
                            'stocked'       => 'border-green-400 bg-green-50 text-green-800',
                            'low'           => 'border-yellow-400 bg-yellow-50 text-yellow-800',
                            'empty'         => 'border-red-400 bg-red-50 text-red-800',
                            'needs_cleaning'=> 'border-orange-400 bg-orange-50 text-orange-800',
                            'out_of_order'  => 'border-gray-400 bg-gray-100 text-gray-700',
                        ];
                        $isSelected = $fridge['status'] === $s;
                        $base = $isSelected ? 'border-2 ' . $colors[$s] : 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50';
                    ?>
                    <label class="flex cursor-pointer items-center gap-3 rounded-lg <?= $base ?> px-4 py-3 transition-colors">
                        <input type="radio" name="status" value="<?= $s ?>" <?= $isSelected ? 'checked' : '' ?>
                               class="accent-green-700">
                        <span class="text-sm font-medium"><?= statusLabel($s) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="mt-5">
                <label class="block text-sm font-medium text-gray-700 mb-1" for="notes">Notes (optional)</label>
                <textarea id="notes" name="notes" rows="2"
                          placeholder="Anything to flag for the next volunteer…"
                          class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500"><?= esc($fridge['notes'] ?? '') ?></textarea>
            </div>

            <div class="mt-5 flex gap-3">
                <button type="submit"
                        class="flex-1 rounded-lg bg-green-700 py-2.5 text-sm font-medium text-white hover:bg-green-800">
                    Save &amp; Mark Checked
                </button>
                <a href="<?= site_url('/') ?>"
                   class="rounded-lg border border-gray-200 px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-50">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
