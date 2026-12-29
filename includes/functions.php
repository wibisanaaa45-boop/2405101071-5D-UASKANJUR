<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

class ApiError extends Exception {}

function e($s): string { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
function rupiah(int $n): string { return 'Rp' . number_format($n, 0, ',', '.'); }
function cut(string $s, int $n): string { return function_exists('mb_substr') ? mb_substr($s, 0, $n) : substr($s, 0, $n); }
function tgl(string $dt): string { return date('d/m/Y H:i', strtotime($dt)); }

// ---------- Auth & sesi ----------
function user(): ?array { return $_SESSION['user'] ?? null; }

function require_login(array $roles = ['admin', 'manager']): void
{
    if (!user()) { header('Location: ' . BASE_URL . '/login.php'); exit; }
    if (!in_array(user()['role'], $roles, true)) { http_response_code(403); exit('Akses ditolak.'); }
}

function csrf_field(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); exit('Token tidak valid. Muat ulang halaman.'); }
}
function flash(?string $msg = null, string $type = 'ok'): ?array
{
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function redirect(string $url): void { header('Location: ' . $url); exit; }

// ---------- API JSON ----------
function json_out($data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function api_boot(): void
{
    set_exception_handler(function (Throwable $ex) {
        $code = $ex instanceof ApiError ? ($ex->getCode() ?: 400) : 500;
        if ($code === 500) error_log((string) $ex);
        json_out(['error' => $code === 500 ? 'Terjadi kesalahan server.' : $ex->getMessage()], $code);
    });
}
function body(): array
{
    $j = json_decode(file_get_contents('php://input'), true);
    return is_array($j) ? $j : [];
}
function int_in($v, int $min, int $max): int
{
    if (!is_numeric($v) || (int) $v != $v || $v < $min || $v > $max) throw new ApiError('Data tidak valid.', 400);
    return (int) $v;
}

// Bentuk pesanan untuk frontend toko.
function fmt_order(array $o): array
{
    $st = db()->prepare('SELECT name, qty, price FROM order_items WHERE order_id = ? ORDER BY id');
    $st->execute([$o['id']]);
    $items = $st->fetchAll();
    return [
        'id' => $o['code'], 'nm' => $o['customer'], 't' => (int) $o['total'], 'st' => $o['status'],
        'd'  => date('d/m/Y, H.i.s', strtotime($o['created_at'])),
        'l'  => array_map(fn($i) => [$i['name'], (int) $i['qty'], (int) $i['price'] * (int) $i['qty']], $items),
        'it' => implode(', ', array_map(fn($i) => $i['name'] . ' ×' . $i['qty'], $items)),
    ];
}
