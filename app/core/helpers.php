<?php
require_once __DIR__ . "/../../config/config.php";

$logDir = __DIR__ . "/../../logs";
if (!is_dir($logDir)) {
    @mkdir($logDir, 0777, true);
}
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', $logDir . '/errors.log');

set_exception_handler(function (Throwable $e) {
    error_log($e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    echo '<p>A apărut o eroare. Încearcă din nou mai târziu.</p>';
});

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
    return $pdo;
}

function redirect(string $page, string $extra = ''): void
{
    header('Location: index.php?page=' . $page . $extra);
    exit;
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function show_flash(): string
{
    if (empty($_SESSION['flash'])) {
        return '';
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return '<p class="form-message ' . e($f['type']) . '">' . e($f['message']) . '</p>';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Cerere invalidă. Reîncarcă pagina și încearcă din nou.');
    }
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function is_admin(): bool
{
    return ($_SESSION['rol'] ?? '') === 'admin';
}

function status_label(string $status): string
{
    return ['pending' => 'În așteptare', 'approved' => 'Aprobată', 'rejected' => 'Respinsă'][$status] ?? $status;
}

function valid_date(string $value): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $value);
    return $d && $d->format('Y-m-d') === $value;
}

function render(string $view, array $data = []): void
{
    global $menuItems;
    extract($data);
    require __DIR__ . '/../components/header.php';
    require __DIR__ . '/../' . $view;
    require __DIR__ . '/../components/footer.php';
}

function err(array $errors, string $key): string
{
    return isset($errors[$key]) ? '<span class="field-error">' . e($errors[$key]) . '</span>' : '';
}
