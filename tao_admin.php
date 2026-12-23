<?php
// CHẠY 1 LẦN để tạo tài khoản quản trị đầu tiên, sau đó XÓA file này.
// Mở: http://localhost/quan_ly_thuc_tap/tao_admin.php
require_once __DIR__ . '/config.php';
$user = 'admin'; $pass = 'admin123'; $hoTen = 'PGS. TS. Trần Minh Nam';
$pdo = db();
if ($pdo->query("SELECT COUNT(*) FROM admin")->fetchColumn() > 0) exit('Đã có admin, không tạo thêm. Hãy xóa file này.');
$pdo->prepare("INSERT INTO tai_khoan (MA_TK, TEN_DANG_NHAP, MAT_KHAU, VAI_TRO) VALUES ('TK001', ?, ?, 'Admin')")
    ->execute([$user, password_hash($pass, PASSWORD_DEFAULT)]);
$pdo->prepare("INSERT INTO admin (MA_ADMIN, MA_TK, HO_TEN) VALUES ('AD001', 'TK001', ?)")->execute([$hoTen]);
echo "Đã tạo: $user / $pass. Hãy XÓA file tao_admin.php và đổi mật khẩu.";
