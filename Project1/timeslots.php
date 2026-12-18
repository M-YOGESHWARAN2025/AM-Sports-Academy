<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Time Slots — AM Sports Academy';
$pageDesc = 'Batch timings for swimming, kung fu, karate, boxing and badminton at AM Sports Academy.';
$active = 'timeslots';
$sports = all_sports();
$selected = isset($_GET['sport']) ? find_sport((int) $_GET['sport']) : null;
$slots = all_slots($selected ? (int) $selected['id'] : null);
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <p class="kicker">Time slots</p>
        <h1 class="headline xl">Pick a <span class="gold">batch</span></h1>
        <p class="lead">Choose a sport to see its timings and how many seats are still open.</p>
        <nav class="chip-row" aria-label="Filter by sport">
            <a class="chip<?= $selected ? '' : ' is-on' ?>" href="timeslots.php">All sports</a>
            <?php foreach ($sports as $sport): ?>
                <a class="chip sport-<?= e($sport['slug']) ?><?= $selected && $selected['id'] === $sport['id'] ? ' is-on' : '' ?>"
                   href="timeslots.php?sport=<?= (int) $sport['id'] ?>"><span class="chip-dot"></span><?= e($sport['name']) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</section>

<section class="section container">
    <?php if (!$slots): ?>
        <p class="empty">No time slots have been added yet. Please check back soon.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                <tr><th>Sport</th><th>Days</th><th>Time</th><th>Level</th><th>Seats left</th><th><span class="sr-only">Action</span></th></tr>
                </thead>
                <tbody>
                <?php foreach ($slots as $slot): $left = max(0, (int) $slot['seats_left']); ?>
                    <tr class="sport-<?= e($slot['sport_slug']) ?>">
                        <td data-label="Sport"><span class="chip-dot"></span> <strong><?= e($slot['sport_name']) ?></strong></td>
                        <td data-label="Days"><?= e($slot['days']) ?></td>
                        <td data-label="Time"><?= e(slot_time($slot)) ?></td>
                        <td data-label="Level"><?= e($slot['level']) ?></td>
                        <td data-label="Seats left">
                            <?php if ($left > 0): ?>
                                <span class="badge badge-ok"><?= $left ?> of <?= (int) $slot['capacity'] ?></span>
                            <?php else: ?>
                                <span class="badge badge-bad">Full</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($left > 0): ?>
                                <a class="btn btn-primary btn-sm" href="register.php?sport=<?= (int) $slot['sport_id'] ?>&amp;slot=<?= (int) $slot['id'] ?>">Register</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
