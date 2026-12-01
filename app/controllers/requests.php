<?php

function page_cont(): void
{
    render('pages/views/cont.php', [
        'pageTitle' => 'Contul meu', 'currentPage' => 'cont', 'css' => ['auth'],
        'solicitari' => requests_for_user((int) $_SESSION['user_id']),
    ]);
}

function page_request_new(): void
{
    $items = items_active();
    $errors = [];
    $qty = $_POST['qty'] ?? [];

    if (is_post()) {
        csrf_check();
        $chosen = [];
        foreach ($items as $item) {
            $raw = trim((string) ($qty[$item['id']] ?? ''));
            if ($raw === '' || $raw === '0') {
                continue;
            }
            if (!ctype_digit($raw)) {
                $errors[$item['id']] = 'Introdu un număr întreg pozitiv.';
            } elseif ((int) $raw > (int) $item['quantity']) {
                $errors[$item['id']] = 'Cantitatea disponibilă este ' . (int) $item['quantity'] . '.';
            } else {
                $chosen[$item['id']] = (int) $raw;
            }
        }
        if (!$errors && !$chosen) {
            $errors['general'] = 'Alege cel puțin un element.';
        }
        if (!$errors) {
            request_create((int) $_SESSION['user_id'], $chosen);
            flash('Înregistrare adăugată');
            redirect('cont');
        }
    }

    render('requests/views/request_new.php', [
        'pageTitle' => 'Solicitare nouă', 'currentPage' => 'cont', 'css' => ['auth'],
        'items' => $items, 'errors' => $errors, 'qty' => $qty,
    ]);
}

function page_request_view(): void
{
    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
    $request = $id ? request_find($id) : null;

    if (!$request || (!is_admin() && (int) $request['user_id'] !== (int) $_SESSION['user_id'])) {
        page_not_found();
        return;
    }

    render('requests/views/request_view.php', [
        'pageTitle' => 'Solicitare', 'currentPage' => 'cont', 'css' => ['auth'],
        'request' => $request, 'lines' => request_lines($request['id']),
    ]);
}
