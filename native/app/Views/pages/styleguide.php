<?php component('page-header',['title'=>'Panduan komponen','description'=>'Contoh interaktif antarmuka Web Arsip Digital.']); ?>
<div class="detail-grid">
<?php component('card',['title'=>'Tindakan','content'=>static function () { ?>
<div class="archive-actions">
<?php component('button',['label'=>'Coba simpan','dialog'=>'demo-save']); component('button',['label'=>'Buka dialog','variant'=>'secondary','dialog'=>'demo-save']); component('button',['label'=>'Hapus contoh','variant'=>'danger','dialog'=>'demo-delete']); ?>
</div><div class="archive-actions"><?php component('button',['label'=>'Memproses','loading'=>true]); component('button',['label'=>'Dinonaktifkan','disabled'=>true,'size'=>'small']); ?></div>
<?php }]); ?>
<?php component('card',['title'=>'Status dan kerahasiaan','content'=>static function () { ?>
<div class="archive-actions"><?php foreach (['draft','aktif','inaktif','musnah','permanen','revisi','publik','internal','rahasia'] as $status) component('badge',compact('status')); ?></div>
<?php }]); ?>
<?php component('card',['title'=>'Formulir','content'=>static function () {
    component('input',['id'=>'judul','label'=>'Judul arsip','error'=>'Judul wajib diisi.']);
    component('select',['id'=>'jenis','label'=>'Jenis arsip','options'=>['digital'=>'Digital','fisik'=>'Fisik']]);
    component('textarea',['id'=>'catatan','label'=>'Catatan']);
    component('file-upload',['id'=>'berkas','label'=>'Berkas contoh']);
}]); ?>
<?php component('card',['title'=>'Umpan balik','content'=>static function () {
    component('toast',['message'=>'Contoh perubahan berhasil disimpan.']);
    component('toast',['message'=>'Contoh berkas gagal diunggah.','variant'=>'error']);
    component('empty-state',['title'=>'Belum ada arsip','description'=>'Arsip yang tersedia akan muncul di sini.']);
    component('toast',['message'=>'Perlu Revisi · Lengkapi nomor surat pada metadata arsip.']);
    component('notification-bell',['unread'=>2,'items'=>['Contoh revisi diminta','Contoh revisi selesai']]);
}]); ?>
<section class="card" id="contoh-tabel"><h2>Tabel dan navigasi</h2>
<?php component('breadcrumb',['items'=>[['label'=>'Beranda','href'=>'/dashboard'],['label'=>'Panduan komponen']]]);
component('table',['caption'=>'Contoh dokumen','headers'=>['Nomor','Judul'],'rows'=>$demoPage === 1 ? [['UM/0001','Surat masuk']] : [['UM/0002','Berita acara']]]);
component('pagination',['current'=>$demoPage,'total'=>2,'url'=>fn ($n)=>'/dev/styleguide?halaman='.$n.'#contoh-tabel']); ?></section>
<div><?php component('stat-card',['label'=>'Total arsip contoh','value'=>2]); ?></div>
</div>
<?php foreach (['demo-delete'=>['Hapus contoh?','Konfirmasi hanya berlaku pada contoh ini.','Hapus','danger'],'demo-save'=>['Simpan contoh?','Periksa contoh sebelum melanjutkan.','Simpan','action']] as $id=>[$title,$description,$label,$variant]) {
    component('modal',['id'=>$id,'title'=>$title,'content'=>static function () use ($description,$label,$variant) { ?>
    <p><?= e($description) ?></p><div class="archive-actions"><?php component('button',['label'=>'Batal','variant'=>'secondary','close'=>true]); ?><button type="button" class="<?= e($variant) ?>" data-finish><?= e($label) ?></button></div>
    <?php }]);
} ?>
<div class="feedback" hidden><?php component('toast',['message'=>'Tindakan contoh berhasil.']); ?></div>
