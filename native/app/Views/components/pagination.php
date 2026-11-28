<nav class="pager" aria-label="Paginasi">
<?php if ($current > 1): ?><a href="<?= e($url($current-1)) ?>">← Sebelumnya</a><?php endif; ?>
<span aria-current="page">Halaman <?= e($current) ?> dari <?= e($total) ?></span>
<?php if ($current < $total): ?><a href="<?= e($url($current+1)) ?>">Berikutnya →</a><?php endif; ?></nav>
