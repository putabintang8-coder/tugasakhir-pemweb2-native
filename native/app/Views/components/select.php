<div class="field"><label for="<?= e($id) ?>"><?= e($label) ?></label>
<select id="<?= e($id) ?>" name="<?= e($name ?? $id) ?>" <?= !empty($required) ? 'required' : '' ?>>
<?php foreach ($options as $key=>$text): ?><option value="<?= e($key) ?>" <?= (string)$key === (string)($value ?? '') ? 'selected' : '' ?>><?= e($text) ?></option><?php endforeach; ?>
</select>
</div>
