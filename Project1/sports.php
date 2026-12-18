<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'All Sports — AM Sports Academy';
$pageDesc = 'Swimming, kung fu, karate, boxing and badminton at AM Sports Academy.';
$active = 'sports';
$sports = all_sports();
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <p class="kicker">Our sports</p>
        <h1 class="headline xl">Find <span class="gold">your sport</span></h1>
        <p class="lead">Five disciplines, each with its own training space and its own way of building strength and confidence.</p>
        <img src="assets/img/sports-lineup.jpg" alt="Athletes in swimming, kung fu, karate, boxing and badminton" width="1672" height="941" class="framed hero-img">
    </div>
</section>

<section class="section container">
    <div class="sport-grid">
        <?php foreach ($sports as $i => $sport): ?>
            <article class="sport-card sport-<?= e($sport['slug']) ?>">
                <span class="sport-num"><?= sprintf('%02d', $i + 1) ?></span>
                <h2 class="headline md"><?= e($sport['name']) ?></h2>
                <p class="sport-tag"><?= e($sport['tagline']) ?></p>
                <p class="muted"><?= e($sport['summary']) ?></p>
                <ul class="card-links">
                    <li><a href="description.php#<?= e($sport['slug']) ?>">Description</a></li>
                    <li><a href="timeslots.php?sport=<?= (int) $sport['id'] ?>">Time slots</a></li>
                    <li><a href="trials.php?sport=<?= (int) $sport['id'] ?>">Book a trial</a></li>
                    <li><a href="register.php?sport=<?= (int) $sport['id'] ?>">Register</a></li>
                </ul>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
