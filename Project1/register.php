<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Registration — AM Sports Academy';
$pageDesc = 'Register for swimming, kung fu, karate, boxing or badminton at AM Sports Academy.';
$active = 'register';

$form = [
    'full_name' => '', 'date_of_birth' => '', 'gender' => '', 'guardian_name' => '',
    'phone' => '', 'email' => '', 'address' => '',
    'sport_id' => (int) ($_GET['sport'] ?? 0), 'time_slot_id' => (int) ($_GET['slot'] ?? 0),
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach (['full_name', 'date_of_birth', 'gender', 'guardian_name', 'phone', 'email', 'address'] as $key) {
        $form[$key] = post($key);
    }
    $form['sport_id'] = (int) post('sport_id');
    $form['time_slot_id'] = (int) post('time_slot_id');

    if ($form['full_name'] === '' || mb_strlen($form['full_name']) > 100) {
        $errors['full_name'] = 'Enter the student\'s full name.';
    }
    if (!valid_date($form['date_of_birth']) || $form['date_of_birth'] >= date('Y-m-d')) {
        $errors['date_of_birth'] = 'Enter a valid date of birth.';
    }
    if (!in_array($form['gender'], ['Male', 'Female', 'Other'], true)) {
        $errors['gender'] = 'Choose a gender.';
    }
    if (mb_strlen($form['guardian_name']) > 100) {
        $errors['guardian_name'] = 'That name is too long.';
    }
    if (!valid_phone($form['phone'])) {
        $errors['phone'] = 'Enter a 10-digit phone number.';
    }
    if ($form['email'] !== '' && (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 150)) {
        $errors['email'] = 'Enter a valid email, or leave it empty.';
    }
    if ($form['address'] === '' || mb_strlen($form['address']) > 255) {
        $errors['address'] = 'Enter your address.';
    }
    if (!find_sport($form['sport_id'])) {
        $errors['sport_id'] = 'Choose a sport.';
    }

    if (!$errors) {
        $pdo = db();
        $pdo->beginTransaction();
        // Lock the slot row so two people cannot take the last seat at once.
        $stmt = $pdo->prepare('SELECT * FROM time_slots WHERE id = ? AND sport_id = ? FOR UPDATE');
        $stmt->execute([$form['time_slot_id'], $form['sport_id']]);
        $slot = $stmt->fetch();
        if (!$slot) {
            $errors['time_slot_id'] = 'Choose a time slot for this sport.';
        } else {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE time_slot_id = ? AND status <> 'rejected'");
            $stmt->execute([$slot['id']]);
            if ((int) $stmt->fetchColumn() >= (int) $slot['capacity']) {
                $errors['time_slot_id'] = 'This time slot is full. Please choose another one.';
            }
        }
        if ($errors) {
            $pdo->rollBack();
        } else {
            $stmt = $pdo->prepare('INSERT INTO registrations
                (full_name, date_of_birth, gender, guardian_name, phone, email, address, sport_id, time_slot_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $form['full_name'], $form['date_of_birth'], $form['gender'],
                $form['guardian_name'] !== '' ? $form['guardian_name'] : null,
                $form['phone'], $form['email'] !== '' ? $form['email'] : null,
                $form['address'], $form['sport_id'], $form['time_slot_id'],
            ]);
            $number = (int) $pdo->lastInsertId();
            $pdo->commit();
            $ref = 'AM-' . sprintf('%04d', $number);
            flash('success', 'Thank you, ' . $form['full_name'] . '! Your registration has been submitted successfully.', $ref);
            redirect('register.php');
        }
    }
}

$sports = all_sports();
$slots = all_slots();
$blockFullSlots = true;
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <p class="kicker">Registration</p>
        <h1 class="headline xl">Join the <span class="gold">academy</span></h1>
        <p class="lead">Fill in the student's details, choose a sport and a time slot, and we will reserve the seat.</p>
    </div>
</section>

<section class="section container form-layout">
    <form method="post" action="register.php" class="form-card" novalidate>
        <?= csrf_field() ?>
        <?php if ($errors): ?><div class="alert alert-error" role="alert">Please fix the highlighted fields and send the form again.</div><?php endif; ?>
        <h2 class="headline sm">Student details</h2>
        <div class="field-grid">
            <div class="field">
                <label for="full_name">Full name</label>
                <input id="full_name" name="full_name" type="text" maxlength="100" required value="<?= e($form['full_name']) ?>">
                <?php if (isset($errors['full_name'])): ?><p class="field-error"><?= e($errors['full_name']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="date_of_birth">Date of birth</label>
                <input id="date_of_birth" name="date_of_birth" type="date" max="<?= date('Y-m-d', strtotime('-1 day')) ?>" required value="<?= e($form['date_of_birth']) ?>">
                <?php if (isset($errors['date_of_birth'])): ?><p class="field-error"><?= e($errors['date_of_birth']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" required>
                    <option value="">Choose</option>
                    <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                        <option<?= $form['gender'] === $g ? ' selected' : '' ?>><?= $g ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['gender'])): ?><p class="field-error"><?= e($errors['gender']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="guardian_name">Parent / guardian name <span class="optional">(optional)</span></label>
                <input id="guardian_name" name="guardian_name" type="text" maxlength="100" value="<?= e($form['guardian_name']) ?>">
                <?php if (isset($errors['guardian_name'])): ?><p class="field-error"><?= e($errors['guardian_name']) ?></p><?php endif; ?>
            </div>
        </div>

        <h2 class="headline sm">Contact</h2>
        <div class="field-grid">
            <div class="field">
                <label for="phone">Phone number</label>
                <input id="phone" name="phone" type="tel" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required value="<?= e($form['phone']) ?>">
                <?php if (isset($errors['phone'])): ?><p class="field-error"><?= e($errors['phone']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="email">Email <span class="optional">(optional, for the approval email)</span></label>
                <input id="email" name="email" type="email" maxlength="150" value="<?= e($form['email']) ?>">
                <?php if (isset($errors['email'])): ?><p class="field-error"><?= e($errors['email']) ?></p><?php endif; ?>
            </div>
            <div class="field field-wide">
                <label for="address">Address</label>
                <textarea id="address" name="address" rows="2" maxlength="255" required><?= e($form['address']) ?></textarea>
                <?php if (isset($errors['address'])): ?><p class="field-error"><?= e($errors['address']) ?></p><?php endif; ?>
            </div>
        </div>

        <h2 class="headline sm">Sport and timing</h2>
        <div class="field-grid">
            <?php include __DIR__ . '/includes/slot_fields.php'; ?>
        </div>
        <button type="submit" class="btn btn-primary btn-lg">Submit registration</button>
    </form>

    <aside class="side-card">
        <h2 class="headline sm">Not sure yet?</h2>
        <p class="muted">Try a session first, or look through the timings before you decide.</p>
        <a class="btn btn-outline" href="trials.php">Book a trial</a>
        <a class="btn btn-ghost" href="timeslots.php">See time slots</a>
        <hr>
        <p class="muted">Questions? Call <a href="tel:<?= e(SITE_PHONE) ?>"><?= e(SITE_PHONE) ?></a></p>
    </aside>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
