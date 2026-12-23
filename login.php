<?php
require_once __DIR__ . '/includes/helpers.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = db()->prepare("SELECT t.MA_TK, t.MAT_KHAU, t.TRANG_THAI, a.MA_ADMIN, a.HO_TEN
                         FROM tai_khoan t JOIN admin a ON a.MA_TK = t.MA_TK WHERE t.TEN_DANG_NHAP = ?");
    $st->execute([trim($_POST['username'] ?? '')]);
    $u = $st->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['MAT_KHAU'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = ['ma_tk'=>$u['MA_TK'], 'ma_admin'=>$u['MA_ADMIN'], 'ho_ten'=>$u['HO_TEN']];
        redirect(BASE_URL . '/admin/dot_thuc_tap.php');
    }
    $err = 'Sai tên đăng nhập hoặc mật khẩu (hoặc không phải tài khoản quản trị).';
}
?><!DOCTYPE html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Đăng nhập • CTU CNTT&TT</title><script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Manrope:wght@700&display=swap" rel="stylesheet"></head>
<body class="min-h-screen flex items-center justify-center" style="background:#EDEBE9;font-family:Inter,sans-serif">
<form method="post" class="w-full max-w-sm bg-white rounded-xl shadow-md p-8 space-y-4">
  <h1 class="text-2xl font-bold" style="font-family:Manrope;color:#1E3932">Đăng nhập quản trị</h1>
  <p class="text-sm text-gray-500">Hệ thống quản lý thực tập – Khoa CNTT&amp;TT, CTU</p>
  <?php if ($err): ?><div class="text-sm p-3 rounded-lg" style="background:#ffdad6;color:#C82014"><?= e($err) ?></div><?php endif; ?>
  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
  <input name="username" required placeholder="Tên đăng nhập" class="w-full h-11 px-4 rounded-lg bg-[#f5f3ee] outline-none focus:ring-2 focus:ring-[#00754A]">
  <input name="password" type="password" required placeholder="Mật khẩu" class="w-full h-11 px-4 rounded-lg bg-[#f5f3ee] outline-none focus:ring-2 focus:ring-[#00754A]">
  <button class="w-full h-11 rounded-full text-white font-semibold active:scale-95 transition" style="background:#006241">Đăng nhập</button>
</form></body></html>
