<section class="page">
    <h1>Rapoarte</h1>
    <p>Statistici despre solicitări, elemente și utilizatori.</p>
</section>
<section class="content-panel">
    <h2>Solicitări pe statut</h2>
    <div class="table-wrap"><table class="data-table">
        <tr><th>Statut</th><th>Număr</th></tr>
        <?php foreach ($byStatus as $r): ?><tr><td><?= e(status_label($r['status'])) ?></td><td><?= (int) $r['total'] ?></td></tr><?php endforeach; ?>
    </table></div>

    <h2>Cele mai solicitate 5 elemente</h2>
    <div class="table-wrap"><table class="data-table">
        <tr><th>Denumire</th><th>Cantitate totală (aprobate)</th></tr>
        <?php foreach ($top as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= (int) $r['total'] ?></td></tr><?php endforeach; ?>
    </table></div>

    <h2>Activitatea utilizatorilor</h2>
    <div class="table-wrap"><table class="data-table">
        <tr><th>Utilizator</th><th>Solicitări</th></tr>
        <?php foreach ($activity as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= (int) $r['total'] ?></td></tr><?php endforeach; ?>
    </table></div>

    <h2>Elemente indisponibile</h2>
    <div class="table-wrap"><table class="data-table">
        <tr><th>Categorie</th><th>Denumire</th><th>Cantitate disponibilă</th></tr>
        <?php foreach ($unavailable as $r): ?><tr><td><?= e($r['category']) ?></td><td><?= e($r['name']) ?></td><td><?= (int) $r['quantity'] ?></td></tr><?php endforeach; ?>
    </table></div>

    <h2>Solicitări într-un interval</h2>
    <form class="filter-form" method="get" action="index.php">
        <input type="hidden" name="page" value="admin_reports">
        <div>
            <label for="from">De la</label>
            <input id="from" name="from" type="date" value="<?= e($from) ?>">
            <?php if (isset($errors['from'])): ?><span class="field-error"><?= e($errors['from']) ?></span><?php endif; ?>
        </div>
        <div>
            <label for="to">Până la</label>
            <input id="to" name="to" type="date" value="<?= e($to) ?>">
            <?php if (isset($errors['to'])): ?><span class="field-error"><?= e($errors['to']) ?></span><?php endif; ?>
        </div>
        <button class="btn" type="submit">Filtrează</button>
        <?php if (!$errors): ?>
            <a class="btn small" href="index.php?page=admin_export&amp;from=<?= e($from) ?>&amp;to=<?= e($to) ?>">Export CSV</a>
        <?php endif; ?>
    </form>
    <div class="table-wrap"><table class="data-table">
        <tr><th>Nr.</th><th>Utilizator</th><th>Data</th><th>Statut</th><th>Cantitate</th></tr>
        <?php foreach ($range as $r): ?>
            <tr><td><?= (int) $r['id'] ?></td><td><?= e($r['user_name']) ?></td><td><?= e($r['created_at']) ?></td><td><?= e(status_label($r['status'])) ?></td><td><?= (int) $r['total'] ?></td></tr>
        <?php endforeach; ?>
    </table></div>
</section>
