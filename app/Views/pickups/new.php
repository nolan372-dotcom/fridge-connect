<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<a href="<?= site_url('pickups') ?>" class="back-link">← Pickups</a>

<div style="max-width: 520px;">
    <div class="page-hd" style="margin-bottom: 1.5rem;">
        <h1>Offer Pickup</h1>
    </div>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-error">
            <?php foreach ((array) session()->getFlashdata('errors') as $e): ?>
                <div><?= esc($e) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card" style="padding: 1.75rem;">
        <form method="post" action="<?= site_url('pickups/create') ?>">
            <?= csrf_field() ?>

            <div class="field">
                <label for="donor_name">Donor name <span class="req">*</span></label>
                <input class="input" type="text" id="donor_name" name="donor_name" required
                       placeholder="e.g. Panera Bread — Berry St location"
                       value="<?= esc(old('donor_name')) ?>">
                <?php if ($errors['donor_name'] ?? null): ?>
                    <span class="field-error"><?= esc($errors['donor_name']) ?></span>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="donor_type">Donor type <span class="req">*</span></label>
                <select class="select-input" id="donor_type" name="donor_type" required>
                    <?php foreach (['business' => 'Business', 'individual' => 'Individual'] as $val => $label): ?>
                        <option value="<?= $val ?>"
                            <?= old('donor_type', 'business') === $val ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="pickup_location">Pickup location <span class="req">*</span></label>
                <input class="input" type="text" id="pickup_location" name="pickup_location" required
                       placeholder="e.g. 1234 Magnolia Ave — back entrance"
                       value="<?= esc(old('pickup_location')) ?>">
                <?php if ($errors['pickup_location'] ?? null): ?>
                    <span class="field-error"><?= esc($errors['pickup_location']) ?></span>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="food_description">What's being donated <span class="req">*</span></label>
                <textarea class="textarea" id="food_description" name="food_description"
                          rows="3" required
                          placeholder="e.g. Bread, pastries, and salads — end of day surplus"><?= esc(old('food_description')) ?></textarea>
                <?php if ($errors['food_description'] ?? null): ?>
                    <span class="field-error"><?= esc($errors['food_description']) ?></span>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="fridge_id">Destination fridge</label>
                <p class="field-hint">Leave blank if the volunteer will decide on delivery.</p>
                <select class="select-input" id="fridge_id" name="fridge_id">
                    <option value="">No fridge selected</option>
                    <?php foreach ($fridges as $f): ?>
                        <option value="<?= $f['id'] ?>"
                            <?= old('fridge_id') == $f['id'] ? 'selected' : '' ?>>
                            <?= esc($f['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="notes">Notes</label>
                <textarea class="textarea" id="notes" name="notes"
                          rows="2"
                          placeholder="Timing, contact info, special instructions (optional)"><?= esc(old('notes')) ?></textarea>
            </div>

            <div style="display: flex; gap: 0.625rem; margin-top: 1.75rem;">
                <button type="submit" class="btn btn-primary btn-md">Post Pickup</button>
                <a href="<?= site_url('pickups') ?>" class="btn btn-outline btn-md">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
