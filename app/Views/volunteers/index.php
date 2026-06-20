<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-hd">
    <div>
        <h1>Volunteers</h1>
        <p class="page-hd__sub"><?= count($volunteers) ?> volunteer<?= count($volunteers) !== 1 ? 's' : '' ?></p>
    </div>
    <a href="<?= site_url('volunteers/new') ?>" class="btn btn-primary btn-md" style="margin-top: 0.25rem;">
        Add Volunteer
    </a>
</div>

<?php if (empty($volunteers)): ?>
    <div class="empty-state">
        <p style="font-size: 1rem; font-weight: 600; color: var(--c-ink); margin-bottom: 0.5rem;">No volunteers yet.</p>
        <p style="margin-bottom: 1.25rem;">Add a volunteer to start coordinating tasks.</p>
        <a href="<?= site_url('volunteers/new') ?>" class="btn btn-primary btn-md">Add Volunteer</a>
    </div>
<?php else: ?>
    <div class="card" style="overflow: hidden;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th class="hidden sm:table-cell">Contact</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($volunteers as $v): ?>
                    <tr style="<?= $v['status'] === 'inactive' ? 'opacity: 0.45;' : '' ?>">
                        <td>
                            <span style="font-weight: 600; letter-spacing: -0.01em;"><?= esc($v['name']) ?></span>
                            <?php if ($v['notes']): ?>
                                <span class="cell-muted" style="display: block; font-size: 0.75rem; margin-top: 0.125rem;"><?= esc($v['notes']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="cell-muted hidden sm:table-cell">
                            <?php if ($v['email']): ?>
                                <span style="display: block;"><?= esc($v['email']) ?></span>
                            <?php endif; ?>
                            <?php if ($v['phone']): ?>
                                <span style="display: block;"><?= esc($v['phone']) ?></span>
                            <?php endif; ?>
                            <?php if (! $v['email'] && ! $v['phone']): ?>
                                <span style="color: var(--c-border);">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($v['status'] === 'active'): ?>
                                <span style="font-size: 0.75rem; font-weight: 600; color: var(--bs-fg);">Active</span>
                            <?php else: ?>
                                <span style="font-size: 0.75rem; color: var(--c-muted);">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <a href="<?= site_url('volunteers/' . $v['id'] . '/edit') ?>"
                               style="font-size: 0.75rem; color: var(--c-muted); text-decoration: none;">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
