<?php
// Sport + time slot pickers shared by the registration and trial forms.
// Expects $sports, $slots, $form (current values) and $errors.
?>
<div class="field">
    <label for="sport_id">Sport</label>
    <select id="sport_id" name="sport_id" required data-sport-select>
        <option value="">Choose a sport</option>
        <?php foreach ($sports as $sport): ?>
            <option value="<?= (int) $sport['id'] ?>"<?= (int) $form['sport_id'] === (int) $sport['id'] ? ' selected' : '' ?>><?= e($sport['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($errors['sport_id'])): ?><p class="field-error"><?= e($errors['sport_id']) ?></p><?php endif; ?>
</div>
<div class="field">
    <label for="time_slot_id">Time slot</label>
    <select id="time_slot_id" name="time_slot_id" required data-slot-select>
        <option value="">Choose a time slot</option>
        <?php foreach ($slots as $slot): $full = (int) $slot['seats_left'] <= 0 && !empty($blockFullSlots); ?>
            <option value="<?= (int) $slot['id'] ?>" data-sport="<?= (int) $slot['sport_id'] ?>"
                <?= (int) $form['time_slot_id'] === (int) $slot['id'] ? ' selected' : '' ?><?= $full ? ' disabled' : '' ?>>
                <?= e($slot['sport_name'] . ' — ' . slot_label($slot)) ?><?= $full ? ' — Full' : '' ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($errors['time_slot_id'])): ?><p class="field-error"><?= e($errors['time_slot_id']) ?></p><?php endif; ?>
</div>
