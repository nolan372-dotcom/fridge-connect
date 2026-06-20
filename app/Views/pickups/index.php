<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-hd">
    <div>
        <h1>Donation Pickups</h1>
        <p class="page-hd__sub">
            <?= count($offered) ?> available
            &middot; <?= count($claimed) ?> in transit
            &middot; <?= count($delivered) ?> delivered
        </p>
    </div>
    <a href="<?= site_url('pickups/new') ?>" class="btn btn-primary btn-md" style="margin-top: 0.25rem;">
        Offer Pickup
    </a>
</div>

<?php $hasAny = !empty($offered) || !empty($claimed) || !empty($delivered); ?>

<?php if (! $hasAny): ?>

    <div class="empty-state">
        <p style="font-size: 1rem; font-weight: 600; color: var(--c-ink); margin-bottom: 0.5rem;">No pickups yet.</p>
        <p style="margin-bottom: 1.25rem;">Log a donation offer when someone reaches out so a volunteer can coordinate the delivery.</p>
        <a href="<?= site_url('pickups/new') ?>" class="btn btn-primary btn-md">Offer Pickup</a>
    </div>

<?php else: ?>

    <?php if (!empty($offered)): ?>
        <div class="section-rule">
            <span class="section-rule__label">Available &middot; <?= count($offered) ?></span>
            <span class="section-rule__line"></span>
        </div>
        <div class="task-list">
            <?php foreach ($offered as $p): ?>
                <div class="task-row">
                    <div class="task-row__type"><?= donorTypeBadge($p['donor_type']) ?></div>
                    <div class="task-row__body">
                        <span class="task-row__desc"><?= esc($p['food_description']) ?></span>
                        <span class="task-row__fridge">at <?= esc($p['pickup_location']) ?></span>
                        <?php if ($p['fridge_name']): ?>
                            <span class="task-row__who">&rarr; <?= esc($p['fridge_name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="task-row__meta">
                        <span class="task-row__time"><?= esc(timeSince($p['created_at'])) ?> ago</span>
                    </div>
                    <div class="task-row__actions">
                        <a href="<?= site_url('pickups/' . $p['id'] . '/claim') ?>"
                           class="btn btn-primary btn-sm">Claim</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($claimed)): ?>
        <div class="section-rule">
            <span class="section-rule__label">In Transit &middot; <?= count($claimed) ?></span>
            <span class="section-rule__line"></span>
        </div>
        <div class="task-list">
            <?php foreach ($claimed as $p): ?>
                <div class="task-row">
                    <div class="task-row__type"><?= donorTypeBadge($p['donor_type']) ?></div>
                    <div class="task-row__body">
                        <span class="task-row__desc"><?= esc($p['food_description']) ?></span>
                        <span class="task-row__fridge">at <?= esc($p['pickup_location']) ?></span>
                        <?php if ($p['fridge_name']): ?>
                            <span class="task-row__who">&rarr; <?= esc($p['fridge_name']) ?></span>
                        <?php endif; ?>
                        <?php if ($p['claimed_by_name']): ?>
                            <span style="font-size: 0.75rem; color: var(--c-primary); font-weight: 600;"><?= esc($p['claimed_by_name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="task-row__meta">
                        <span class="task-row__time"><?= esc(timeSince($p['created_at'])) ?> ago</span>
                    </div>
                    <div class="task-row__actions">
                        <a href="<?= site_url('pickups/' . $p['id'] . '/deliver') ?>"
                           class="btn btn-outline btn-sm">Mark Delivered</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($delivered)): ?>
        <div class="section-rule">
            <span class="section-rule__label">Delivered &middot; <?= count($delivered) ?></span>
            <span class="section-rule__line"></span>
        </div>
        <div class="task-list">
            <?php foreach ($delivered as $p): ?>
                <div class="task-row task-row--done">
                    <div class="task-row__type"><?= donorTypeBadge($p['donor_type']) ?></div>
                    <div class="task-row__body">
                        <span class="task-row__desc"><?= esc($p['food_description']) ?></span>
                        <span class="task-row__fridge">at <?= esc($p['pickup_location']) ?></span>
                        <?php if ($p['fridge_name']): ?>
                            <span class="task-row__who">&rarr; <?= esc($p['fridge_name']) ?></span>
                        <?php endif; ?>
                        <?php if ($p['claimed_by_name']): ?>
                            <span style="font-size: 0.75rem; color: var(--c-muted);">by <?= esc($p['claimed_by_name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="task-row__meta">
                        <?php if ($p['completed_at']): ?>
                            <span class="task-row__time"><?= esc(timeSince($p['completed_at'])) ?> ago</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

<?php endif; ?>

<?= $this->endSection() ?>
