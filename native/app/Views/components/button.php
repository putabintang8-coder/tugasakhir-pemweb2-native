<button type="<?= e($type ?? 'button') ?>" class="<?= e(match ($variant ?? 'primary') { 'danger'=>'danger', 'secondary'=>'revoke', default=>'action' }) ?>"
    <?= !empty($disabled) || !empty($loading) ? 'disabled' : '' ?>
    <?php if (!empty($loading)): ?>aria-busy="true"<?php endif; ?>
    <?php if (isset($dialog)): ?>data-dialog="<?= e($dialog) ?>"<?php endif; ?>
    <?php if (isset($close)): ?>data-close<?php endif; ?>>
    <?= e($label) ?>
</button>
