<?php if (($variant ?? '') === 'error'): ?><ul class="errors" role="alert"><li><?= e($message) ?></li></ul>
<?php else: ?><p class="notice" role="status"><?= e($message) ?></p><?php endif; ?>
