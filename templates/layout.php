<?php
/**
 * @var string $title
 * @var string $content
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($title ?? 'Form Builder') ?></title>
    <link rel="stylesheet" href="/assets/styles.css" />
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="/" class="brand-link">Form Builder</a>
            <nav class="site-nav">
                <?php if (!empty($_SESSION['user'])): ?>
                    <a class="btn btn-primary" href="/admin">Dashboard</a>
                    <a class="btn btn-danger" href="/admin/logout">Logout</a>
                <?php else: ?>
                    <a class="btn btn-primary" href="/admin/login">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container">
        <?= $content ?>
    </main>

    <footer class="footer">
        <small>Designed and built by Pratik Manusmare</small>
    </footer>
</body>
</html>
