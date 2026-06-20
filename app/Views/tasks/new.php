<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<a href="<?= site_url('tasks') ?>" class="back-link">← Tasks</a>

<div style="max-width: 520px;">
    <div class="page-hd" style="margin-bottom: 1.5rem;">
        <h1>New Task</h1>
    </div>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-error">
            <?php foreach ((array) session()->getFlashdata('errors') as $e): ?>
                <div><?= esc($e) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card" style="padding: 1.75rem;">
        <form method="post" action="<?= site_url('tasks/create') ?>">
            <?= csrf_field() ?>

            <div class="field">
                <label for="fridge_id">Fridge <span class="req">*</span></label>
                <select class="select-input" id="fridge_id" name="fridge_id" required>
                    <option value="">Select fridge…</option>
                    <?php foreach ($fridges as $f): ?>
                        <option value="<?= $f['id'] ?>"
                            <?= old('fridge_id') == $f['id'] ? 'selected' : '' ?>>
                            <?= esc($f['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($errors['fridge_id'] ?? null): ?>
                    <span class="field-error"><?= esc($errors['fridge_id']) ?></span>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="type">Task type <span class="req">*</span></label>
                <select class="select-input" id="type" name="type" required>
                    <?php foreach (['restock' => 'Restock', 'clean' => 'Clean', 'repair' => 'Repair', 'other' => 'Other'] as $val => $label): ?>
                        <option value="<?= $val ?>"
                            <?= old('type') === $val ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="description">Description <span class="req">*</span></label>
                <textarea class="textarea" id="description" name="description"
                          rows="3" required
                          placeholder="What needs to be done?"><?= esc(old('description')) ?></textarea>
                <?php if ($errors['description'] ?? null): ?>
                    <span class="field-error"><?= esc($errors['description']) ?></span>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="notes">Notes</label>
                <textarea class="textarea" id="notes" name="notes"
                          rows="2"
                          placeholder="Any additional context (optional)"><?= esc(old('notes')) ?></textarea>
            </div>

            <div style="display: flex; gap: 0.625rem; margin-top: 1.75rem;">
                <button type="submit" class="btn btn-primary btn-md">Post Task</button>
                <a href="<?= site_url('tasks') ?>" class="btn btn-outline btn-md">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
