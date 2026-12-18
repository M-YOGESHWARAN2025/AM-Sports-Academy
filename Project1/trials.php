<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Trials — AM Sports Academy';
$pageDesc = 'Book a trial session at AM Sports Academy before you register.';
$active = 'trials';

$form = [
    'full_name' => '', 'age' => '', 'phone' => '', 'email' => '', 'trial_date' => '',
    'sport_id' => (int) ($_GET['sport'] ?? 0), 'time_slot_id' => 0,
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach (['full_name', 'age', 'phone', 'email', 'trial_date'] as $key) {
        $form[$key] = post($key);
    }
    $form['sport_id'] = (int) post('sport_id');
    $form['time_slot_id'] = (int) post('time_slot_id');

    if ($form['full_name'] === '' || mb_strlen($form['full_name']) > 100) {
        $errors['full_name'] = 'Enter your full name.';
    }
    if (!ctype_digit($form['age']) || (int) $form['age'] < 3 || (int) $form['age'] > 100) {
        $errors['age'] = 'Enter an age between 3 and 100.';
    }
    if (!valid_phone($form['phone'])) {
        $errors['phone'] = 'Enter a 10-digit phone number.';
    }
    if ($form['email'] !== '' && (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 150)) {
        $errors['email'] = 'Enter a valid email, or leave it empty.';
    }
    if (!valid_date($form['trial_date']) || $form['trial_date'] < date('Y-m-d')) {
        $errors['trial_date'] = 'Choose today or a later date.';
    }
    if (!find_sport($form['sport_id'])) {
        $errors['sport_id'] = 'Choose a sport.';
    }
    $stmt = db()->prepare('SELECT id FROM time_slots WHERE id = ? AND sport_id = ?');
    $stmt->execute([$form['time_slot_id'], $form['sport_id']]);
    if (!isset($errors['sport_id']) && !$stmt->fetch()) {
        $errors['time_slot_id'] = 'Choose a time slot for this sport.';
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO trial_bookings (full_name, age, phone, email, sport_id, time_slot_id, trial_date)
                               VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$form['full_name'], (int) $form['age'], $form['phone'], $form['email'] !== '' ? $form['email'] : null, $form['sport_id'], $form['time_slot_id'], $form['trial_date']]);
        $ref = trial_ref((int) db()->lastInsertId());
        flash('success', 'Your trial request for ' . date('j M Y', strtotime($form['trial_date'])) . ' has been booked successfully.', $ref);
        redirect('trials.php');
    }
}

$sports = all_sports();
$slots = all_slots();
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <p class="kicker">Trials</p>
        <h1 class="headline xl">Try it <span class="gold">first</span></h1>
        <p class="lead">Book a trial session, meet the coaches and see the training space before you register.</p>
    </div>
</section>

<section class="section container form-layout">
    <form method="post" action="trials.php" class="form-card" novalidate>
        <?= csrf_field() ?>
        <?php if ($errors): ?><div class="alert alert-error" role="alert">Please fix the highlighted fields and send the form again.</div><?php endif; ?>
        <h2 class="headline sm">Book a trial session</h2>
        <div class="field-grid">
            <div class="field">
                <label for="full_name">Full name</label>
                <input id="full_name" name="full_name" type="text" maxlength="100" required value="<?= e($form['full_name']) ?>">
                <?php if (isset($errors['full_name'])): ?><p class="field-error"><?= e($errors['full_name']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="age">Age</label>
                <input id="age" name="age" type="number" min="3" max="100" required value="<?= e($form['age']) ?>">
                <?php if (isset($errors['age'])): ?><p class="field-error"><?= e($errors['age']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="phone">Phone number</label>
                <input id="phone" name="phone" type="tel" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required value="<?= e($form['phone']) ?>">
                <?php if (isset($errors['phone'])): ?><p class="field-error"><?= e($errors['phone']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="email">Email <span class="optional">(optional, for the confirmation)</span></label>
                <input id="email" name="email" type="email" maxlength="150" value="<?= e($form['email']) ?>">
                <?php if (isset($errors['email'])): ?><p class="field-error"><?= e($errors['email']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="trial_date">Preferred date</label>
                <input id="trial_date" name="trial_date" type="date" min="<?= date('Y-m-d') ?>" required value="<?= e($form['trial_date']) ?>">
                <?php if (isset($errors['trial_date'])): ?><p class="field-error"><?= e($errors['trial_date']) ?></p><?php endif; ?>
            </div>
            <?php include __DIR__ . '/includes/slot_fields.php'; ?>
        </div>
        <button type="submit" class="btn btn-primary btn-lg">Request trial</button>
    </form>

    <aside class="side-card">
        <h2 class="headline sm">What to expect</h2>
        <ul class="check-list">
            <li>Join one session of the batch you choose</li>
            <li>Meet the coach and ask questions</li>
            <li>Register afterwards if you like it</li>
        </ul>
        <hr>
        <a class="btn btn-outline" href="register.php">Go to registration</a>
    </aside>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
