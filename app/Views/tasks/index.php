<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-hd">
    <div>
        <h1>Tasks</h1>
        <p class="page-hd__sub">
            <?= count($open) ?> open
            &middot; <?= count($claimed) ?> in progress
            &middot; <?= count($done) ?> done
        </p>
    </div>
    <a href="<?= site_url('tasks/new') ?>" class="btn btn-primary btn-md" style="margin-top: 0.25rem;">
        New Task
    </a>
</div>

<?php $hasAny = !empty($open) || !empty($claimed) || !empty($done); ?>

<?php if (! $hasAny): ?>

    <div class="empty-state">
        <p style="font-size: 1rem; font-weight: 600; color: var(--c-ink); margin-bottom: 0.5rem;">No tasks yet.</p>
        <p style="margin-bottom: 1.25rem;">Post a task so volunteers can see what needs doing and claim the work.</p>
        <a href="<?= site_url('tasks/new') ?>" class="btn btn-primary btn-md">New Task</a>
    </div>

<?php else: ?>

    <?php if (!empty($open)): ?>
        <div class="section-rule">
            <span class="section-rule__label">Open &middot; <?= count($open) ?></span>
            <span class="section-rule__line"></span>
        </div>
        <div class="task-list">
            <?php foreach ($open as $task): ?>
                <div class="task-row">
                    <div class="task-row__type"><?= taskTypeBadge($task['type']) ?></div>
                    <div class="task-row__body">
                        <span class="task-row__desc"><?= esc($task['description']) ?></span>
                        <span class="task-row__fridge"><?= esc($task['fridge_name']) ?></span>
                    </div>
                    <div class="task-row__meta">
                        <span class="task-row__time"><?= esc(timeSince($task['created_at'])) ?> ago</span>
                    </div>
                    <div class="task-row__actions">
                        <a href="<?= site_url('tasks/' . $task['id'] . '/claim') ?>"
                           class="btn btn-primary btn-sm">Claim</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($claimed)): ?>
        <div class="section-rule">
            <span class="section-rule__label">In Progress &middot; <?= count($claimed) ?></span>
            <span class="section-rule__line"></span>
        </div>
        <div class="task-list">
            <?php foreach ($claimed as $task): ?>
                <div class="task-row">
                    <div class="task-row__type"><?= taskTypeBadge($task['type']) ?></div>
                    <div class="task-row__body">
                        <span class="task-row__desc"><?= esc($task['description']) ?></span>
                        <span class="task-row__fridge"><?= esc($task['fridge_name']) ?></span>
                        <?php if ($task['claimed_by_name']): ?>
                            <span class="task-row__who"><?= esc($task['claimed_by_name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="task-row__meta">
                        <span class="task-row__time"><?= esc(timeSince($task['created_at'])) ?> ago</span>
                    </div>
                    <div class="task-row__actions">
                        <form method="post" action="<?= site_url('tasks/' . $task['id'] . '/complete') ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline btn-sm">Mark Done</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($done)): ?>
        <div class="section-rule">
            <span class="section-rule__label">Done &middot; <?= count($done) ?></span>
            <span class="section-rule__line"></span>
        </div>
        <div class="task-list">
            <?php foreach ($done as $task): ?>
                <div class="task-row task-row--done">
                    <div class="task-row__type"><?= taskTypeBadge($task['type']) ?></div>
                    <div class="task-row__body">
                        <span class="task-row__desc"><?= esc($task['description']) ?></span>
                        <span class="task-row__fridge"><?= esc($task['fridge_name']) ?></span>
                        <?php if ($task['claimed_by_name']): ?>
                            <span class="task-row__who">by <?= esc($task['claimed_by_name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="task-row__meta">
                        <?php if ($task['completed_at']): ?>
                            <span class="task-row__time"><?= esc(timeSince($task['completed_at'])) ?> ago</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

<?php endif; ?>

<?= $this->endSection() ?>
