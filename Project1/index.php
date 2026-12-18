<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'AM Sports Academy — Train · Play · Excel';
$active = 'home';
$sports = all_sports();
$slides = [
    ['academy-hero.jpg', 'AM Sports Academy — Train, Play, Excel'],
    ['sports-lineup.jpg', 'Athletes in swimming, kung fu, karate, boxing and badminton'],
    ['academy-facilities.jpg', 'The academy building, pool, martial arts halls, boxing ring and badminton courts'],
];
$steps = [
    ['Description', 'Read what each sport trains and who it suits.', 'description.php'],
    ['Time Slots', 'Check the batches and pick a timing that fits.', 'timeslots.php'],
    ['Trials', 'Book a trial session and meet the coaches.', 'trials.php'],
    ['Registration', 'Fill in the form and reserve your seat.', 'register.php'],
];
include __DIR__ . '/includes/header.php';
?>
<section class="slider" aria-roledescription="carousel" aria-label="Academy highlights">
    <div class="slides">
        <?php foreach ($slides as $i => [$file, $alt]): ?>
            <img src="assets/img/<?= e($file) ?>" alt="<?= e($alt) ?>" width="1672" height="941"
                 class="slide<?= $i === 0 ? ' is-active' : '' ?>"<?= $i === 0 ? ' fetchpriority="high"' : ' loading="lazy"' ?>>
        <?php endforeach; ?>
    </div>
    <div class="slider-controls">
        <button type="button" class="slider-btn" data-slider="prev" aria-label="Previous slide">&#10094;</button>
        <button type="button" class="slider-btn" data-slider="toggle" aria-label="Pause slides">&#10074;&#10074;</button>
        <button type="button" class="slider-btn" data-slider="next" aria-label="Next slide">&#10095;</button>
    </div>
    <div class="slider-dots">
        <?php foreach ($slides as $i => $_): ?>
            <button type="button" class="dot<?= $i === 0 ? ' is-active' : '' ?>" data-slide="<?= $i ?>"
                    aria-label="Show slide <?= $i + 1 ?> of <?= count($slides) ?>"></button>
        <?php endforeach; ?>
    </div>
</section>

<section class="hero">
    <div class="container">
        <p class="kicker">Train · Play · Excel</p>
        <h1 class="headline xl">Five sports. <span class="gold">One academy.</span></h1>
        <p class="lead">AM Sports Academy brings swimming, kung fu, karate, boxing and badminton together under one roof, with dedicated spaces for each.</p>
        <div class="btn-row">
            <a class="btn btn-primary btn-lg" href="register.php">Register now</a>
            <a class="btn btn-outline btn-lg" href="trials.php">Book a trial</a>
        </div>
    </div>
</section>

<section class="section container">
    <p class="kicker">Our sports</p>
    <h2 class="headline lg">Pick your arena</h2>
    <div class="sport-grid">
        <?php foreach ($sports as $i => $sport): ?>
            <a class="sport-card sport-<?= e($sport['slug']) ?>" href="description.php#<?= e($sport['slug']) ?>">
                <span class="sport-num"><?= sprintf('%02d', $i + 1) ?></span>
                <h3 class="headline md"><?= e($sport['name']) ?></h3>
                <p class="sport-tag"><?= e($sport['tagline']) ?></p>
                <p class="muted"><?= e($sport['summary']) ?></p>
                <span class="card-more">Learn more &rarr;</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section band">
    <div class="container">
        <p class="kicker">How to join</p>
        <h2 class="headline lg">Four steps to your first session</h2>
        <ol class="steps">
            <?php foreach ($steps as $i => [$title, $text, $href]): ?>
                <li>
                    <a href="<?= e($href) ?>">
                        <span class="step-num"><?= $i + 1 ?></span>
                        <h3 class="headline sm"><?= e($title) ?></h3>
                        <p class="muted"><?= e($text) ?></p>
                    </a>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="section container split">
    <img src="assets/img/academy-facilities.jpg" alt="The academy building, pool, martial arts halls, boxing ring and badminton courts" width="1672" height="941" loading="lazy" class="framed">
    <div>
        <p class="kicker">The setup</p>
        <h2 class="headline lg">A space for every sport</h2>
        <p class="lead">A lane pool, matted halls for kung fu and karate, a boxing ring and indoor badminton courts — each sport trains in a space made for it.</p>
        <a class="text-link" href="about.php">About the academy &rarr;</a>
    </div>
</section>

<section class="section container">
    <div class="promise-grid">
        <div class="promise"><h3 class="headline md">Build strength</h3><p class="muted">Structured sessions that develop fitness, technique and stamina.</p></div>
        <div class="promise"><h3 class="headline md">Boost confidence</h3><p class="muted">Every milestone, from a first lap to a first bout, is earned and celebrated.</p></div>
        <div class="promise"><h3 class="headline md">Achieve more</h3><p class="muted">Clear goals and steady practice that carry over beyond the sport.</p></div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
