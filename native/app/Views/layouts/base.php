<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#202c5e">
    <title><?= e($title) ?> · Web Arsip Digital</title>
    <link rel="stylesheet" href="/assets/arsip.css">
    <script defer src="/assets/arsip.js"></script>
    <?php if ($page === 'styleguide'): ?><script defer src="/assets/styleguide.js"></script><?php endif; ?>
</head>
<body class="<?= isset($user) ? 'workspace' : 'guest' ?>">
<a class="skip" href="#content">Lewati ke konten</a>
<?php if (isset($user)): ?>
    <?php require __DIR__.'/workspace.php'; ?>
<?php else: ?>
    <main id="content" class="guest-shell">
        <div class="auth-art">
            <div class="poster-brand"><span class="mark" aria-hidden="true"></span><span>Web Arsip<br><i>Digital.</i></span></div>
        </div>
        <div class="guest-panel"><?php require dirname(__DIR__).'/pages/'.$page.'.php'; ?></div>
    </main>
<?php endif; ?>
</body>
</html>
