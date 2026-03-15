<?php
/**
 * @var array $form
 * @var array $submissions
 */
?>
<h1>Submissions for <?= htmlspecialchars($form['name']) ?></h1>

<p>
    <a class="btn btn-secondary" href="/admin/forms">← Back to forms</a>
    <a class="btn btn-primary" href="/admin/forms/<?= $form['id'] ?>/submissions/export">Export CSV</a>
</p>

<div class="card">
    <div class="card-header">Submissions</div>
    <div class="card-body">
        <?php if (empty($submissions)): ?>
            <p>No submissions yet.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Submitted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($submissions as $submission): ?>
                        <tr>
                            <td><?= htmlspecialchars($submission['submitted_at']) ?></td>
                            <td>
                                <a class="btn btn-secondary" href="/admin/forms/<?= $form['id'] ?>/submissions/<?= $submission['id'] ?>">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
