<details><summary><?php component('icon',['name'=>'bell']); ?> Notifikasi <span class="badge internal"><?= e($unread ?? 0) ?> belum dibaca</span></summary>
<div class="card"><?php if (empty($items)): component('empty-state',['title'=>'Belum ada notifikasi']); else: ?>
<ul><?php foreach (array_slice($items,0,5) as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul><?php endif; ?></div></details>
