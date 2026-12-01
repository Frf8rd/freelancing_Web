<?php

function page_home(): void
{
    $slides = [
        ['img' => 'assets/img/image.png', 'title' => 'Găsește freelancerul potrivit', 'text' => 'Sute de specialiști gata să înceapă proiectul tău.'],
        ['img' => 'assets/img/image2.png', 'title' => 'Publică un proiect în câteva minute', 'text' => 'Descrie ce ai nevoie și primește oferte rapid.'],
        ['img' => 'assets/img/image3.png', 'title' => 'Lucrează sigur și transparent', 'text' => 'Plăți securizate și comunicare clară între părți.'],
    ];
    render('mainPage/views/main.php', [
        'pageTitle' => 'Acasă', 'currentPage' => 'home',
        'css' => ['mainPage'], 'js' => ['mainPage'], 'slides' => $slides,
    ]);
}

function page_articol(): void
{
    render('pages/views/articol.php', ['pageTitle' => 'Articol', 'currentPage' => 'articol']);
}

function page_servicii(): void
{
    $termen = trim($_GET['q'] ?? '');
    render('pages/views/servicii.php', [
        'pageTitle' => 'Servicii', 'currentPage' => 'servicii', 'css' => ['auth'],
        'termen' => $termen, 'rezultate' => items_active($termen),
    ]);
}

function page_contact(): void
{
    $mesaj = '';
    $tipMesaj = '';
    $old = ['nume' => '', 'email' => '', 'mesaj' => ''];

    if (is_post()) {
        $old = [
            'nume' => trim($_POST['nume'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'mesaj' => trim($_POST['mesaj'] ?? ''),
        ];
        if ($old['nume'] === '' || $old['email'] === '' || $old['mesaj'] === '') {
            $mesaj = 'Completează toate cele trei câmpuri obligatorii.';
            $tipMesaj = 'error';
        } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $mesaj = 'Introdu o adresă de e-mail validă.';
            $tipMesaj = 'error';
        } else {
            $mesaj = 'Mulțumim, ' . $old['nume'] . '! Mesajul tău a fost prelucrat .';
            $tipMesaj = 'success';
        }
    }

    render('pages/views/contact.php', [
        'pageTitle' => 'Contact', 'currentPage' => 'contact', 'css' => ['auth'],
        'mesaj' => $mesaj, 'tipMesaj' => $tipMesaj, 'old' => $old,
    ]);
}

function page_forbidden(): void
{
    http_response_code(403);
    render('pages/views/forbidden.php', ['pageTitle' => 'Acces restricționat']);
}

function page_not_found(): void
{
    http_response_code(404);
    render('pages/views/404.php', ['pageTitle' => 'Pagină inexistentă', 'currentPage' => '']);
}
