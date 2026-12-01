<section class="page">
    <h1>Solicitarea nr. <?= (int) $request['id'] ?></h1>
    <p><?= e($request['user_name']) ?> · <?= e($request['created_at']) ?> · <?= e(status_label($request['status'])) ?></p>
</section>
<section class="content-panel">
    <h2>Elemente solicitate</h2>
    <div class="table-wrap">
        <table class="data-table">
            <tr><th>Categorie</th><th>Serviciu</th><th>Cantitate</th></tr>
            <?php foreach ($lines as $l): ?>
                <tr><td><?= e($l['category']) ?></td><td><?= e($l['name']) ?></td><td><?= (int) $l['quantity'] ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>
    <p><a href="index.php?page=<?= is_admin() ? 'admin_requests' : 'cont' ?>">Înapoi</a></p>
</section>
