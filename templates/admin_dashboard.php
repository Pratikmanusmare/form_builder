<?php
/**
 * @var array $user
 */
?>
<h1>Admin Dashboard</h1>
<p>Welcome, <?= htmlspecialchars($user['email'] ?? 'admin') ?>!</p>

<p>This is the starting point for the Form Builder admin. From here you can create forms, manage fields, and view submissions.</p>

<ul>
    <li><a href="/admin/forms">Manage Forms</a></li>
</ul>
