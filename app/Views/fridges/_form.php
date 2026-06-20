<div class="field">
    <label for="name">Name <span class="req">*</span></label>
    <input class="input" type="text" id="name" name="name" required
           placeholder="e.g. Near Southside Fridge"
           value="<?= esc(old('name', $fridge['name'] ?? '')) ?>">
    <?php if ($errors['name'] ?? null): ?>
        <span class="field-error"><?= esc($errors['name']) ?></span>
    <?php endif; ?>
</div>

<div class="field">
    <label for="host_location">Host location <span class="req">*</span></label>
    <input class="input" type="text" id="host_location" name="host_location" required
           placeholder="e.g. Fixture Coffee, 1308 Lipscomb St"
           value="<?= esc(old('host_location', $fridge['host_location'] ?? '')) ?>">
    <?php if ($errors['host_location'] ?? null): ?>
        <span class="field-error"><?= esc($errors['host_location']) ?></span>
    <?php endif; ?>
</div>

<div class="field">
    <label for="area">Neighborhood</label>
    <input class="input" type="text" id="area" name="area"
           placeholder="e.g. Near Southside"
           value="<?= esc(old('area', $fridge['area'] ?? '')) ?>">
</div>

<div class="field">
    <label for="status">Status <span class="req">*</span></label>
    <select class="select-input" id="status" name="status" required>
        <?php foreach (['stocked', 'low', 'empty', 'needs_cleaning', 'out_of_order'] as $s): ?>
            <option value="<?= $s ?>"
                <?= old('status', $fridge['status'] ?? 'stocked') === $s ? 'selected' : '' ?>>
                <?= esc(statusLabel($s)) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="field">
    <label for="notes">Notes</label>
    <textarea class="textarea" id="notes" name="notes"
              rows="3"><?= esc(old('notes', $fridge['notes'] ?? '')) ?></textarea>
</div>
