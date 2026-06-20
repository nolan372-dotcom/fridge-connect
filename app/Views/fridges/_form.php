<div class="space-y-5">

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="name">Fridge Name <span class="text-red-500">*</span></label>
        <input type="text" id="name" name="name" required
               value="<?= esc(old('name', $fridge['name'] ?? '')) ?>"
               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500">
        <?php if ($errors['name'] ?? null): ?>
            <p class="mt-1 text-xs text-red-600"><?= esc($errors['name']) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="host_location">Host Location <span class="text-red-500">*</span></label>
        <input type="text" id="host_location" name="host_location" required
               placeholder="e.g. Fixture Coffee, 1308 Lipscomb St"
               value="<?= esc(old('host_location', $fridge['host_location'] ?? '')) ?>"
               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500">
        <?php if ($errors['host_location'] ?? null): ?>
            <p class="mt-1 text-xs text-red-600"><?= esc($errors['host_location']) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="area">Neighborhood / Area</label>
        <input type="text" id="area" name="area"
               placeholder="e.g. Near Southside"
               value="<?= esc(old('area', $fridge['area'] ?? '')) ?>"
               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="status">Status <span class="text-red-500">*</span></label>
        <select id="status" name="status" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500">
            <?php foreach (['stocked', 'low', 'empty', 'needs_cleaning', 'out_of_order'] as $s): ?>
                <option value="<?= $s ?>" <?= old('status', $fridge['status'] ?? 'stocked') === $s ? 'selected' : '' ?>>
                    <?= statusLabel($s) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="notes">Notes</label>
        <textarea id="notes" name="notes" rows="3"
                  class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500"><?= esc(old('notes', $fridge['notes'] ?? '')) ?></textarea>
    </div>

</div>
