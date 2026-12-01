<section class="page">
    <h1>Contul meu</h1>
    <p>Bun venit, <?= e($_SESSION['utilizator'] ?? '') ?>.</p>
</section>
<section class="content-panel">
    <h2>Solicitările mele</h2>
    <p><a class="btn small" href="index.php?page=request_new">Solicitare nouă</a></p>
    <?php if ($solicitari): ?>
        <div class="table-wrap">
            <table class="data-table">
                <tr><th>Nr.</th><th>Data</th><th>Statut</th><th>Cantitate totală</th><th></th></tr>
                <?php foreach ($solicitari as $r): ?>
                    <tr>
                        <td><?= (int) $r['id'] ?></td>
                        <td><?= e($r['created_at']) ?></td>
                        <td><?= e(status_label($r['status'])) ?></td>
                        <td><?= (int) $r['total'] ?></td>
                        <td><a href="index.php?page=request_view&amp;id=<?= (int) $r['id'] ?>">Detalii</a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php else: ?>
        <p class="form-message">Nu ai nicio solicitare.</p>
    <?php endif; ?>
</section>
