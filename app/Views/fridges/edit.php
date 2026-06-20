<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-lg">
    <div class="mb-6">
        <a href="<?= site_url('fridges') ?>" class="text-sm text-gray-500 hover:text-gray-700">← Fridges</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Fridge</h1>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <form method="post" action="<?= site_url('fridges/' . $fridge['id'] . '/update') ?>">
            <?= csrf_field() ?>
            <?= $this->include('fridges/_form') ?>
            <div class="mt-6 flex gap-3">
                <button type="submit"
                        class="rounded-lg bg-green-700 px-5 py-2 text-sm font-medium text-white hover:bg-green-800">
                    Save Changes
                </button>
                <a href="<?= site_url('fridges') ?>"
                   class="rounded-lg border border-gray-200 px-5 py-2 text-sm text-gray-600 hover:bg-gray-50">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
