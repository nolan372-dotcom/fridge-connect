<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<a href="<?= site_url('volunteers') ?>" class="back-link">← Volunteers</a>

<div style="max-width: 520px;">
    <div class="page-hd" style="margin-bottom: 1.5rem;">
        <h1><?= esc($volunteer['name']) ?></h1>
    </div>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-error">
            <?php foreach ((array) session()->getFlashdata('errors') as $e): ?>
                <div><?= esc($e) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card" style="padding: 1.75rem;">
        <form method="post" action="<?= site_url('volunteers/' . $volunteer['id'] . '/update') ?>">
            <?= csrf_field() ?>
            <?= $this->include('volunteers/_form') ?>
            <div style="display: flex; gap: 0.625rem; margin-top: 1.75rem;">
                <button type="submit" class="btn btn-primary btn-md">Save Changes</button>
                <a href="<?= site_url('volunteers') ?>" class="btn btn-outline btn-md">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
