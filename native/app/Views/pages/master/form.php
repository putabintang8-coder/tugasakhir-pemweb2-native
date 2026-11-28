<?php
use Arsip\Models\MasterSection;
use Arsip\Core\Csrf;

$input = static function (string $id, string $label, array $props = []) use ($record) {
    component('input',$props + ['id'=>$id,'label'=>$label,'value'=>$record[$id] ?? '', 'required'=>true]);
};
$select = static function (string $id,string $label,array $choices,bool $required = true) use ($record) {
    component('select',['id'=>$id,'label'=>$label,'options'=>$choices,'value'=>$record[$id] ?? ($id === 'is_active' ? 1 : ''),'required'=>$required]);
};
?>
<a class="back" href="<?= e($menu['href']) ?>">← <?= e($menu['label']) ?></a>
<h1><?= e($title) ?></h1>
<div class="card editor">
    <?php if (isset($error)) component('toast',['variant'=>'error','message'=>$error]); ?>
    <form method="post" action="<?= e($menu['href'].($id ? '/'.$id.'/ubah' : '')) ?>">
        <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
        <?php if ($section->hierarchical()) {
            $isUnit = $section === MasterSection::Units;
            $input('code',$isUnit ? 'Kode unit' : 'Kode klasifikasi',['maxlength'=>$isUnit ? 20 : 30]);
            $input('name',$isUnit ? 'Nama unit' : 'Nama klasifikasi',['maxlength'=>150]);
            $select('parent_id',$isUnit ? 'Unit induk' : 'Klasifikasi induk',[''=>$isUnit ? 'Unit teratas' : 'Klasifikasi teratas'] + ($options['parent_id'] ?? []),false);
            if (!$isUnit) {
                $select('retention_schedule_id','Jadwal retensi',[''=>'Belum ditetapkan'] + $options['retention_schedule_id'],false);
            }
        } elseif ($section === MasterSection::Schedules) {
            $input('name','Nama jadwal',['maxlength'=>150]);
            $input('active_years','Masa aktif (tahun)',['type'=>'number','min'=>0]);
            $input('inactive_years','Masa inaktif (tahun)',['type'=>'number','min'=>0]);
            $select('final_disposition','Nasib akhir',[''=>'Pilih nasib akhir'] + MasterSection::DISPOSITIONS);
            component('textarea',['id'=>'notes','label'=>'Catatan (opsional)','maxlength'=>16000,'rows'=>4,'value'=>$record['notes'] ?? '']);
        } else {
            $input('name','Nama lengkap',['maxlength'=>150]);
            $input('email','Email instansi',['type'=>'email','maxlength'=>150]);
            $select('role_id','Peran',[''=>'Pilih peran'] + ($options['role_id'] ?? []));
            $select('unit_id','Unit kerja',[''=>'Pilih unit kerja'] + ($options['unit_id'] ?? []));
            $select('is_active','Status akun',[1=>'Aktif',0=>'Nonaktif']);
            if ($id): ?><p>Kosongkan kedua kolom kata sandi untuk mempertahankan kata sandi saat ini.</p><?php endif;
            $passwordProps = ['type'=>'password','autocomplete'=>'new-password','required'=>!$id,'minlength'=>12,'maxlength'=>72];
            $input('password','Kata sandi (minimal 12 karakter)',$passwordProps);
            $input('password_confirmation','Konfirmasi kata sandi',$passwordProps);
        } ?>
        <div class="form-actions"><button class="action">Simpan</button><a href="<?= e($menu['href']) ?>">Batal</a></div>
    </form>
    <?php if ($id): ?>
        <details class="delete-panel"><summary>Hapus <?= e($menu['item']) ?></summary>
            <p>Hapus <strong><?= e($record['name']) ?></strong> secara permanen?</p>
            <form method="post" action="<?= e($menu['href']) ?>/<?= e($id) ?>/hapus"><input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>"><button class="danger">Ya, hapus</button></form>
        </details>
    <?php endif; ?>
</div>
