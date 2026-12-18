<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Sport Descriptions — AM Sports Academy';
$pageDesc = 'What each sport at AM Sports Academy trains and what you will work on.';
$active = 'description';
$sports = all_sports();
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <p class="kicker">Description</p>
        <h1 class="headline xl">What you will <span class="gold">train</span></h1>
        <p class="lead">A closer look at each sport: how sessions run and the skills you will work on.</p>
        <nav class="chip-row" aria-label="Jump to a sport">
            <?php foreach ($sports as $sport): ?>
                <a class="chip sport-<?= e($sport['slug']) ?>" href="#<?= e($sport['slug']) ?>"><span class="chip-dot"></span><?= e($sport['name']) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</section>

<section class="section container stack">
    <?php foreach ($sports as $i => $sport): ?>
        <article id="<?= e($sport['slug']) ?>" class="detail-card sport-<?= e($sport['slug']) ?>">
            <span class="sport-num big"><?= sprintf('%02d', $i + 1) ?></span>
            <div>
                <h2 class="headline lg"><?= e($sport['name']) ?></h2>
                <p class="sport-tag"><?= e($sport['tagline']) ?></p>
                <p class="muted"><?= e($sport['description']) ?></p>
                <div class="btn-row">
                    <a class="btn btn-primary" href="register.php?sport=<?= (int) $sport['id'] ?>">Register</a>
                    <a class="btn btn-outline" href="trials.php?sport=<?= (int) $sport['id'] ?>">Book a trial</a>
                    <a class="btn btn-ghost" href="timeslots.php?sport=<?= (int) $sport['id'] ?>">Time slots</a>
                </div>
            </div>
            <ul class="check-list">
                <?php foreach (preg_split('/\R/', $sport['focus']) as $point): ?>
                    <?php if (trim($point) !== ''): ?><li><?= e(trim($point)) ?></li><?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </article>
    <?php endforeach; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
