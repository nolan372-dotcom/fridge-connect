<div class="field">
    <label for="name">Name <span class="req">*</span></label>
    <input class="input" type="text" id="name" name="name" required
           placeholder="e.g. Maria Gonzalez"
           value="<?= esc(old('name', $volunteer['name'] ?? '')) ?>">
    <?php if ($errors['name'] ?? null): ?>
        <span class="field-error"><?= esc($errors['name']) ?></span>
    <?php endif; ?>
</div>

<div class="field">
    <label for="email">Email</label>
    <input class="input" type="email" id="email" name="email"
           placeholder="maria@example.com"
           value="<?= esc(old('email', $volunteer['email'] ?? '')) ?>">
</div>

<div class="field">
    <label for="phone">Phone</label>
    <input class="input" type="tel" id="phone" name="phone"
           placeholder="(817) 555-0100"
           value="<?= esc(old('phone', $volunteer['phone'] ?? '')) ?>">
</div>

<div class="field">
    <label for="status">Status <span class="req">*</span></label>
    <select class="select-input" id="status" name="status" required>
        <?php foreach (['active' => 'Active', 'inactive' => 'Inactive'] as $val => $label): ?>
            <option value="<?= $val ?>"
                <?= old('status', $volunteer['status'] ?? 'active') === $val ? 'selected' : '' ?>>
                <?= $label ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="field">
    <label for="notes">Notes</label>
    <textarea class="textarea" id="notes" name="notes"
              rows="3"><?= esc(old('notes', $volunteer['notes'] ?? '')) ?></textarea>
</div>
