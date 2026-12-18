<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$statuses = ['pending', 'approved', 'rejected'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int) post('id');
    if (post('action') === 'delete') {
        db()->prepare('DELETE FROM registrations WHERE id = ?')->execute([$id]);
        flash('success', 'Registration deleted.');
    } elseif (in_array(post('status'), $statuses, true)) {
        $stmt = db()->prepare('SELECT r.*, s.name AS sport_name, t.days, t.start_time, t.end_time, t.level
                               FROM registrations r
                               JOIN sports s ON s.id = r.sport_id
                               JOIN time_slots t ON t.id = r.time_slot_id
                               WHERE r.id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row && $row['status'] !== post('status')) {
            db()->prepare('UPDATE registrations SET status = ? WHERE id = ?')->execute([post('status'), $id]);
            // Tell the customer by email when the request is approved or rejected.
            flash('success', 'Registration ' . registration_ref($id) . ' is now ' . post('status') . '.' . notify_status_change('registration', $row, post('status')));
        }
    }
    redirect('registrations.php');
}

$adminTitle = 'Registrations';
$adminActive = 'registrations';
require __DIR__ . '/_top.php';
$rows = db()->query('SELECT r.*, s.name AS sport_name, s.slug AS sport_slug, t.days, t.start_time, t.end_time, t.level
                     FROM registrations r
                     JOIN sports s ON s.id = r.sport_id
                     JOIN time_slots t ON t.id = r.time_slot_id
                     ORDER BY r.id DESC')->fetchAll();
?>
<?php if (!$rows): ?>
    <p class="empty">No registrations yet. They appear here when someone fills in the registration form.</p>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>No.</th><th>Student</th><th>Contact</th><th>Sport and slot</th><th>Received</th><th>Status</th><th><span class="sr-only">Delete</span></th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr class="sport-<?= e($row['sport_slug']) ?>">
                    <td data-label="No."><?= registration_ref((int) $row['id']) ?></td>
                    <td data-label="Student"><strong><?= e($row['full_name']) ?></strong><br>
                        <span class="muted"><?= e($row['gender']) ?> · born <?= date('j M Y', strtotime($row['date_of_birth'])) ?>
                        <?= $row['guardian_name'] ? '<br>Guardian: ' . e($row['guardian_name']) : '' ?></span></td>
                    <td data-label="Contact"><?= e($row['phone']) ?><br><span class="muted"><?= e($row['email']) ?><?= $row['email'] ? '<br>' : '' ?><?= e($row['address']) ?></span></td>
                    <td data-label="Sport and slot"><span class="chip-dot"></span> <?= e($row['sport_name']) ?><br><span class="muted"><?= e(slot_label($row)) ?></span></td>
                    <td data-label="Received"><?= date('j M Y', strtotime($row['created_at'])) ?></td>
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
                        <form method="post" data-confirm="Delete this registration?">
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
