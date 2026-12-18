<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contact — AM Sports Academy';
$pageDesc = 'Get in touch with AM Sports Academy about swimming, kung fu, karate, boxing and badminton training.';
$active = 'contact';

$form = ['full_name' => '', 'phone' => '', 'message' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach (array_keys($form) as $key) {
        $form[$key] = post($key);
    }
    if ($form['full_name'] === '' || mb_strlen($form['full_name']) > 100) {
        $errors['full_name'] = 'Enter your name.';
    }
    if (!valid_phone($form['phone'])) {
        $errors['phone'] = 'Enter a 10-digit phone number.';
    }
    if ($form['message'] === '' || mb_strlen($form['message']) > 1000) {
        $errors['message'] = 'Write a message of up to 1000 characters.';
    }
    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO contact_messages (full_name, phone, message) VALUES (?, ?, ?)');
        $stmt->execute([$form['full_name'], $form['phone'], $form['message']]);
        flash('success', 'Thanks, ' . $form['full_name'] . '. Your message has been sent and we will call you back.');
        redirect('contact.php');
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <p class="kicker">Contact</p>
        <h1 class="headline xl">Let's get you <span class="gold">started</span></h1>
        <p class="lead">Questions about a sport or how to join? Call, visit, or leave a message below.</p>
    </div>
</section>

<section class="section container form-layout">
    <form method="post" action="contact.php" class="form-card" novalidate>
        <?= csrf_field() ?>
        <?php if ($errors): ?><div class="alert alert-error" role="alert">Please fix the highlighted fields and send the form again.</div><?php endif; ?>
        <h2 class="headline sm">Send a message</h2>
        <div class="field-grid">
            <div class="field">
                <label for="full_name">Your name</label>
                <input id="full_name" name="full_name" type="text" maxlength="100" required value="<?= e($form['full_name']) ?>">
                <?php if (isset($errors['full_name'])): ?><p class="field-error"><?= e($errors['full_name']) ?></p><?php endif; ?>
            </div>
            <div class="field">
                <label for="phone">Phone number</label>
                <input id="phone" name="phone" type="tel" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required value="<?= e($form['phone']) ?>">
                <?php if (isset($errors['phone'])): ?><p class="field-error"><?= e($errors['phone']) ?></p><?php endif; ?>
            </div>
            <div class="field field-wide">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" maxlength="1000" required><?= e($form['message']) ?></textarea>
                <?php if (isset($errors['message'])): ?><p class="field-error"><?= e($errors['message']) ?></p><?php endif; ?>
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-lg">Send message</button>
    </form>

    <aside class="side-card">
        <h2 class="headline sm">Phone</h2>
        <p><a class="big-link" href="tel:<?= e(SITE_PHONE) ?>"><?= e(SITE_PHONE) ?></a></p>
        <hr>
        <h2 class="headline sm">Visit us</h2>
        <p class="big-link"><?= e(SITE_ADDRESS) ?></p>
    </aside>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
