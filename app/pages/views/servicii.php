<section class="page">
    <h1>Servicii</h1>
    <p>Freelancerii oferă servicii de dezvoltare web, design grafic, redactare și traduceri. Fiecare serviciu are o cantitate disponibilă și o descriere clară.</p>
</section>
<section class="content-panel">
    <h2>Caută un serviciu</h2>
    <form class="search-form" method="get" action="index.php">
        <input type="hidden" name="page" value="servicii">
        <label for="q">Denumire sau categorie</label>
        <input id="q" name="q" value="<?= e($termen) ?>" placeholder="ex. design">
        <button class="btn" type="submit">Caută</button>
    </form>
    <?php if (isset($_SESSION['user_id'])): ?>
        <p><a class="btn small" href="index.php?page=request_new">Creează o solicitare</a></p>
    <?php else: ?>
        <p class="muted"><a href="index.php?page=login">Autentifică-te</a> pentru a crea o solicitare.</p>
    <?php endif; ?>
    <?php if ($rezultate): ?>
        <div class="service-list">
            <?php foreach ($rezultate as $s): ?>
                <article>
                    <h3><?= e($s['name']) ?></h3>
                    <p><?= e($s['category']) ?> · disponibil: <?= (int) $s['quantity'] ?></p>
                    <p><?= e($s['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="form-message">Nu există servicii pentru „<?= e($termen) ?>”.</p>
    <?php endif; ?>
</section>
