<?php
/**
 * @var array $form
 * @var array $submission
 * @var array $values
 */
?>
<h1>Submission Details</h1>

<p>
    <a class="btn btn-secondary" href="/admin/forms/<?= $form['id'] ?>/submissions">← Back to submissions</a>
</p>

<div class="card">
    <div class="card-header">Submitted at</div>
    <div class="card-body">
        <p><?= htmlspecialchars($submission['submitted_at']) ?></p>
    </div>
</div>

<div class="card">
    <div class="card-header">Values</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Field</th>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($values as $value): ?>
                    <tr>
                        <td><?= htmlspecialchars($value['label']) ?></td>
                        <td>
                            <?php if (is_string($value['value']) && strpos($value['value'], 'uploads/') === 0): ?>
                                <a href="<?= htmlspecialchars($value['value']) ?>" target="_blank" rel="noopener">Download</a>
                            <?php else: ?>
                                <?= nl2br(htmlspecialchars($value['value'])) ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
