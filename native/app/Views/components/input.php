<div class="field"><label for="<?= e($id) ?>"><?= e($label) ?></label>
<input type="<?= e($type ?? 'text') ?>" id="<?= e($id) ?>" name="<?= e($name ?? $id) ?>"
    <?= !empty($required) ? 'required' : '' ?> <?= !empty($disabled) ? 'disabled' : '' ?>
    <?php if (isset($autocomplete)): ?>autocomplete="<?= e($autocomplete) ?>"<?php endif; ?>
    <?php if (isset($min)): ?>min="<?= e($min) ?>"<?php endif; ?>
    <?php if (isset($minlength)): ?>minlength="<?= e($minlength) ?>"<?php endif; ?>
    <?php if (isset($maxlength)): ?>maxlength="<?= e($maxlength) ?>"<?php endif; ?>
    <?php if (($type ?? '') !== 'password'): ?>value="<?= e($value ?? '') ?>"<?php endif; ?>
    <?php if (!empty($error)): ?>aria-invalid="true" aria-describedby="<?= e($id) ?>-error"<?php endif; ?>>
<?php if (!empty($error)): ?><small class="field-error" id="<?= e($id) ?>-error"><?= e($error) ?></small><?php endif; ?>
</div>
