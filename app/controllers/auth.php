<?php

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['utilizator'] = $user['name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['rol'] = $user['role'];
}

function page_login(): void
{
    $errors = [];
    $email = '';

    if (is_post()) {
        csrf_check();
        $email = trim($_POST['email'] ?? '');
        $parola = $_POST['password'] ?? '';

        if ($email === '') {
            $errors['email'] = 'Introdu adresa de e-mail.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Introdu o adresă de e-mail validă.';
        }
        if ($parola === '') {
            $errors['password'] = 'Introdu parola.';
        }

        if (!$errors) {
            $user = user_find_by_email($email);
            if ($user && password_verify($parola, $user['password'])) {
                login_user($user);
                redirect($user['role'] === 'admin' ? 'admin' : 'cont');
            }
            $errors['password'] = 'E-mailul sau parola sunt incorecte.';
        }
    }

    render('auth/views/login.php', [
        'pageTitle' => 'Autentificare', 'currentPage' => 'login',
        'css' => ['auth'], 'js' => ['auth'], 'errors' => $errors, 'email' => $email,
    ]);
}

function page_register(): void
{
    $errors = [];
    $old = ['nume' => '', 'email' => ''];

    if (is_post()) {
        csrf_check();
        $old = ['nume' => trim($_POST['nume'] ?? ''), 'email' => trim($_POST['email'] ?? '')];
        $parola = $_POST['password'] ?? '';

        if ($old['nume'] === '') {
            $errors['nume'] = 'Introdu numele.';
        } elseif (mb_strlen($old['nume']) > 100) {
            $errors['nume'] = 'Numele poate avea cel mult 100 de caractere.';
        }
        if ($old['email'] === '') {
            $errors['email'] = 'Introdu adresa de e-mail.';
        } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 150) {
            $errors['email'] = 'Introdu o adresă de e-mail validă.';
        }
        if (strlen($parola) < 8) {
            $errors['password'] = 'Parola trebuie să aibă cel puțin 8 caractere.';
        }
        if (!$errors && user_find_by_email($old['email'])) {
            $errors['email'] = 'Acest e-mail este deja folosit.';
        }

        if (!$errors) {
            $id = user_create($old['nume'], $old['email'], $parola);
            login_user(['id' => $id, 'name' => $old['nume'], 'email' => $old['email'], 'role' => 'user']);
            flash('Înregistrare adăugată');
            redirect('cont');
        }
    }

    render('auth/views/register.php', [
        'pageTitle' => 'Înregistrare', 'currentPage' => 'register',
        'css' => ['auth'], 'errors' => $errors, 'old' => $old,
    ]);
}

function page_logout(): void
{
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}
