<section class="login-box">
    <h1>Autentificare</h1>

    <form method="post" action="index.php?page=login">
        <?= csrf_field() ?>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="nume@exemplu.com">
        <?= err($errors, 'email') ?>

        <label for="password">Parolă</label>
        <input type="password" id="password" name="password" placeholder="••••••••">
        <?= err($errors, 'password') ?>

        <button type="submit" class="btn">Conectează-te</button>
    </form>
    <p class="auth-link">Nu ai cont? <a href="index.php?page=register">Înregistrează-te</a></p>
</section>
