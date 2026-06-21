<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $fromDashboard = service('request')->getGet('from') === 'dashboard'; ?>
<?php $cancelUrl = $fromDashboard ? site_url('/') : site_url('fridges'); ?>

<a href="<?= $cancelUrl ?>" class="back-link"><?= $fromDashboard ? '← Status Board' : '← Fridges' ?></a>

<div style="max-width: 520px;">
    <div class="page-hd" style="margin-bottom: 1.5rem;">
        <h1><?= esc($fridge['name']) ?></h1>
    </div>

    <div class="card" style="padding: 1.75rem;">
        <form method="post" action="<?= site_url('fridges/' . $fridge['id'] . '/update') ?>">
            <?= csrf_field() ?>
            <?= $this->include('fridges/_form') ?>
            <div style="display: flex; gap: 0.625rem; margin-top: 1.75rem;">
                <button type="submit" class="btn btn-primary btn-md">Save Changes</button>
                <a href="<?= $cancelUrl ?>" class="btn btn-outline btn-md">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
