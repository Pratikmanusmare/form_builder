<?php
/**
 * @var array $form
 */
?>
<div class="card">
    <div class="card-header">Thank you!</div>
    <div class="card-body">
        <p>Your response to "<?= htmlspecialchars($form['name']) ?>" has been recorded.</p>
        <p><a class="btn btn-primary" href="/form/<?= htmlspecialchars($form['public_slug']) ?>">Submit another response</a></p>
    </div>
</div>
