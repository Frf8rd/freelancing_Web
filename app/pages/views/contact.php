<section class="page">
    <h1>Contact</h1>
    <p>Ne poți scrie la contact@freelancehub.local. Programul de lucru: luni–vineri, 9:00–18:00.</p>
</section>
<section class="content-panel">
    <h2>Trimite un mesaj</h2>
    <?php if ($mesaj !== ''): ?><p class="form-message <?= e($tipMesaj) ?>"><?= e($mesaj) ?></p><?php endif; ?>
    <form class="stack-form" method="post" action="index.php?page=contact">
        <label for="nume">Nume *</label><input id="nume" name="nume" value="<?= e($old['nume']) ?>" required>
        <label for="email">Email *</label><input id="email" name="email" type="email" value="<?= e($old['email']) ?>" required>
        <label for="mesaj">Mesaj *</label><textarea id="mesaj" name="mesaj" rows="4" required><?= e($old['mesaj']) ?></textarea>
        <button class="btn" type="submit">Trimite mesajul</button>
    </form>
</section>
