<?php
/**
 * @var string $error
 */
?>
<h1>Admin Login</h1>

<?php if (!empty($error)): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">Sign in</div>
    <div class="card-body">
        <form method="post" action="/admin/login">
            <input type="hidden" name="csrf_token" value="<?= \App\Helpers::generateCsrfToken() ?>" />

            <div class="form-group">
                <label>Email</label>
                <input class="" type="email" name="email" required />
            </div>

            <div class="form-group">
                <label>Password</label>
                <input class="" type="password" name="password" required />
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>
</div>
