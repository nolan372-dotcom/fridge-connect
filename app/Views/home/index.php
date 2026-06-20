<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-hd">
    <div>
        <h1>Live Status Board</h1>
        <p class="page-hd__sub"><?= count($fridges) ?> active location<?= count($fridges) !== 1 ? 's' : '' ?></p>
    </div>
    <a href="<?= site_url('fridges/new') ?>" class="btn btn-primary btn-md" style="margin-top: 0.25rem;">
        Add Fridge
    </a>
</div>

<?php if (empty($fridges)): ?>

    <div class="empty-state">
        <p style="font-size: 1rem; font-weight: 600; color: var(--c-ink); margin-bottom: 0.5rem;">No active fridges yet.</p>
        <p style="margin-bottom: 1.25rem;">Add the first location to start tracking status.</p>
        <a href="<?= site_url('fridges/new') ?>" class="btn btn-primary btn-md">Add Fridge</a>
    </div>

<?php else: ?>

    <?php
        $attention = array_filter($fridges, fn($f) => $f['needs_attention']);
        $ok        = array_filter($fridges, fn($f) => !$f['needs_attention']);
    ?>

    <?php if (!empty($attention)): ?>

        <div style="display:flex; align-items:baseline; justify-content:space-between; margin-bottom: 1rem; gap: 1rem;">
            <p style="font-size: 0.8125rem; font-weight: 700; color: var(--be-fg);">
                <?= count($attention) ?> location<?= count($attention) !== 1 ? 's' : '' ?> need<?= count($attention) === 1 ? 's' : '' ?> attention
            </p>
        </div>

        <div class="attention-grid" style="margin-bottom: <?= !empty($ok) ? '0' : '0' ?>;">
            <?php foreach ($attention as $fridge): ?>
                <article class="ucard">
                    <div class="ucard__strip ustrip-<?= esc($fridge['status']) ?>">
                        <span class="ucard__strip-text"><?= esc(statusStripLabel($fridge['status'])) ?></span>
                    </div>
                    <div class="ucard__body">
                        <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:0.5rem;">
                            <span class="ucard__name"><?= esc($fridge['name']) ?></span>
                            <?= statusBadge($fridge['status']) ?>
                        </div>
                        <span class="ucard__area"><?= esc($fridge['area']) ?></span>
                        <span class="ucard__location"><?= esc($fridge['host_location']) ?></span>
                        <span class="ucard__time">
                            <?php if ($fridge['last_checked_at']): ?>
                                Checked <?= esc($fridge['time_since_check']) ?> ago<?= $fridge['is_stale'] ? ' · overdue' : '' ?>
                            <?php else: ?>
                                Never checked
                            <?php endif; ?>
                        </span>
                        <?php if ($fridge['notes']): ?>
                            <p class="ucard__notes"><?= esc($fridge['notes']) ?></p>
                        <?php endif; ?>
                        <div class="ucard__actions">
                            <a href="<?= site_url('fridges/' . $fridge['id'] . '/status') ?>"
                               class="btn btn-primary btn-sm">Update Status</a>
                            <a href="<?= site_url('fridges/' . $fridge['id'] . '/edit') ?>"
                               class="btn btn-outline btn-sm">Edit</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

    <?php if (!empty($ok)): ?>

        <?php if (!empty($attention)): ?>
            <div class="section-rule">
                <span class="section-rule__label">All clear</span>
                <span class="section-rule__line"></span>
            </div>
        <?php endif; ?>

        <div class="ok-grid">
            <?php foreach ($ok as $fridge): ?>
                <article class="ok-card">
                    <span class="ok-card__name"><?= esc($fridge['name']) ?></span>
                    <span class="ok-card__area"><?= esc($fridge['area']) ?></span>
                    <div class="ok-card__footer">
                        <div style="display:flex; flex-direction:column; gap:0.25rem;">
                            <?= statusBadge($fridge['status']) ?>
                            <span class="ok-card__time">
                                <?php if ($fridge['last_checked_at']): ?>
                                    <?= esc($fridge['time_since_check']) ?> ago
                                <?php else: ?>
                                    Never checked
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="ok-card__actions">
                            <a href="<?= site_url('fridges/' . $fridge['id'] . '/status') ?>"
                               class="btn btn-outline btn-sm">Status</a>
                            <a href="<?= site_url('fridges/' . $fridge['id'] . '/edit') ?>"
                               class="btn btn-ghost btn-sm">Edit</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

<?php endif; ?>

<?= $this->endSection() ?>
