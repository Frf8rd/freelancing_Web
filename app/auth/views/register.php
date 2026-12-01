<section class="login-box">
    <h1>Înregistrare</h1>
    <form method="post" action="index.php?page=register">
        <?= csrf_field() ?>
        <label for="nume">Nume</label>
        <input id="nume" name="nume" value="<?= e($old['nume']) ?>">
        <?= err($errors, 'nume') ?>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e($old['email']) ?>">
        <?= err($errors, 'email') ?>
        <label for="password">Parolă</label>
        <input id="password" name="password" type="password">
        <?= err($errors, 'password') ?>
        <button type="submit" class="btn">Creează cont</button>
    </form>
</section>
