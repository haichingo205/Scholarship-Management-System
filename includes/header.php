<?php
// Biến đầu vào: $pageTitle, $activePage
require_once __DIR__ . '/helpers.php';
require_admin();
$admin = $_SESSION['admin'];
$tinDangTuyen = 0;
try { $tinDangTuyen = (int)db()->query("SELECT COUNT(*) FROM tin_tuyen_dung WHERE TRANG_THAI='Dang tuyen'")->fetchColumn(); } catch (Throwable $e) {}

$menu = [
  'Tổng thể' => [['dashboard','dashboard','Tổng quan','dashboard.php']],
  'Quản lý thực thể' => [
    ['accounts','manage_accounts','Quản lý tài khoản','tai_khoan.php'],
    ['students','school','Quản lý sinh viên','sinh_vien.php'],
    ['lecturers','supervisor_account','Quản lý giảng viên','giang_vien.php'],
    ['enterprises','corporate_fare','Quản lý doanh nghiệp','doanh_nghiep.php']],
  'Chương trình & Khóa' => [
    ['majors','category','Quản lý ngành học','nganh.php'],
    ['years','calendar_month','Quản lý năm học','nam_hoc.php'],
    ['batches','layers','Quản lý đợt thực tập','dot_thuc_tap.php']],
  'Nghiệp vụ thực tập' => [
    ['jobs','work','Quản lý tin tuyển dụng','tin_tuyen_dung.php'],
    ['regs','assignment_turned_in','Quản lý đăng ký thực tập','dang_ky_thuc_tap.php'],
    ['notices','campaign','Quản lý thông báo','thong_bao.php']],
  'Hệ thống' => [
    ['stats','insights','Thống kê & Báo cáo','thong_ke.php'],
    ['settings','settings','Cài đặt hệ thống','cai_dat.php']],
];
$flash = flash();
?><!DOCTYPE html>
<html lang="vi"><head>
<meta charset="utf-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title><?= e($pageTitle ?? 'Quản lý thực tập') ?> • CTU CNTT&TT</title>
<link href="https://fonts.googleapis.com" rel="preconnect"/><link crossorigin href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>html,body{margin:0}::-webkit-scrollbar{display:none}</style>
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config={theme:{extend:{
colors:{"on-background":"#1b1c19","on-surface":"#1b1c19","on-surface-variant":"#3f4943","surface":"#fbf9f4","surface-dim":"#dcdad5","surface-container-lowest":"#ffffff","surface-container-low":"#f5f3ee","surface-container":"#f0eee9","surface-container-high":"#eae8e3","surface-container-highest":"#e4e2dd","primary":"#00482f","on-primary":"#ffffff","primary-container":"#006241","on-primary-container":"#8bdbb1","secondary":"#006c44","secondary-fixed":"#97f6c0","error-container":"#ffdad6","on-error":"#ffffff","house-green":"#1E3932","secondary-green":"#2B5148","light-green":"#D4E9E2","accent-gold":"#CBA258","section-ceramic":"#EDEBE9","hairline-border":"#E5E2DC","status-warning":"#FBBC05","status-error":"#C82014","outline":"#6f7a72"},
borderRadius:{DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"},
spacing:{"space-xs":"0.25rem","space-sm":"0.5rem","space-md":"1rem","space-lg":"1.5rem","space-xl":"2rem"},
fontFamily:{display:["Manrope"],title:["Manrope"],body:["Inter"]},
fontSize:{"display-lg":["40px",{lineHeight:"48px",letterSpacing:"-0.02em"}],"headline-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.015em"}],"headline-sm":["20px",{lineHeight:"28px"}],"title-md":["16px",{lineHeight:"24px"}],"body-md":["14px",{lineHeight:"21px"}],"body-sm":["12px",{lineHeight:"18px"}],"label-md":["13px",{lineHeight:"18px"}],"label-sm":["11px",{lineHeight:"16px",letterSpacing:"0.02em"}]}
}}};
</script>
</head>
<body class="bg-surface font-body text-body-md text-on-surface antialiased">
<aside class="fixed left-0 top-0 bottom-0 w-72 bg-house-green text-surface flex flex-col z-50">
  <div class="h-20 px-space-md flex items-center justify-between bg-primary shrink-0">
    <div class="flex flex-col"><span class="font-title font-semibold text-title-md uppercase leading-tight">CNTT&amp;TT • CTU</span><span class="text-label-sm text-secondary-fixed opacity-90">Thực tập tốt nghiệp</span></div>
  </div>
  <div class="p-space-md bg-secondary-green shrink-0 flex items-center gap-space-xs">
    <span class="material-symbols-outlined text-[18px] text-accent-gold">verified_user</span>
    <div class="flex flex-col"><span class="text-label-sm uppercase tracking-wider text-surface-dim">Chế độ phân quyền</span><span class="text-label-md font-semibold">Quản trị viên Khoa</span></div>
  </div>
  <nav class="flex-1 overflow-y-auto px-space-md py-space-sm space-y-space-xs">
  <?php foreach ($menu as $group => $items): ?>
    <div class="pt-space-sm pb-space-xs px-space-sm text-label-sm uppercase tracking-wider text-surface-dim/70"><?= e($group) ?></div>
    <?php foreach ($items as [$key,$icon,$label,$file]):
      $on = ($activePage ?? '') === $key; ?>
      <a href="<?= BASE_URL . '/admin/' . $file ?>" class="flex items-center justify-between px-space-sm py-2 rounded-lg transition-all <?= $on ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-surface-dim hover:bg-secondary-green hover:text-surface' ?>">
        <div class="flex items-center gap-space-sm"><span class="material-symbols-outlined text-[20px]"><?= $icon ?></span><span class="text-label-md"><?= e($label) ?></span></div>
        <?php if ($key === 'jobs' && $tinDangTuyen): ?><span class="px-2 py-0.5 rounded-full bg-status-warning/20 text-accent-gold text-label-sm"><?= $tinDangTuyen ?></span><?php endif; ?>
      </a>
    <?php endforeach; endforeach; ?>
  </nav>
  <div class="p-space-md bg-secondary-green shrink-0 flex items-center justify-between text-surface-dim">
    <div class="flex items-center gap-space-xs"><span class="h-2 w-2 rounded-full bg-secondary-fixed animate-pulse"></span><span class="text-label-sm">Hệ thống S-Intern v3.2</span></div>
    <a href="<?= BASE_URL ?>/logout.php" title="Đăng xuất" class="hover:text-surface"><span class="material-symbols-outlined text-[18px]">logout</span></a>
  </div>
