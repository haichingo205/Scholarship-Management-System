<?php
require_once __DIR__ . '/../config.php';

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function dmy(?string $d): string { return $d ? date('d/m/Y', strtotime($d)) : ''; }
function redirect(string $url): never { header('Location: ' . $url); exit; }

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Phiên làm việc không hợp lệ, vui lòng tải lại trang.');
    }
}
function flash(?string $type = null, ?string $msg = null): ?array {
    if ($type !== null) { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function require_admin(): void {
    if (empty($_SESSION['admin'])) redirect(BASE_URL . '/login.php');
}

const TRANG_THAI_DOT = [
    'Dang dien ra' => 'Đang diễn ra',
    'Sap dien ra'  => 'Sắp diễn ra',
    'Da ket thuc'  => 'Đã kết thúc',
];
const HOC_KY = ['HK1' => 'Học kỳ 1', 'HK2' => 'Học kỳ 2', 'HE' => 'Học kỳ Hè'];
