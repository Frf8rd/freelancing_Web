<section class="page">
    <h1>Solicitare nouă</h1>
    <p>Indică cantitatea dorită pentru fiecare serviciu de care ai nevoie.</p>
</section>
<section class="content-panel">
    <h2>Servicii disponibile</h2>
    <?php if (isset($errors['general'])): ?><p class="form-message error"><?= e($errors['general']) ?></p><?php endif; ?>
    <form method="post" action="index.php?page=request_new">
        <?= csrf_field() ?>
        <div class="table-wrap">
            <table class="data-table">
                <tr><th>Categorie</th><th>Serviciu</th><th>Disponibil</th><th>Cantitate</th></tr>
                <?php foreach ($items as $it): ?>
                    <tr>
                        <td><?= e($it['category']) ?></td>
                        <td><?= e($it['name']) ?></td>
                        <td><?= (int) $it['quantity'] ?></td>
                        <td>
                            <?php if ((int) $it['quantity'] > 0): ?>
                                <input type="text" inputmode="numeric" name="qty[<?= (int) $it['id'] ?>]" value="<?= e($qty[$it['id']] ?? '') ?>" aria-label="Cantitate pentru <?= e($it['name']) ?>">
                                <?php if (isset($errors[$it['id']])): ?><span class="field-error"><?= e($errors[$it['id']]) ?></span><?php endif; ?>
                            <?php else: ?>
                                indisponibil
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <button class="btn" type="submit">Trimite solicitarea</button>
    </form>
</section>
