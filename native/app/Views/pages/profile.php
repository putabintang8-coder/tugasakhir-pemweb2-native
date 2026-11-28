<?php component('page-header',['title'=>'Profil saya']); ?>
<?php component('card',['title'=>'Informasi akun','content'=>static function () use ($user,$role) { ?>
<dl class="archive-metadata"><?php foreach (['Nama lengkap'=>$user['name'],'Email instansi'=>$user['email'],'Peran'=>$role,'Unit kerja'=>$user['unit']] as $label=>$value): ?>
<div><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div><?php endforeach; ?></dl>
<?php }]); ?>