</aside>

<div class="pl-72">
<header class="fixed top-0 left-72 right-0 h-20 bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 px-space-lg flex items-center justify-between">
  <div class="flex items-center gap-space-xs text-on-surface-variant text-label-md">
    <span class="material-symbols-outlined text-[18px]">home</span><span>Hệ thống</span><span>/</span>
    <span class="text-primary font-semibold">Quản lý thực tập CNTT&amp;TT</span>
  </div>
  <div class="flex items-center gap-space-sm">
    <div class="w-8 h-8 rounded-full bg-light-green text-primary flex items-center justify-center font-semibold"><?= e(mb_substr(trim($admin['ho_ten']), 0, 1)) ?></div>
    <div class="hidden lg:flex flex-col"><span class="text-label-md font-semibold"><?= e($admin['ho_ten']) ?></span><span class="text-label-sm text-on-surface-variant">Quản trị viên Khoa</span></div>
  </div>
</header>
<main class="pt-20 w-full bg-section-ceramic min-h-screen px-space-lg pb-space-lg"><div class="flex flex-col w-full pt-space-lg">
<?php if ($flash): ?>
  <div class="mb-space-md px-space-md py-3 rounded-xl text-label-md font-semibold <?= $flash['type']==='ok' ? 'bg-light-green text-primary' : 'bg-error-container text-status-error' ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>
