<section class="page">
    <h1>Solicitări</h1>
    <p>Toate solicitările utilizatorilor.</p>
</section>
<section class="content-panel">
    <div class="table-wrap">
        <table class="data-table">
            <tr><th>Nr.</th><th>Utilizator</th><th>Data</th><th>Statut</th><th>Cantitate</th><th></th></tr>
            <?php foreach ($requests as $r): ?>
                <tr>
                    <td><?= (int) $r['id'] ?></td>
                    <td><?= e($r['user_name']) ?></td>
                    <td><?= e($r['created_at']) ?></td>
                    <td><?= e(status_label($r['status'])) ?></td>
                    <td><?= (int) $r['total'] ?></td>
                    <td>
                        <a href="index.php?page=request_view&amp;id=<?= (int) $r['id'] ?>">Detalii</a>
                        <?php if ($r['status'] === 'pending'): ?>
                            <form method="post" action="index.php?page=admin_requests">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                <button class="btn" name="action" value="approve" type="submit">Aprobă</button>
                                <button class="btn" name="action" value="reject" type="submit">Respinge</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
