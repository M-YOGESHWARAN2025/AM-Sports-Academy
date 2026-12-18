<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int) post('id');
    if (post('action') === 'delete') {
        db()->prepare('DELETE FROM contact_messages WHERE id = ?')->execute([$id]);
        flash('success', 'Message deleted.');
    } else {
        db()->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = ?')->execute([$id]);
        flash('success', 'Marked as read.');
    }
    redirect('messages.php');
}

$adminTitle = 'Messages';
$adminActive = 'messages';
require __DIR__ . '/_top.php';
$rows = db()->query('SELECT * FROM contact_messages ORDER BY id DESC')->fetchAll();
?>
<?php if (!$rows): ?>
    <p class="empty">No messages yet. They appear here when someone uses the contact form.</p>
<?php else: ?>
    <div class="message-list">
        <?php foreach ($rows as $row): ?>
            <article class="panel message<?= $row['is_read'] ? '' : ' is-unread' ?>">
                <header>
                    <div><strong><?= e($row['full_name']) ?></strong> · <a href="tel:<?= e($row['phone']) ?>"><?= e($row['phone']) ?></a><br>
                        <span class="muted"><?= date('j M Y, g:i A', strtotime($row['created_at'])) ?></span></div>
                    <?php if (!$row['is_read']): ?><span class="badge badge-pending">New</span><?php endif; ?>
                </header>
                <p><?= nl2br(e($row['message'])) ?></p>
                <div class="btn-row">
                    <?php if (!$row['is_read']): ?>
                        <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="btn btn-outline btn-sm" type="submit">Mark as read</button></form>
                    <?php endif; ?>
                    <form method="post" data-confirm="Delete this message?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-danger btn-sm" type="submit">Delete</button></form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<script src="../assets/js/main.js"></script>
<?php require __DIR__ . '/_bottom.php'; ?>
