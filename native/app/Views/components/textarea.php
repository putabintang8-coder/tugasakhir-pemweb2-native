<label for="<?= e($id) ?>"><?= e($label) ?></label>
<textarea rows="<?= e($rows ?? 3) ?>" <?php if (isset($maxlength)): ?>maxlength="<?= e($maxlength) ?>"<?php endif; ?> id="<?= e($id) ?>" name="<?= e($name ?? $id) ?>" <?= !empty($required) ? 'required' : '' ?>><?= e($value ?? '') ?></textarea>
