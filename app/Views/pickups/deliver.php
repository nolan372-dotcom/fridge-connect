<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<a href="<?= site_url('pickups') ?>" class="back-link">← Pickups</a>

<div style="max-width: 480px;">
    <div class="page-hd" style="margin-bottom: 1.5rem;">
        <h1>Mark Delivered</h1>
        <p class="page-hd__sub"><?= esc($pickup['food_description']) ?></p>
    </div>

    <div class="card" style="padding: 1.25rem 1.375rem; margin-bottom: 2rem;">
        <div style="display: flex; flex-direction: column; gap: 0.375rem;">
            <div style="display: flex; gap: 0.75rem;">
                <span style="font-size: 0.75rem; font-weight: 600; color: var(--c-muted); width: 5rem; flex-shrink: 0; padding-top: 0.0625rem;">From</span>
                <span style="font-size: 0.875rem; color: var(--c-ink);"><?= esc($pickup['donor_name']) ?></span>
            </div>
            <div style="display: flex; gap: 0.75rem;">
                <span style="font-size: 0.75rem; font-weight: 600; color: var(--c-muted); width: 5rem; flex-shrink: 0; padding-top: 0.0625rem;">Pick up at</span>
                <span style="font-size: 0.875rem; color: var(--c-ink);"><?= esc($pickup['pickup_location']) ?></span>
            </div>
            <?php if ($fridge): ?>
                <div style="display: flex; gap: 0.75rem;">
                    <span style="font-size: 0.75rem; font-weight: 600; color: var(--c-muted); width: 5rem; flex-shrink: 0; padding-top: 0.0625rem;">Deliver to</span>
                    <span style="font-size: 0.875rem; color: var(--c-ink);"><?= esc($fridge['name']) ?></span>
                </div>
            <?php endif; ?>
        </div>
        <?php if ($pickup['notes']): ?>
            <p style="font-size: 0.8125rem; color: var(--c-muted); font-style: italic; margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--c-border); margin-bottom: 0;">
                <?= esc($pickup['notes']) ?>
            </p>
        <?php endif; ?>
    </div>

    <form method="post" action="<?= site_url('pickups/' . $pickup['id'] . '/deliver') ?>">
        <?= csrf_field() ?>

        <?php if ($fridge): ?>
            <label style="display: flex; align-items: flex-start; gap: 0.875rem; padding: 1rem; border: 1.5px solid var(--c-input-border); border-radius: 7px; cursor: pointer; margin-bottom: 1.75rem; transition: border-color 140ms ease, background 140ms ease;">
                <input type="checkbox" name="bump_fridge" value="1" checked
                       style="accent-color: var(--c-primary); width: 1.0625rem; height: 1.0625rem; flex-shrink: 0; margin-top: 0.125rem;">
                <div>
                    <span style="font-size: 0.9375rem; font-weight: 600; color: var(--c-ink); display: block; margin-bottom: 0.2rem;">
                        Mark <?= esc($fridge['name']) ?> as Stocked
                    </span>
                    <span style="font-size: 0.8125rem; color: var(--c-muted); line-height: 1.45;">
                        Updates the fridge status and check-in time on the status board.
                    </span>
                </div>
            </label>
        <?php endif; ?>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="submit" class="btn btn-primary btn-lg">Mark as Delivered</button>
            <a href="<?= site_url('pickups') ?>" class="btn btn-ghost btn-md">Cancel</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
