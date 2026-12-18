<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'About Us — AM Sports Academy';
$pageDesc = 'AM Sports Academy is a multi-sport academy for swimming, kung fu, karate, boxing and badminton.';
$active = 'about';
$pillars = [
    ['Train', 'Good habits come first: warm-ups, technique and steady practice in every session.'],
    ['Play', 'Sport should be enjoyed. Games, sparring and rallies keep training lively.'],
    ['Excel', 'With the basics in place, athletes are pushed to go further than they thought they could.'],
];
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <p class="kicker">About us</p>
        <h1 class="headline xl">Build strength. Boost confidence. <span class="gold">Achieve more.</span></h1>
        <p class="lead">AM Sports Academy is a multi-sport academy for swimming, kung fu, karate, boxing and badminton. We believe sport shapes character as much as it shapes fitness.</p>
    </div>
</section>

<section class="section container">
    <p class="kicker">What we stand for</p>
    <div class="pillar-grid">
        <?php foreach ($pillars as $i => [$word, $text]): ?>
            <div class="pillar">
                <span class="pillar-num"><?= sprintf('%02d', $i + 1) ?></span>
                <h2 class="headline lg gold"><?= e($word) ?></h2>
                <p class="muted"><?= e($text) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section band">
    <div class="container split">
        <div>
            <p class="kicker">Our home</p>
            <h2 class="headline lg">Built for five sports</h2>
            <p class="lead">The academy has a lane pool, matted halls for kung fu and karate, a boxing ring and indoor badminton courts, so every discipline trains in the right setting.</p>
            <a class="btn btn-primary" href="sports.php">See our sports</a>
        </div>
        <img src="assets/img/academy-facilities.jpg" alt="The academy building, pool, martial arts halls, boxing ring and badminton courts" width="1672" height="941" loading="lazy" class="framed">
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
