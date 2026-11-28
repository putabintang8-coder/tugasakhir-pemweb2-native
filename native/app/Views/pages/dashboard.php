<div class="section-heading"><div><h1>Beranda</h1><p class="subtle">Selamat datang, <?= e($user['name']) ?>.</p></div></div>
<section class="collection">
    <div class="collection-copy"><h2>Koleksi arsip</h2>
        <p><?= e(number_format(array_sum($counts),0,',','.')) ?> arsip dapat Anda akses. <?= e($counts['digital'] ?? 0) ?> digital · <?= e($counts['fisik'] ?? 0) ?> fisik.</p>
        <a class="light-action" href="#arsip-terbaru">Lihat arsip terbaru <?php component('icon',['name'=>'arrow']); ?></a>
    </div>
</section>
<div class="dashboard-grid">
    <section class="card recent" id="arsip-terbaru"><div class="panel-head"><h2>Arsip terbaru</h2></div>
        <?php if ($recent): foreach ($recent as $record): ?>
            <div class="record-row"><span class="tile-icon"><?php component('icon',['name'=>'file']); ?></span>
                <span class="record-text"><strong><?= e($record['title']) ?></strong><small><?= e($record['reference_number']) ?> · <?= e($record['unit']) ?></small></span>
            </div>
        <?php endforeach; else: component('empty-state',['title'=>'Belum ada arsip yang dapat ditampilkan.']); endif; ?>
    </section>
    <section class="card shortcuts"><div class="panel-head"><h2>Ruang kerja</h2></div>
        <?php foreach ($nav as $item): ?><a href="<?= e($item['href']) ?>"><?php component('icon',['name'=>$item['icon']]); ?><?= e($item['label']) ?><?php component('icon',['name'=>'arrow']); ?></a><?php endforeach; ?>
    </section>
</div>
