<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<a href="<?= site_url('pickups') ?>" class="back-link">← Pickups</a>

<div style="max-width: 480px;">
    <div class="page-hd" style="margin-bottom: 1.5rem;">
        <h1>Claim Pickup</h1>
        <p class="page-hd__sub"><?= esc(donorTypeLabel($pickup['donor_type'])) ?> donation</p>
    </div>

    <div class="card" style="padding: 1.25rem 1.375rem; margin-bottom: 2rem;">
        <p style="font-size: 0.9375rem; font-weight: 500; color: var(--c-ink); margin: 0 0 0.75rem; line-height: 1.45;">
            <?= esc($pickup['food_description']) ?>
        </p>
        <div style="display: flex; flex-direction: column; gap: 0.3rem; padding-top: 0.75rem; border-top: 1px solid var(--c-border);">
            <span style="font-size: 0.8125rem; color: var(--c-muted);">
                <strong style="color: var(--c-ink);">From:</strong> <?= esc($pickup['donor_name']) ?>
            </span>
            <span style="font-size: 0.8125rem; color: var(--c-muted);">
                <strong style="color: var(--c-ink);">Pick up at:</strong> <?= esc($pickup['pickup_location']) ?>
            </span>
        </div>
        <?php if ($pickup['notes']): ?>
            <p style="font-size: 0.8125rem; color: var(--c-muted); font-style: italic; margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--c-border); margin-bottom: 0;">
                <?= esc($pickup['notes']) ?>
            </p>
        <?php endif; ?>
    </div>

    <form method="post" action="<?= site_url('pickups/' . $pickup['id'] . '/claim') ?>">
        <?= csrf_field() ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <div class="field">
            <label for="volunteer_id">Your name <span class="req">*</span></label>
            <select class="select-input" id="volunteer_id" name="volunteer_id" required>
                <option value="">Select volunteer…</option>
                <?php foreach ($volunteers as $v): ?>
                    <option value="<?= $v['id'] ?>"
                        <?= old('volunteer_id') == $v['id'] ? 'selected' : '' ?>>
                        <?= esc($v['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display: flex; gap: 0.75rem; align-items: center; margin-top: 1.75rem;">
            <button type="submit" class="btn btn-primary btn-lg">Claim this pickup</button>
            <a href="<?= site_url('pickups') ?>" class="btn btn-ghost btn-md">Cancel</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
