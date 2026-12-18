<?php
// Shared page top. Set $pageTitle, $pageDesc and $active before including.
require_once __DIR__ . '/functions.php';
$base = $base ?? '';
$active = $active ?? '';
$pageTitle = $pageTitle ?? SITE_NAME;
$pageDesc = $pageDesc ?? 'Swimming, kung fu, karate, boxing and badminton coaching at AM Sports Academy.';
$sportLinks = [
    'sports' => ['sports.php', 'All Sports', 'Every sport at a glance'],
    'description' => ['description.php', 'Description', 'What each sport trains'],
    'timeslots' => ['timeslots.php', 'Time Slots', 'Batches and timings'],
    'trials' => ['trials.php', 'Trials', 'Book a trial session'],
    'register' => ['register.php', 'Registration', 'Join the academy'],
];
$sportsActive = isset($sportLinks[$active]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <link rel="icon" type="image/png" href="<?= $base ?>assets/img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Condensed:ital,wght@0,600;0,700;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= $base ?>index.php">
            <img src="<?= $base ?>assets/img/logo.png" alt="" width="480" height="320">
            <span class="brand-name"><span class="gold">AM</span> Sports Academy</span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav">
            <span class="nav-toggle-bars" aria-hidden="true"></span>
            <span class="sr-only">Menu</span>
        </button>
        <nav id="main-nav" class="main-nav" aria-label="Main">
            <a href="<?= $base ?>index.php" class="nav-link<?= $active === 'home' ? ' is-active' : '' ?>">Home</a>
            <div class="nav-dropdown">
                <button type="button" class="nav-link nav-drop-btn<?= $sportsActive ? ' is-active' : '' ?>" aria-expanded="false" aria-controls="sports-menu">
                    Sports <span class="caret" aria-hidden="true"></span>
                </button>
                <ul id="sports-menu" class="dropdown-menu">
                    <?php foreach ($sportLinks as $key => [$href, $label, $hint]): ?>
                        <li>
                            <a href="<?= $base . $href ?>"<?= $active === $key ? ' class="is-current" aria-current="page"' : '' ?>>
                                <strong><?= e($label) ?></strong>
                                <small><?= e($hint) ?></small>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <a href="<?= $base ?>about.php" class="nav-link<?= $active === 'about' ? ' is-active' : '' ?>">About Us</a>
            <a href="<?= $base ?>contact.php" class="nav-link<?= $active === 'contact' ? ' is-active' : '' ?>">Contact</a>
            <a href="<?= $base ?>status.php" class="nav-link<?= $active === 'status' ? ' is-active' : '' ?>">Check Status</a>
            <a href="<?= $base ?>register.php" class="btn btn-primary nav-cta">Join Now</a>
        </nav>
    </div>
</header>
<main id="main">
<?php if ($flash = take_flash()): ?>
    <?php if (!empty($flash['ref'])): ?>
        <!-- Pop-up Message Box for Application Reference -->
        <div class="modal-backdrop" id="refModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <div class="modal-dialog">
                <button type="button" class="modal-close" aria-label="Close message box" onclick="closeRefModal()">&times;</button>
                <div class="modal-icon" aria-hidden="true">&#10004;</div>
                <h2 id="modalTitle" class="modal-title">Application Submitted!</h2>
                <p class="modal-desc"><?= e($flash['message']) ?></p>
                
                <div class="modal-ref-box">
                    <span class="modal-ref-label">Your Application Number</span>
                    <div class="modal-ref-code" id="refCode"><?= e($flash['ref']) ?></div>
                    <small class="modal-ref-hint">Please note or copy this number to track your approval status.</small>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" id="btnCopyRef" onclick="copyRefNumber()">
                        <span id="copyText">&#128203; Copy Number</span>
                    </button>
                    <a href="<?= $base ?>status.php?ref=<?= urlencode($flash['ref']) ?>" class="btn btn-primary">Check Status Now</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="container">
            <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
        </div>
    <?php endif; ?>
<?php endif; ?>

