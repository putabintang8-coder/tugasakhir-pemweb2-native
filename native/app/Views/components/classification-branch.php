<ul class="tree"><?php foreach ($branches[$parent] ?? [] as $node): ?>
    <li><div class="tree-row"><div><strong><?= e($node['code']) ?></strong> · <?= e($node['name']) ?>
        <small>Retensi · <?= e($node['schedule'] ?? 'Belum ditetapkan') ?></small></div>
        <a href="<?= e($base) ?>/<?= e($node['id']) ?>/ubah" aria-label="Ubah <?= e($node['name']) ?>">Ubah</a></div>
        <?php if (isset($branches[$node['id']])) component('classification-branch',['branches'=>$branches,'parent'=>$node['id'],'base'=>$base]); ?>
    </li><?php endforeach; ?></ul>
