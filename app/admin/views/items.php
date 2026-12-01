<section class="page">
    <h1>Elemente</h1>
    <p>Adaugă, modifică, activează sau șterge elementele.</p>
</section>
<section class="content-panel">
    <h2><?= $editId ? 'Modifică elementul' : 'Adaugă un element' ?></h2>
    <form class="stack-form" method="post" action="index.php?page=admin_items">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $form['id'] ?>">

        <label for="category_id">Categorie</label>
        <select id="category_id" name="category_id">
            <option value="">— alege —</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= (string) $form['category_id'] === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['category_id'])): ?><span class="field-error"><?= e($errors['category_id']) ?></span><?php endif; ?>

        <label for="name">Denumire</label>
        <input id="name" name="name" value="<?= e($form['name']) ?>">
        <?php if (isset($errors['name'])): ?><span class="field-error"><?= e($errors['name']) ?></span><?php endif; ?>

        <label for="description">Descriere</label>
        <textarea id="description" name="description" rows="3"><?= e($form['description']) ?></textarea>
        <?php if (isset($errors['description'])): ?><span class="field-error"><?= e($errors['description']) ?></span><?php endif; ?>

        <label for="quantity">Cantitate disponibilă</label>
        <input id="quantity" name="quantity" inputmode="numeric" value="<?= e($form['quantity']) ?>">
        <?php if (isset($errors['quantity'])): ?><span class="field-error"><?= e($errors['quantity']) ?></span><?php endif; ?>

        <label><input type="checkbox" name="is_active" value="1" <?= $form['is_active'] ? 'checked' : '' ?>> Activ</label>

        <button class="btn" type="submit">Salvează</button>
    </form>

    <h2>Lista elementelor</h2>
    <div class="table-wrap">
        <table class="data-table">
            <tr><th>Categorie</th><th>Denumire</th><th>Cantitate</th><th>Statut</th><th></th></tr>
            <?php foreach ($items as $i): ?>
                <tr>
                    <td><?= e($i['category']) ?></td>
                    <td><?= e($i['name']) ?></td>
                    <td><?= (int) $i['quantity'] ?></td>
                    <td><?= $i['is_active'] ? 'Activ' : 'Inactiv' ?></td>
                    <td>
                        <a href="index.php?page=admin_items&amp;edit=<?= (int) $i['id'] ?>">Modifică</a>
                        <form method="post" action="index.php?page=admin_items">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $i['id'] ?>">
                            <button class="btn" name="action" value="toggle" type="submit"><?= $i['is_active'] ? 'Dezactivează' : 'Activează' ?></button>
                            <button class="btn" name="action" value="delete" type="submit" onclick="return confirm('Ștergi elementul?')">Șterge</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
