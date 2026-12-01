<section class="page">
    <h1>Categorii</h1>
    <p>Adaugă și modifică categoriile elementelor.</p>
</section>
<section class="content-panel">
    <h2><?= $editId ? 'Modifică categoria' : 'Adaugă o categorie' ?></h2>
    <form class="stack-form" method="post" action="index.php?page=admin_categories">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $editId ?>">
        <label for="name">Denumire</label>
        <input id="name" name="name" value="<?= e($name) ?>">
        <?php if (isset($errors['name'])): ?><span class="field-error"><?= e($errors['name']) ?></span><?php endif; ?>
        <button class="btn" type="submit">Salvează</button>
    </form>

    <h2>Lista categoriilor</h2>
    <div class="table-wrap">
        <table class="data-table">
            <tr><th>Nr.</th><th>Denumire</th><th>Număr de elemente</th><th></th></tr>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td><?= (int) $c['id'] ?></td>
                    <td><?= e($c['name']) ?></td>
                    <td><?= (int) $c['total'] ?></td>
                    <td><a href="index.php?page=admin_categories&amp;edit=<?= (int) $c['id'] ?>">Modifică</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
