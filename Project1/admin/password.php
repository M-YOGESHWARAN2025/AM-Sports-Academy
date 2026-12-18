<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $current = (string) ($_POST['current_password'] ?? '');
    $new = (string) ($_POST['new_password'] ?? '');
    $stmt = db()->prepare('SELECT password_hash FROM admins WHERE id = ?');
    $stmt->execute([$_SESSION['admin_id']]);
    if (!password_verify($current, (string) $stmt->fetchColumn())) {
        $errors[] = 'The current password is not correct.';
    }
    if (strlen($new) < 8) {
        $errors[] = 'The new password needs at least 8 characters.';
    }
    if ($new !== (string) ($_POST['confirm_password'] ?? '')) {
        $errors[] = 'The two new passwords do not match.';
    }
    if (!$errors) {
        db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
        flash('success', 'Password changed.');
        redirect('password.php');
    }
}

$adminTitle = 'Change password';
$adminActive = 'password';
require __DIR__ . '/_top.php';
?>
<section class="panel narrow">
    <?php foreach ($errors as $error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post">
        <?= csrf_field() ?>
        <div class="field"><label for="current_password">Current password</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required></div>
        <div class="field"><label for="new_password">New password</label><input id="new_password" name="new_password" type="password" autocomplete="new-password" minlength="8" required></div>
        <div class="field"><label for="confirm_password">Repeat new password</label><input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" minlength="8" required></div>
        <button class="btn btn-primary" type="submit">Change password</button>
    </form>
</section>
<?php require __DIR__ . '/_bottom.php'; ?>
