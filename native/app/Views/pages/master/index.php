<?php use Arsip\Models\MasterSection; use Arsip\Policies\WorkspacePolicy; ?>
<a class="back" href="/dashboard">← Beranda</a>
<div class="section-heading"><h1><?= e($menu['label']) ?></h1>
<a class="action" href="<?= e($menu['href']) ?>/tambah"><?php component('icon',['name'=>'plus']); ?> Tambah <?= e($menu['item']) ?></a></div>
<?php if ($notice) component('toast',['message'=>$notice]); ?>
<div class="card">
<?php if ($section === MasterSection::Classifications): ?>
    <?php if ($items): component('classification-branch',['branches'=>$branches,'parent'=>0,'base'=>$menu['href']]); else: ?><p>Belum ada klasifikasi.</p><?php endif; ?>
<?php else:
    $columns = match ($section) {
        MasterSection::Units => ['code'=>'Kode','name'=>'Nama unit','parent'=>'Unit induk'],
        MasterSection::Schedules => ['name'=>'Nama jadwal','active_years'=>'Aktif (tahun)','inactive_years'=>'Inaktif (tahun)','final_disposition'=>'Nasib akhir'],
        MasterSection::Users => ['name'=>'Nama pengguna','email'=>'Email','role'=>'Peran','unit'=>'Unit kerja','is_active'=>'Status'],
    }; ?>
    <table><thead><tr><?php foreach ($columns as $label): ?><th><?= e($label) ?></th><?php endforeach; ?><th>Tindakan</th></tr></thead>
    <tbody><?php foreach ($items as $row): ?><tr>
    <?php foreach ($columns as $key=>$label): ?><td data-label="<?= e($label) ?>"><?= e(match ($key) {
        'is_active'=>$row[$key] ? 'Aktif' : 'Nonaktif',
        'role'=>WorkspacePolicy::ROLES[$row[$key]] ?? $row[$key],
        'final_disposition'=>MasterSection::DISPOSITIONS[$row[$key]],
        'parent'=>$row[$key] ?? 'Unit teratas',
        default=>$row[$key],
    }) ?></td><?php endforeach; ?>
    <td data-label="Tindakan"><a href="<?= e($menu['href']) ?>/<?= e($row['id']) ?>/ubah" aria-label="Ubah <?= e($row['name']) ?>">Ubah</a></td></tr>
    <?php endforeach; if (!$items): ?><tr><td colspan="<?= count($columns)+1 ?>">Belum ada <?= e($menu['item']) ?>.</td></tr><?php endif; ?>
    </tbody></table>
    <?php if ($pages > 1) component('pagination',['current'=>$current,'total'=>$pages,'url'=>fn ($n)=>$menu['href'].'?halaman='.$n]); ?>
<?php endif; ?></div>
