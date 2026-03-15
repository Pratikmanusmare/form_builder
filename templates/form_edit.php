<?php
/**
 * @var array $form
 * @var string $error
 */
?>
<h1>Edit Form</h1>

<p>
    <a class="btn btn-secondary" href="/admin/forms">← Back to forms</a>
</p>

<?php if (!empty($error)): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">Edit form</div>
    <div class="card-body">
        <form method="post" action="/admin/forms/<?= $form['id'] ?>/edit">
            <input type="hidden" name="csrf_token" value="<?= \App\Helpers::generateCsrfToken() ?>" />

            <div class="form-group">
                <label>Name</label>
                <input name="name" type="text" required value="<?= htmlspecialchars($form['name']) ?>" />
            </div>

            <div class="form-group">
                <label>Slug (public URL identifier)</label>
                <input name="slug" type="text" required value="<?= htmlspecialchars($form['public_slug']) ?>" />
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3"><?= htmlspecialchars($form['description']) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
