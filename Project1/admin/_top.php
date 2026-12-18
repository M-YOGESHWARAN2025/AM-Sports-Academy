<?php
// Shared top of every admin page. Set $adminTitle and $adminActive first.
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$adminTabs = [
    'dashboard' => ['index.php', 'Dashboard'],
    'registrations' => ['registrations.php', 'Registrations'],
    'trials' => ['trials.php', 'Trials'],
    'timeslots' => ['timeslots.php', 'Time Slots'],
    'messages' => ['messages.php', 'Messages'],
    'password' => ['password.php', 'Password'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= e($adminTitle) ?> — AM Sports Academy Admin</title>
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Condensed:ital,wght@0,600;0,700;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin">
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">
            <img src="../assets/img/logo.png" alt="" width="480" height="320">
            <span class="brand-name"><span class="gold">AM</span> Admin</span>
        </a>
        <div class="admin-user">
            <span class="muted">Signed in as <?= e($_SESSION['admin_name'] ?? '') ?></span>
            <a class="btn btn-ghost btn-sm" href="../index.php">View site</a>
            <form method="post" action="logout.php"><?= csrf_field() ?><button class="btn btn-outline btn-sm" type="submit">Sign out</button></form>
        </div>
    </div>
    <nav class="admin-tabs container" aria-label="Admin">
        <?php foreach ($adminTabs as $key => [$href, $label]): ?>
            <a href="<?= $href ?>"<?= $adminActive === $key ? ' class="is-active" aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
</header>
<main id="main" class="container admin-main">
    <h1 class="headline lg"><?= e($adminTitle) ?></h1>
<?php if ($flash = take_flash()): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>
