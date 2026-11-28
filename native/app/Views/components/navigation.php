<nav class="side-links" aria-label="Navigasi utama">
    <a href="/dashboard" <?= $page === 'dashboard' ? 'aria-current="page"' : '' ?>><?php component('icon',['name'=>'dashboard']); ?> Beranda</a>
    <div class="nav-rule"></div>
    <?php foreach ($nav as $key=>$item): ?>
        <a href="<?= e($item['href']) ?>" <?= $page === $key ? 'aria-current="location"' : '' ?>><?php component('icon',['name'=>$item['icon']]); ?> <?= e($item['label']) ?></a>
    <?php endforeach; ?>
</nav>
<div class="side-footer">
    <div class="identity"><span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($user['name'],0,1))) ?></span>
        <div><strong><?= e($user['name']) ?></strong><small><?= e($role) ?></small></div>
    </div>
    <form action="/keluar" method="post"><input type="hidden" name="_token" value="<?= e(\Arsip\Core\Csrf::token()) ?>"><button class="signout"><?php component('icon',['name'=>'logout']); ?> Keluar</button></form>
</div>
