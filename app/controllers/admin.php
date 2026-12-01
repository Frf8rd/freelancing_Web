<?php

function page_admin(): void
{
    render('pages/views/admin.php', ['pageTitle' => 'Administrare', 'currentPage' => 'admin', 'css' => ['auth']]);
}

function page_admin_requests(): void
{
    if (is_post()) {
        csrf_check();
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
        $action = $_POST['action'] ?? '';
        if (!$id || !in_array($action, ['approve', 'reject'], true)) {
            flash('Cerere invalidă.', 'error');
        } elseif ($error = request_decide($id, $action)) {
            flash($error, 'error');
        } else {
            flash('Modificări salvate');
        }
        redirect('admin_requests');
    }

    render('admin/views/requests.php', [
        'pageTitle' => 'Solicitări', 'currentPage' => 'admin', 'css' => ['auth'],
        'requests' => requests_in_range(),
    ]);
}

function page_admin_categories(): void
{
    $errors = [];
    $editId = filter_var($_GET['edit'] ?? '', FILTER_VALIDATE_INT) ?: 0;
    $name = '';

    if ($editId) {
        $category = category_find($editId);
        $editId = $category ? $editId : 0;
        $name = $category['name'] ?? '';
    }

    if (is_post()) {
        csrf_check();
        $editId = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT) ?: 0;
        $name = trim($_POST['name'] ?? '');

        if ($name === '') {
            $errors['name'] = 'Introdu denumirea categoriei.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Denumirea poate avea cel mult 100 de caractere.';
        }

        if (!$errors) {
            try {
                if ($editId) {
                    category_update($editId, $name);
                    flash('Modificări salvate');
                } else {
                    category_create($name);
                    flash('Înregistrare adăugată');
                }
                redirect('admin_categories');
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                $errors['name'] = 'Există deja o categorie cu această denumire.';
            }
        }
    }

    render('admin/views/categories.php', [
        'pageTitle' => 'Categorii', 'currentPage' => 'admin', 'css' => ['auth'],
        'errors' => $errors, 'editId' => $editId, 'name' => $name,
        'categories' => categories_with_count(),
    ]);
}

function page_admin_items(): void
{
    $categories = categories_all();
    $errors = [];
    $form = ['id' => 0, 'category_id' => '', 'name' => '', 'description' => '', 'quantity' => '', 'is_active' => 1];

    $editId = filter_var($_GET['edit'] ?? '', FILTER_VALIDATE_INT) ?: 0;
    if ($editId) {
        $form = item_find($editId) ?? $form;
    }

    if (is_post()) {
        csrf_check();
        $action = $_POST['action'] ?? 'save';
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT) ?: 0;

        if ($action === 'toggle' && $id) {
            item_toggle($id);
            flash('Modificări salvate');
            redirect('admin_items');
        }

        if ($action === 'delete' && $id) {
            if (item_used_in_requests($id)) {
                flash('Elementul apare în solicitări și nu poate fi șters.', 'error');
            } else {
                item_delete($id);
                flash('Înregistrare ștearsă');
            }
            redirect('admin_items');
        }

        $form = [
            'id' => $id,
            'category_id' => trim($_POST['category_id'] ?? ''),
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'quantity' => trim($_POST['quantity'] ?? ''),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if (!in_array((int) $form['category_id'], array_column($categories, 'id'), true)) {
            $errors['category_id'] = 'Alege o categorie.';
        }
        if ($form['name'] === '') {
            $errors['name'] = 'Introdu denumirea.';
        } elseif (mb_strlen($form['name']) > 150) {
            $errors['name'] = 'Denumirea poate avea cel mult 150 de caractere.';
        }
        if ($form['description'] === '') {
            $errors['description'] = 'Introdu descrierea.';
        }
        if (!ctype_digit($form['quantity'])) {
            $errors['quantity'] = 'Cantitatea trebuie să fie un număr întreg, nenegativ.';
        }

        if (!$errors) {
            if ($id) {
                item_update($id, $form);
                flash('Modificări salvate');
            } else {
                item_create($form);
                flash('Înregistrare adăugată');
            }
            redirect('admin_items');
        }
    }

    render('admin/views/items.php', [
        'pageTitle' => 'Elemente', 'currentPage' => 'admin', 'css' => ['auth'],
        'errors' => $errors, 'form' => $form, 'editId' => $form['id'] ?? 0,
        'categories' => $categories, 'items' => items_all(),
    ]);
}

function date_filter(): array
{
    $from = trim($_GET['from'] ?? '');
    $to = trim($_GET['to'] ?? '');
    $errors = [];
    if ($from !== '' && !valid_date($from)) {
        $errors['from'] = 'Data nu este validă.';
    }
    if ($to !== '' && !valid_date($to)) {
        $errors['to'] = 'Data nu este validă.';
    }
    if (!$errors && $from !== '' && $to !== '' && $from > $to) {
        $errors['to'] = 'Data „până la” trebuie să fie după data „de la”.';
    }
    return [$from, $to, $errors];
}

function page_admin_reports(): void
{
    [$from, $to, $errors] = date_filter();

    render('admin/views/reports.php', [
        'pageTitle' => 'Rapoarte', 'currentPage' => 'admin', 'css' => ['auth'],
        'errors' => $errors, 'from' => $from, 'to' => $to,
        'byStatus' => report_by_status(), 'top' => report_top_items(),
        'activity' => report_user_activity(), 'unavailable' => report_unavailable(),
        'range' => $errors ? [] : requests_in_range($from, $to),
    ]);
}

function page_admin_export(): void
{
    [$from, $to, $errors] = date_filter();
    if ($errors) {
        flash('Intervalul selectat nu este valid.', 'error');
        redirect('admin_reports');
    }

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="solicitari.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Nr.', 'Utilizator', 'E-mail', 'Data', 'Statut', 'Cantitate totală']);
    foreach (requests_in_range($from, $to) as $r) {
        fputcsv($out, [$r['id'], $r['user_name'], $r['email'], $r['created_at'], status_label($r['status']), $r['total']]);
    }
    fclose($out);
}
