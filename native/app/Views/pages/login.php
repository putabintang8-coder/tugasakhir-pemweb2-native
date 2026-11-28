<div class="form-card">
    <h1>Masuk ke akun</h1>
    <p class="subtle">Gunakan email instansi untuk membuka ruang kerja Anda.</p>
    <?php if (!empty($message) || !empty($errors)): ?>
        <ul class="errors" role="alert"><?php foreach (isset($message) ? [$message] : $errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <form method="post" action="/masuk">
        <input type="hidden" name="_token" value="<?= e(\Arsip\Core\Csrf::token()) ?>">
        <label for="email">Email instansi</label>
        <input id="email" type="email" name="email" autocomplete="username" placeholder="nama@instansi.id" required value="<?= e($email ?? '') ?>">
        <div class="label-row"><label for="password">Kata sandi</label></div>
        <div class="password-field"><input id="password" type="password" name="password" autocomplete="current-password" required>
            <button type="button" hidden data-toggle-password aria-controls="password" aria-pressed="false" aria-label="Tampilkan kata sandi"><?php component('icon',['name'=>'eye']); ?></button>
        </div>
        <button class="primary">Masuk <?php component('icon',['name'=>'arrow']); ?></button>
    </form>
</div>
