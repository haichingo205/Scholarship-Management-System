<?php
// Cấu hình kết nối CSDL (XAMPP mặc định: user root, không mật khẩu)
const DB_HOST = '127.0.0.1';
const DB_NAME = 'quan_ly_thuc_tap';
const DB_USER = 'root';
const DB_PASS = '';
const BASE_URL = '/HB';   // đổi nếu đặt thư mục khác trong htdocs

if (session_status() === PHP_SESSION_NONE) session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
