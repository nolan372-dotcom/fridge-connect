<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<a href="<?= site_url('/') ?>" class="back-link">← Status Board</a>

<div style="max-width: 420px;">
    <div style="margin-bottom: 1.5rem;">
        <h1 style="font-size: 1.5rem; font-weight: 800; color: var(--c-ink); letter-spacing: -0.025em; line-height: 1.15;">
            <?= esc($fridge['name']) ?>
        </h1>
        <p style="font-size: 0.8125rem; color: var(--c-muted); margin-top: 0.25rem;">
            <?= esc($fridge['host_location']) ?>
        </p>
    </div>

    <form method="post" action="<?= site_url('fridges/' . $fridge['id'] . '/status') ?>">
        <?= csrf_field() ?>

        <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1.375rem;">
            <?php foreach (['stocked', 'low', 'empty', 'needs_cleaning', 'out_of_order'] as $s): ?>
                <?php $isSelected = $fridge['status'] === $s; ?>
                <label class="status-opt <?= $isSelected ? 'status-opt--active-' . $s : '' ?>">
                    <input type="radio" name="status" value="<?= $s ?>" <?= $isSelected ? 'checked' : '' ?>>
                    <span><?= esc(statusLabel($s)) ?></span>
                </label>
            <?php endforeach; ?>
        </div>

        <div class="field" style="margin-bottom: 1.375rem;">
            <label for="notes">Notes <span style="font-weight: 400; color: var(--c-muted);">(optional)</span></label>
            <textarea class="textarea" id="notes" name="notes"
                      rows="2"
                      placeholder="Anything to flag for the next volunteer…"><?= esc($fridge['notes'] ?? '') ?></textarea>
        </div>

        <div style="display: flex; gap: 0.625rem;">
            <button type="submit" class="btn btn-primary btn-lg" style="flex: 1;">
                Save &amp; Mark Checked
            </button>
            <a href="<?= site_url('/') ?>" class="btn btn-outline btn-lg">Cancel</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
