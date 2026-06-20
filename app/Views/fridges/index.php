<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-hd">
    <div>
        <h1>Fridges</h1>
        <p class="page-hd__sub"><?= count($fridges) ?> location<?= count($fridges) !== 1 ? 's' : '' ?> total</p>
    </div>
    <a href="<?= site_url('fridges/new') ?>" class="btn btn-primary btn-md" style="margin-top: 0.25rem;">
        Add Fridge
    </a>
</div>

<?php if (empty($fridges)): ?>
    <div class="empty-state">
        <p style="font-size: 1rem; font-weight: 600; color: var(--c-ink); margin-bottom: 0.5rem;">No fridges yet.</p>
        <p style="margin-bottom: 1.25rem;">Add the first location to get started.</p>
        <a href="<?= site_url('fridges/new') ?>" class="btn btn-primary btn-md">Add Fridge</a>
    </div>
<?php else: ?>
    <div class="card" style="overflow: hidden;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th class="hidden sm:table-cell">Area</th>
                    <th>Status</th>
                    <th class="hidden md:table-cell">Last Checked</th>
                    <th class="hidden md:table-cell">Active</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fridges as $fridge): ?>
                    <tr style="<?= !$fridge['active'] ? 'opacity: 0.45;' : '' ?>">
                        <td>
                            <span style="font-weight: 600; letter-spacing: -0.01em;"><?= esc($fridge['name']) ?></span>
                        </td>
                        <td class="cell-muted hidden sm:table-cell"><?= esc($fridge['area']) ?></td>
                        <td><?= statusBadge($fridge['status']) ?></td>
                        <td class="cell-muted hidden md:table-cell">
                            <?php $ts = timeSince($fridge['last_checked_at']); ?>
                            <?= $ts ? esc($ts) . ' ago' : '—' ?>
                        </td>
                        <td class="hidden md:table-cell">
                            <?php if ($fridge['active']): ?>
                                <span style="font-size: 0.75rem; font-weight: 600; color: var(--bs-fg);">Active</span>
                            <?php else: ?>
                                <span style="font-size: 0.75rem; color: var(--c-muted);">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <a href="<?= site_url('fridges/' . $fridge['id'] . '/status') ?>"
                               style="font-size: 0.75rem; font-weight: 700; color: var(--c-primary); text-decoration: none; letter-spacing: 0.005em;">Status</a>
                            <span style="color: var(--c-border); margin: 0 0.375rem; font-size: 0.75rem;">·</span>
                            <a href="<?= site_url('fridges/' . $fridge['id'] . '/edit') ?>"
                               style="font-size: 0.75rem; color: var(--c-muted); text-decoration: none;">Edit</a>
                            <?php if ($fridge['active']): ?>
                                <span style="color: var(--c-border); margin: 0 0.375rem; font-size: 0.75rem;">·</span>
                                <form method="post"
                                      action="<?= site_url('fridges/' . $fridge['id'] . '/deactivate') ?>"
                                      class="inline"
                                      onsubmit="return confirm('Deactivate this fridge?')">
                                    <?= csrf_field() ?>
                                    <button type="submit"
                                            style="font-size: 0.75rem; color: var(--c-muted); background: none; border: none; padding: 0; cursor: pointer; font-family: inherit;"
                                            onmouseover="this.style.color='var(--be-fg)'"
                                            onmouseout="this.style.color='var(--c-muted)'">Deactivate</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
