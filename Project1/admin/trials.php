<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$statuses = ['pending', 'confirmed', 'completed', 'cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int) post('id');
    if (post('action') === 'delete') {
        db()->prepare('DELETE FROM trial_bookings WHERE id = ?')->execute([$id]);
        flash('success', 'Trial request deleted.');
    } elseif (in_array(post('status'), $statuses, true)) {
        $stmt = db()->prepare('SELECT b.*, s.name AS sport_name, t.days, t.start_time, t.end_time, t.level
                               FROM trial_bookings b
                               JOIN sports s ON s.id = b.sport_id
                               JOIN time_slots t ON t.id = b.time_slot_id
                               WHERE b.id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row && $row['status'] !== post('status')) {
            db()->prepare('UPDATE trial_bookings SET status = ? WHERE id = ?')->execute([post('status'), $id]);
            // Tell the customer by email when the trial is confirmed or cancelled.
            flash('success', 'Trial request ' . trial_ref($id) . ' is now ' . post('status') . '.' . notify_status_change('trial', $row, post('status')));
        }
    }
    redirect('trials.php');
}

$adminTitle = 'Trial requests';
$adminActive = 'trials';
require __DIR__ . '/_top.php';
$rows = db()->query('SELECT b.*, s.name AS sport_name, s.slug AS sport_slug, t.days, t.start_time, t.end_time, t.level
                     FROM trial_bookings b
                     JOIN sports s ON s.id = b.sport_id
                     JOIN time_slots t ON t.id = b.time_slot_id
                     ORDER BY b.trial_date DESC, b.id DESC')->fetchAll();
?>
<?php if (!$rows): ?>
    <p class="empty">No trial requests yet. They appear here when someone books a trial.</p>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>No.</th><th>Name</th><th>Age</th><th>Phone</th><th>Sport and slot</th><th>Trial date</th><th>Status</th><th><span class="sr-only">Delete</span></th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr class="sport-<?= e($row['sport_slug']) ?>">
                    <td data-label="No."><?= trial_ref((int) $row['id']) ?></td>
                    <td data-label="Name"><strong><?= e($row['full_name']) ?></strong></td>
                    <td data-label="Age"><?= (int) $row['age'] ?></td>
                    <td data-label="Phone"><?= e($row['phone']) ?><?= $row['email'] ? '<br><span class="muted">' . e($row['email']) . '</span>' : '' ?></td>
                    <td data-label="Sport and slot"><span class="chip-dot"></span> <?= e($row['sport_name']) ?><br><span class="muted"><?= e(slot_label($row)) ?></span></td>
                    <td data-label="Trial date"><?= date('j M Y', strtotime($row['trial_date'])) ?></td>
                    <td data-label="Status">
                        <form method="post" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <select name="status" aria-label="Status for <?= e($row['full_name']) ?>" class="status-<?= e($row['status']) ?>">
                                <?php foreach ($statuses as $s): ?>
                                    <option value="<?= $s ?>"<?= $row['status'] === $s ? ' selected' : '' ?>><?= ucfirst($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-outline btn-sm" type="submit">Save</button>
                        </form>
                    </td>
                    <td>
                        <form method="post" data-confirm="Delete this trial request?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <input type="hidden" name="action" value="delete">
                            <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<script src="../assets/js/main.js"></script>
<?php require __DIR__ . '/_bottom.php'; ?>
