<?php
$adminTitle = 'Dashboard';
$adminActive = 'dashboard';
require __DIR__ . '/_top.php';

$count = fn(string $sql): int => (int) db()->query($sql)->fetchColumn();
$cards = [
    ['Registrations', $count('SELECT COUNT(*) FROM registrations'), $count("SELECT COUNT(*) FROM registrations WHERE status = 'pending'") . ' pending', 'registrations.php'],
    ['Trial requests', $count('SELECT COUNT(*) FROM trial_bookings'), $count("SELECT COUNT(*) FROM trial_bookings WHERE status = 'pending'") . ' pending', 'trials.php'],
    ['Time slots', $count('SELECT COUNT(*) FROM time_slots'), 'across ' . $count('SELECT COUNT(*) FROM sports') . ' sports', 'timeslots.php'],
    ['Messages', $count('SELECT COUNT(*) FROM contact_messages'), $count('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0') . ' unread', 'messages.php'],
];
$bySport = db()->query("SELECT s.name, s.slug, COUNT(r.id) AS total
                        FROM sports s LEFT JOIN registrations r ON r.sport_id = s.id AND r.status <> 'rejected'
                        GROUP BY s.id ORDER BY s.id")->fetchAll();
$max = max(1, ...array_map(fn($row) => (int) $row['total'], $bySport));
$recent = db()->query('SELECT r.full_name, r.status, r.created_at, s.name AS sport_name
                       FROM registrations r JOIN sports s ON s.id = r.sport_id
                       ORDER BY r.id DESC LIMIT 5')->fetchAll();
?>
<div class="stat-grid">
    <?php foreach ($cards as [$label, $value, $note, $href]): ?>
        <a class="stat-card" href="<?= $href ?>">
            <span class="stat-label"><?= e($label) ?></span>
            <span class="stat-value"><?= $value ?></span>
            <span class="muted"><?= e($note) ?></span>
        </a>
    <?php endforeach; ?>
</div>

<div class="admin-cols">
    <section class="panel">
        <h2 class="headline sm">Students by sport</h2>
        <ul class="bar-list">
            <?php foreach ($bySport as $row): ?>
                <li class="sport-<?= e($row['slug']) ?>">
                    <span><?= e($row['name']) ?></span>
                    <span class="bar"><span style="width: <?= round((int) $row['total'] / $max * 100) ?>%"></span></span>
                    <strong><?= (int) $row['total'] ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
    <section class="panel">
        <h2 class="headline sm">Latest registrations</h2>
        <?php if (!$recent): ?>
            <p class="muted">No registrations yet.</p>
        <?php else: ?>
            <ul class="recent-list">
                <?php foreach ($recent as $row): ?>
                    <li>
                        <span><strong><?= e($row['full_name']) ?></strong><br><span class="muted"><?= e($row['sport_name']) ?> · <?= date('j M Y', strtotime($row['created_at'])) ?></span></span>
                        <span class="badge badge-<?= e($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>
<?php require __DIR__ . '/_bottom.php'; ?>
