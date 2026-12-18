<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$form = ['sport_id' => 0, 'days' => '', 'start_time' => '', 'end_time' => '', 'level' => '', 'capacity' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (post('action') === 'delete') {
        $id = (int) post('id');
        $stmt = db()->prepare('SELECT (SELECT COUNT(*) FROM registrations WHERE time_slot_id = ?) + (SELECT COUNT(*) FROM trial_bookings WHERE time_slot_id = ?)');
        $stmt->execute([$id, $id]);
        if ((int) $stmt->fetchColumn() > 0) {
            flash('error', 'This slot has registrations or trial requests, so it cannot be deleted.');
        } else {
            db()->prepare('DELETE FROM time_slots WHERE id = ?')->execute([$id]);
            flash('success', 'Time slot deleted.');
        }
        redirect('timeslots.php');
    }

    $form = [
        'sport_id' => (int) post('sport_id'), 'days' => post('days'), 'start_time' => post('start_time'),
        'end_time' => post('end_time'), 'level' => post('level'), 'capacity' => post('capacity'),
    ];
    $timeOk = fn(string $t): bool => (bool) preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $t);
    if (!find_sport($form['sport_id'])) {
        $errors[] = 'Choose a sport.';
    }
    if ($form['days'] === '' || mb_strlen($form['days']) > 40) {
        $errors[] = 'Enter the days, for example "Mon – Fri".';
    }
    if (!$timeOk($form['start_time']) || !$timeOk($form['end_time']) || $form['end_time'] <= $form['start_time']) {
        $errors[] = 'Enter a start time and a later end time.';
    }
    if ($form['level'] === '' || mb_strlen($form['level']) > 40) {
        $errors[] = 'Enter a level, for example "Beginner".';
    }
    if (!ctype_digit($form['capacity']) || (int) $form['capacity'] < 1 || (int) $form['capacity'] > 500) {
        $errors[] = 'Enter the number of seats (1 to 500).';
    }
    if (!$errors) {
        db()->prepare('INSERT INTO time_slots (sport_id, days, start_time, end_time, level, capacity) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$form['sport_id'], $form['days'], $form['start_time'], $form['end_time'], $form['level'], (int) $form['capacity']]);
        flash('success', 'Time slot added.');
        redirect('timeslots.php');
    }
}

$adminTitle = 'Time slots';
$adminActive = 'timeslots';
require __DIR__ . '/_top.php';
$sports = all_sports();
$slots = all_slots();
?>
<section class="panel">
    <h2 class="headline sm">Add a time slot</h2>
    <?php foreach ($errors as $error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post" class="slot-form">
        <?= csrf_field() ?>
        <div class="field">
            <label for="sport_id">Sport</label>
            <select id="sport_id" name="sport_id" required>
                <option value="">Choose</option>
                <?php foreach ($sports as $sport): ?>
                    <option value="<?= (int) $sport['id'] ?>"<?= $form['sport_id'] === (int) $sport['id'] ? ' selected' : '' ?>><?= e($sport['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field"><label for="days">Days</label><input id="days" name="days" type="text" maxlength="40" placeholder="Mon – Fri" required value="<?= e($form['days']) ?>"></div>
        <div class="field"><label for="start_time">Starts</label><input id="start_time" name="start_time" type="time" required value="<?= e($form['start_time']) ?>"></div>
        <div class="field"><label for="end_time">Ends</label><input id="end_time" name="end_time" type="time" required value="<?= e($form['end_time']) ?>"></div>
        <div class="field"><label for="level">Level</label><input id="level" name="level" type="text" maxlength="40" placeholder="Beginner" required value="<?= e($form['level']) ?>"></div>
        <div class="field"><label for="capacity">Seats</label><input id="capacity" name="capacity" type="number" min="1" max="500" required value="<?= e($form['capacity']) ?>"></div>
        <button class="btn btn-primary" type="submit">Add slot</button>
    </form>
</section>

<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Sport</th><th>Days</th><th>Time</th><th>Level</th><th>Seats taken</th><th><span class="sr-only">Delete</span></th></tr></thead>
        <tbody>
        <?php foreach ($slots as $slot): ?>
            <tr class="sport-<?= e($slot['sport_slug']) ?>">
                <td data-label="Sport"><span class="chip-dot"></span> <strong><?= e($slot['sport_name']) ?></strong></td>
                <td data-label="Days"><?= e($slot['days']) ?></td>
                <td data-label="Time"><?= e(slot_time($slot)) ?></td>
                <td data-label="Level"><?= e($slot['level']) ?></td>
                <td data-label="Seats taken"><?= (int) $slot['capacity'] - (int) $slot['seats_left'] ?> of <?= (int) $slot['capacity'] ?></td>
                <td>
                    <form method="post" data-confirm="Delete this time slot?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $slot['id'] ?>">
                        <input type="hidden" name="action" value="delete">
                        <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script src="../assets/js/main.js"></script>
<?php require __DIR__ . '/_bottom.php'; ?>
