<aside class="sidebar">
    <a class="brand" href="/dashboard"><span class="mark" aria-hidden="true"></span>Arsip Digital</a>
    <?php component('navigation', ['nav'=>$nav,'user'=>$user,'page'=>$activePage ?? $page,'role'=>$role]); ?>
</aside>
<div class="work-area">
    <header class="context-bar">
        <a class="brand mobile-brand" href="/dashboard"><span class="mark" aria-hidden="true"></span>Arsip Digital</a>
        <span class="unit-context"><?php component('icon',['name'=>'organization']); ?> <?= e($user['unit']) ?></span>
        <time datetime="<?= e($today) ?>"><?= e($dateLabel) ?></time>
        <details class="mobile-menu"><summary aria-label="Menu navigasi"><?php component('icon',['name'=>'menu']); ?> Menu</summary>
            <div class="mobile-panel"><?php component('navigation', ['nav'=>$nav,'user'=>$user,'page'=>$activePage ?? $page,'role'=>$role]); ?></div>
        </details>
    </header>
    <main id="content" class="work-content"><?php require dirname(__DIR__).'/pages/'.$page.'.php'; ?></main>
</div>
