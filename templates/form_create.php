<?php
/**
 * @var string $error
 */
?>
<h1>Create Form</h1>

<?php if (!empty($error)): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">New form</div>
    <div class="card-body">
        <form method="post" action="/admin/forms/create">
            <input type="hidden" name="csrf_token" value="<?= \App\Helpers::generateCsrfToken() ?>" />

            <div class="form-group">
                <label>Name</label>
                <input name="name" type="text" required />
            </div>

            <div class="form-group">
                <label>Slug (public URL identifier)</label>
                <input name="slug" type="text" required />
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Create</button>
        </form>
    </div>
</div>
