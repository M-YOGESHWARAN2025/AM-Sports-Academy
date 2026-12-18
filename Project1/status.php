<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Check Status — AM Sports Academy';
$pageDesc = 'See whether your AM Sports Academy registration or trial request has been approved.';
$active = 'status';

$form = [
    'reference' => strtoupper(trim($_GET['ref'] ?? '')),
    'phone' => ''
];

$errors = [];
$result = null;
$kind = '';
$notFound = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $form['reference'] = strtoupper(post('reference'));
    $form['phone'] = post('phone');

    if (!preg_match('/^(AM|TR)[\s-]?(\d{1,9})$/', $form['reference'], $m)) {
        $errors['reference'] = 'Enter the number you were given, like AM-0001 or TR-0001.';
    }
    if (!valid_phone($form['phone'])) {
        $errors['phone'] = 'Enter the 10-digit phone number you used on the form.';
    }

    if (!$errors) {
        // Both the reference number and the phone must match, so nobody can look up someone else.
        $kind = $m[1] === 'AM' ? 'registration' : 'trial';
        $table = $kind === 'registration' ? 'registrations' : 'trial_bookings';
        $stmt = db()->prepare("SELECT r.*, s.name AS sport_name, s.slug AS sport_slug, t.days, t.start_time, t.end_time, t.level
                               FROM $table r
                               JOIN sports s ON s.id = r.sport_id
                               JOIN time_slots t ON t.id = r.time_slot_id
                               WHERE r.id = ? AND r.phone = ?");
        $stmt->execute([(int) $m[2], $form['phone']]);
        $result = $stmt->fetch() ?: null;
        $notFound = $result === null;
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <p class="kicker">Check Status</p>
        <h1 class="headline xl">Is it <span class="gold">approved?</span></h1>
        <p class="lead">Enter the reference number you got after sending the form, and the phone number you used.</p>
    </div>
</section>

<section class="section container form-layout">
    <div class="status-col">
        <form method="post" action="status.php" class="form-card" novalidate>
            <?= csrf_field() ?>
            <?php if ($notFound): ?>
                <div class="alert alert-error" role="alert">We could not find a request with that reference number and phone number. Check both and try again, or call <?= e(SITE_PHONE) ?>.</div>
            <?php endif; ?>
            <h2 class="headline sm">Find your request</h2>
            <div class="field-grid">
                <div class="field">
                    <label for="reference">Reference number</label>
                    <input id="reference" name="reference" type="text" maxlength="12" placeholder="AM-0001" autocomplete="off" required value="<?= e($form['reference']) ?>">
                    <?php if (isset($errors['reference'])): ?><p class="field-error"><?= e($errors['reference']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="phone">Phone number</label>
                    <input id="phone" name="phone" type="tel" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required value="<?= e($form['phone']) ?>">
                    <?php if (isset($errors['phone'])): ?><p class="field-error"><?= e($errors['phone']) ?></p><?php endif; ?>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Check status</button>
        </form>

        <?php if ($result): ?>
            <?php $ref = $kind === 'registration' ? registration_ref((int) $result['id']) : trial_ref((int) $result['id']); ?>
            <div class="panel status-result sport-<?= e($result['sport_slug']) ?>" role="status">
                <div class="status-head">
                    <div>
                        <p class="kicker"><?= $kind === 'registration' ? 'Registration' : 'Trial request' ?> <?= e($ref) ?></p>
                        <h2 class="headline md"><?= e($result['full_name']) ?></h2>
                    </div>
                    <span class="badge badge-lg badge-<?= e($result['status']) ?>"><?= e(ucfirst($result['status'])) ?></span>
                </div>
                <p class="status-note"><?= e(status_text($kind, $result['status'])) ?></p>
                <dl class="status-facts">
                    <div><dt>Sport</dt><dd><span class="chip-dot"></span> <?= e($result['sport_name']) ?></dd></div>
                    <div><dt>Batch</dt><dd><?= e(slot_label($result)) ?></dd></div>
                    <?php if ($kind === 'trial'): ?>
                        <div><dt>Trial date</dt><dd><?= date('j M Y', strtotime($result['trial_date'])) ?></dd></div>
                    <?php endif; ?>
                    <div><dt>Sent on</dt><dd><?= date('j M Y', strtotime($result['created_at'])) ?></dd></div>
                </dl>
            </div>
        <?php endif; ?>
    </div>

    <aside class="side-card">
        <h2 class="headline sm">Where is my number?</h2>
        <p class="muted">It is shown right after you send the form. Registrations start with <strong>AM-</strong> and trial requests start with <strong>TR-</strong>.</p>
        <hr>
        <p class="muted">Lost it? Call <a href="tel:<?= e(SITE_PHONE) ?>"><?= e(SITE_PHONE) ?></a> and we will tell you.</p>
    </aside>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
