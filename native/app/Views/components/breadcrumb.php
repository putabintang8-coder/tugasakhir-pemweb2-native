<nav class="section-links" aria-label="Jejak halaman"><?php foreach ($items as $item): ?>
<?php if (isset($item['href'])): ?><a href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a><?php component('icon',['name'=>'arrow']); ?>
<?php else: ?><span aria-current="page"><?= e($item['label']) ?></span><?php endif; endforeach; ?></nav>
