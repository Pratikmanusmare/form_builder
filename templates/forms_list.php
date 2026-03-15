<?php
/**
 * @var array $forms
 */
?>
<h1>Forms</h1>

<p><a class="btn btn-primary" href="/admin/forms/create">Create new form</a></p>

<div class="card">
    <div class="card-header">Your Forms</div>
    <div class="card-body">
        <?php if (empty($forms)): ?>
            <p>No forms yet.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($forms as $form): ?>
                        <tr>
                            <td><?= htmlspecialchars($form['name']) ?></td>
                            <td><?= htmlspecialchars($form['public_slug']) ?></td>
                            <td>
                                <a class="btn btn-secondary" href="/admin/forms/<?= $form['id'] ?>/submissions">Submissions</a>
                                <a class="btn btn-secondary" href="/admin/forms/<?= $form['id'] ?>/fields">Fields</a>
                                <a class="btn btn-secondary" href="/admin/forms/<?= $form['id'] ?>/edit">Edit</a>
                                <a class="btn btn-danger" href="/admin/forms/<?= $form['id'] ?>/delete" onclick="return confirm('Delete form?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
