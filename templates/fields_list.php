<?php
/**
 * @var array $form
 * @var array $fields
 */
?>
<h1>Fields for <?= htmlspecialchars($form['name']) ?></h1>

<p>
    <a class="btn btn-secondary" href="/admin/forms">← Back to forms</a>
    <a class="btn btn-primary" href="/admin/forms/<?= $form['id'] ?>/fields/create">Add field</a>
</p>

<div class="card">
    <div class="card-header">Field list</div>
    <div class="card-body">
        <?php if (empty($fields)): ?>
            <p>No fields defined yet.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Label</th>
                        <th>Type</th>
                        <th>Required</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($fields as $field): ?>
                        <tr>
                            <td><?= htmlspecialchars($field['label']) ?></td>
                            <td><?= htmlspecialchars($field['type']) ?></td>
                            <td><?= $field['required'] ? 'Yes' : 'No' ?></td>
                            <td>
                                <div class="action-group">
                                    <a class="btn btn-secondary" href="/admin/forms/<?= $form['id'] ?>/fields/<?= $field['id'] ?>/move/up">↑</a>
                                    <a class="btn btn-secondary" href="/admin/forms/<?= $form['id'] ?>/fields/<?= $field['id'] ?>/move/down">↓</a>
                                    <a class="btn btn-secondary" href="/admin/forms/<?= $form['id'] ?>/fields/<?= $field['id'] ?>/edit">Edit</a>
                                    <a class="btn btn-danger" href="/admin/forms/<?= $form['id'] ?>/fields/<?= $field['id'] ?>/delete" onclick="return confirm('Delete field?');">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
