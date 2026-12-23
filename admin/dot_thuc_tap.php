<?php
require_once __DIR__ . '/../includes/helpers.php';
require_admin();
$pdo = db();
$self = BASE_URL . '/admin/dot_thuc_tap.php';

/* ===================== XỬ LÝ POST ===================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $act = $_POST['action'] ?? '';
    $id  = trim($_POST['ma_dot'] ?? '');
    try {
        if ($act === 'save') {
            $ten = trim($_POST['ten_dot'] ?? '');
            $nam = $_POST['ma_nam_hoc'] ?? '';
            $hk  = $_POST['hoc_ky'] ?? '';
            $bd  = $_POST['ngay_bd'] ?? '';
            $kt  = $_POST['ngay_kt'] ?? '';
            $tt  = $_POST['trang_thai'] ?? 'Sap dien ra';
            $err = [];
            if ($ten === '' || mb_strlen($ten) > 100) $err[] = 'Tên đợt bắt buộc, tối đa 100 ký tự.';
            if (!isset(HOC_KY[$hk])) $err[] = 'Học kỳ không hợp lệ.';
            if (!isset(TRANG_THAI_DOT[$tt])) $err[] = 'Trạng thái không hợp lệ.';
            if (!strtotime($bd) || !strtotime($kt)) $err[] = 'Ngày bắt đầu/kết thúc không hợp lệ.';
            elseif ($kt < $bd) $err[] = 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.';
            $chk = $pdo->prepare('SELECT 1 FROM nam_hoc WHERE MA_NAM_HOC=?'); $chk->execute([$nam]);
            if (!$chk->fetchColumn()) $err[] = 'Năm học không tồn tại.';
            if ($err) { flash('err', implode(' ', $err)); redirect($_SERVER['HTTP_REFERER'] ?? $self); }

            if ($id !== '') {
                $pdo->prepare('UPDATE dot_thuc_tap SET TEN_DOT=?, MA_NAM_HOC=?, HOC_KY=?, NGAY_BAT_DAU=?, NGAY_KET_THUC=?, TRANG_THAI=? WHERE MA_DOT=?')
                    ->execute([$ten, $nam, $hk, $bd, $kt, $tt, $id]);
                flash('ok', 'Đã cập nhật đợt thực tập.');
            } else {
                $n = (int)$pdo->query("SELECT COALESCE(MAX(CAST(SUBSTRING(MA_DOT,4) AS UNSIGNED)),0) FROM dot_thuc_tap WHERE MA_DOT LIKE 'DOT%'")->fetchColumn() + 1;
                $new = 'DOT' . str_pad((string)$n, 3, '0', STR_PAD_LEFT);
                $pdo->prepare('INSERT INTO dot_thuc_tap (MA_DOT, MA_NAM_HOC, MA_ADMIN, TEN_DOT, NGAY_BAT_DAU, NGAY_KET_THUC, HOC_KY, TRANG_THAI) VALUES (?,?,?,?,?,?,?,?)')
                    ->execute([$new, $nam, $_SESSION['admin']['ma_admin'], $ten, $bd, $kt, $hk, $tt]);
                flash('ok', "Đã tạo đợt thực tập mới ($new).");
            }
        } elseif ($act === 'duplicate') {
            $st = $pdo->prepare('SELECT * FROM dot_thuc_tap WHERE MA_DOT=?'); $st->execute([$id]);
            if ($d = $st->fetch()) {
                $n = (int)$pdo->query("SELECT COALESCE(MAX(CAST(SUBSTRING(MA_DOT,4) AS UNSIGNED)),0) FROM dot_thuc_tap WHERE MA_DOT LIKE 'DOT%'")->fetchColumn() + 1;
                $new = 'DOT' . str_pad((string)$n, 3, '0', STR_PAD_LEFT);
                $pdo->prepare('INSERT INTO dot_thuc_tap (MA_DOT, MA_NAM_HOC, MA_ADMIN, TEN_DOT, NGAY_BAT_DAU, NGAY_KET_THUC, HOC_KY, TRANG_THAI) VALUES (?,?,?,?,?,?,?,?)')
                    ->execute([$new, $d['MA_NAM_HOC'], $_SESSION['admin']['ma_admin'], mb_substr($d['TEN_DOT'], 0, 88) . ' (bản sao)', $d['NGAY_BAT_DAU'], $d['NGAY_KET_THUC'], $d['HOC_KY'], 'Sap dien ra']);
                flash('ok', "Đã nhân bản thành $new. Hãy chỉnh lại thời gian cho đợt mới.");
            }
        } elseif ($act === 'close') {
            $pdo->prepare("UPDATE dot_thuc_tap SET TRANG_THAI='Da ket thuc' WHERE MA_DOT=?")->execute([$id]);
            flash('ok', 'Đã khóa đợt tiếp nhận (chuyển sang Đã kết thúc).');
        } elseif ($act === 'delete') {
            $c = $pdo->prepare('SELECT COUNT(*) FROM dang_ky_thuc_tap WHERE MA_DOT=?'); $c->execute([$id]);
            if ($c->fetchColumn() > 0) flash('err', 'Không thể xóa: đợt này đã có sinh viên đăng ký.');
            else { $pdo->prepare('DELETE FROM dot_thuc_tap WHERE MA_DOT=?')->execute([$id]); flash('ok', 'Đã xóa đợt thực tập.'); }
        }
    } catch (PDOException $ex) {
        flash('err', 'Lỗi CSDL: ' . $ex->getMessage());
    }
    redirect($_SERVER['HTTP_REFERER'] ?? $self);
}

/* ===================== TRUY VẤN ===================== */
$years = $pdo->query('SELECT * FROM nam_hoc ORDER BY TEN_NAM_HOC DESC')->fetchAll();
$fYear = $_GET['nam'] ?? '';
$fQ    = trim($_GET['q'] ?? '');
$fTT   = $_GET['tt'] ?? '';
$page  = max(1, (int)($_GET['p'] ?? 1));
$per   = 5;

$where = []; $args = [];
if ($fYear !== '') { $where[] = 'd.MA_NAM_HOC = ?'; $args[] = $fYear; }
if ($fTT !== '' && isset(TRANG_THAI_DOT[$fTT])) { $where[] = 'd.TRANG_THAI = ?'; $args[] = $fTT; }
if ($fQ !== '') { $where[] = '(d.TEN_DOT LIKE ? OR d.MA_DOT LIKE ?)'; $args[] = "%$fQ%"; $args[] = "%$fQ%"; }
$wsql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$base = 'FROM dot_thuc_tap d JOIN nam_hoc n ON n.MA_NAM_HOC=d.MA_NAM_HOC LEFT JOIN admin a ON a.MA_ADMIN=d.MA_ADMIN';
$cnt = $pdo->prepare("SELECT COUNT(*) $base $wsql"); $cnt->execute($args);
$total = (int)$cnt->fetchColumn();
$pages = max(1, (int)ceil($total / $per));
$page  = min($page, $pages);
$off   = ($page - 1) * $per;

$st = $pdo->prepare("SELECT d.*, n.TEN_NAM_HOC, a.HO_TEN AS TEN_ADMIN,
        (SELECT COUNT(DISTINCT k.MA_SV) FROM dang_ky_thuc_tap k WHERE k.MA_DOT=d.MA_DOT) AS SO_SV
        $base $wsql ORDER BY d.NGAY_BAT_DAU DESC, d.MA_DOT DESC LIMIT $per OFFSET $off");
$st->execute($args);
$rows = $st->fetchAll();

// KPI (theo năm học đang lọc)
$kw = $fYear !== '' ? 'WHERE MA_NAM_HOC = ?' : ''; $ka = $fYear !== '' ? [$fYear] : [];
$k = $pdo->prepare("SELECT SUM(TRANG_THAI='Dang dien ra') dang, SUM(TRANG_THAI='Sap dien ra') sap, SUM(TRANG_THAI='Da ket thuc') xong, COUNT(*) tong FROM dot_thuc_tap $kw");
$k->execute($ka); $kpi = $k->fetch();
$nx = $pdo->prepare("SELECT TEN_DOT, NGAY_BAT_DAU FROM dot_thuc_tap WHERE TRANG_THAI='Sap dien ra' " . ($fYear !== '' ? 'AND MA_NAM_HOC=? ' : '') . 'ORDER BY NGAY_BAT_DAU ASC LIMIT 1');
$nx->execute($ka); $next = $nx->fetch();
$sv = $pdo->prepare("SELECT COUNT(DISTINCT k.MA_SV, k.MA_DOT) FROM dang_ky_thuc_tap k JOIN dot_thuc_tap d ON d.MA_DOT=k.MA_DOT WHERE d.TRANG_THAI='Da ket thuc' " . ($fYear !== '' ? 'AND d.MA_NAM_HOC=?' : ''));
$sv->execute($ka); $svXong = (int)$sv->fetchColumn();
$tong = max(1, (int)$kpi['tong']);

// Đợt nổi bật (hero): đợt đang diễn ra mới nhất
$h = $pdo->prepare("SELECT d.*, n.TEN_NAM_HOC, a.HO_TEN AS TEN_ADMIN $base WHERE d.TRANG_THAI='Dang dien ra' " . ($fYear !== '' ? 'AND d.MA_NAM_HOC=? ' : '') . 'ORDER BY d.NGAY_BAT_DAU DESC LIMIT 1');
$h->execute($ka); $hero = $h->fetch();
$stages = []; $heroPct = 0; $hSV = 0; $hChiTieu = 0; $curStage = 0;
if ($hero) {
    $id = $hero['MA_DOT'];
    $q = fn($sql) => (function() use ($pdo, $sql, $hero) { $s = $pdo->prepare($sql); $s->execute([$hero['NGAY_BAT_DAU'], $hero['NGAY_KET_THUC'] . ' 23:59:59']); return (int)$s->fetchColumn(); })();
    $s1 = $pdo->prepare('SELECT COUNT(*) FROM dang_ky_thuc_tap WHERE MA_DOT=?'); $s1->execute([$id]); $nHoSo = (int)$s1->fetchColumn();
    $s2 = $pdo->prepare('SELECT COUNT(DISTINCT MA_SV) FROM dang_ky_thuc_tap WHERE MA_DOT=?'); $s2->execute([$id]); $hSV = (int)$s2->fetchColumn();
    $s3 = $pdo->prepare('SELECT COALESCE(SUM(v.SO_LUONG),0) FROM vi_tri_thuc_tap v WHERE v.MA_TIN IN (SELECT DISTINCT MA_TIN FROM dang_ky_thuc_tap WHERE MA_DOT=?)'); $s3->execute([$id]); $hChiTieu = (int)$s3->fetchColumn();
    $nDN = $q('SELECT COUNT(DISTINCT MA_DN) FROM lich_phong_van WHERE THOI_GIAN BETWEEN ? AND ?');
    $nNK = $q('SELECT COUNT(*) FROM nhat_ky_thuc_tap WHERE NGAY BETWEEN ? AND ?');
    $nBC = $q('SELECT COUNT(*) FROM bao_cao_thuc_tap WHERE NGAY_NOP BETWEEN ? AND ?');

    $s = strtotime($hero['NGAY_BAT_DAU']); $e = strtotime($hero['NGAY_KET_THUC']); $tot = max(86400, $e - $s);
    $today = strtotime(date('Y-m-d'));
    $heroPct = (int)max(0, min(100, round(($today - $s) / $tot * 100)));
    $cum = [0, .33, .44, .92, 1];   // tỷ lệ chia 4 giai đoạn theo khung thời gian của đợt
    $meta = [
        ['Đăng ký & Nộp hồ sơ', 'how_to_reg', "Đã nhận $nHoSo hồ sơ"],
        ['Phỏng vấn & Tiếp nhận', 'business', "$nDN doanh nghiệp có lịch PV"],
        ['Thực tập & Viết nhật ký', 'menu_book', "$nNK nhật ký đã ghi"],
        ['Nộp báo cáo & Đánh giá', 'assignment_turned_in', "$nBC báo cáo đã nộp"],
    ];
    for ($i = 0; $i < 4; $i++) {
        $a = $s + (int)round($tot * $cum[$i]);
        $b = $i === 3 ? $e : $s + (int)round($tot * $cum[$i + 1]) - 86400;
        $state = $today < $a ? 'next' : ($today <= $b ? 'now' : 'done');
        if ($state === 'now') $curStage = $i + 1;
        $stages[] = ['name' => $meta[$i][0], 'icon' => $meta[$i][1], 'info' => $meta[$i][2], 'a' => $a, 'b' => $b, 'state' => $state];
    }
    if (!$curStage) { foreach ($stages as $i => $sg) if ($sg['state'] === 'next') { $stages[$i]['state'] = 'soon'; break; } }
}

function qs(array $over = []): string {
    return '?' . http_build_query(array_filter(array_merge($_GET, $over), fn($v) => $v !== '' && $v !== null));
}
function badge(string $tt): string {
    return match ($tt) {
        'Dang dien ra' => '<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-light-green text-primary text-label-sm font-semibold"><span class="h-1.5 w-1.5 rounded-full bg-primary"></span>Đang diễn ra</span>',
        'Sap dien ra'  => '<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#FEF3C7] text-[#B45309] text-label-sm font-semibold">Sắp diễn ra</span>',
        default        => '<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant text-label-sm font-medium">Đã kết thúc</span>',
    };
}

$pageTitle = 'Quản lý đợt thực tập'; $activePage = 'batches';
require __DIR__ . '/../includes/header.php';
$curYearName = '';
foreach ($years as $y) if ($y['MA_NAM_HOC'] === $fYear) $curYearName = $y['TEN_NAM_HOC'];
?>

<!-- Thanh tiêu đề & hành động -->
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-space-md mb-space-xl">
  <div>
    <div class="text-on-surface-variant text-label-sm uppercase tracking-wider mb-1">Năm học: <span class="text-primary font-semibold"><?= $curYearName ? e($curYearName) : 'Tất cả' ?></span></div>
    <h1 class="font-display font-bold text-headline-lg text-house-green">Quản lý Đợt Thực tập</h1>
    <p class="text-on-surface-variant mt-1 max-w-xl">Cấu hình niên giám, theo dõi tiến độ các đợt thực tập tốt nghiệp và quy chế đào tạo thực địa của Khoa.</p>
  </div>
  <div class="flex flex-wrap items-center gap-space-sm shrink-0">
    <form method="get" class="relative">
      <input type="hidden" name="q" value="<?= e($fQ) ?>"><input type="hidden" name="tt" value="<?= e($fTT) ?>">
      <span class="material-symbols-outlined absolute left-4 top-3 text-[19px] text-primary pointer-events-none">calendar_today</span>
      <select name="nam" onchange="this.form.submit()" class="h-11 pl-11 pr-4 rounded-full bg-white shadow-sm text-label-md font-semibold outline-none cursor-pointer hover:bg-surface-container">
        <option value="">Năm học: Tất cả</option>
        <?php foreach ($years as $y): ?><option value="<?= e($y['MA_NAM_HOC']) ?>" <?= $fYear === $y['MA_NAM_HOC'] ? 'selected' : '' ?>>Năm học: <?= e($y['TEN_NAM_HOC']) ?></option><?php endforeach; ?>
      </select>
    </form>
    <a href="dot_thuc_tap_export.php<?= qs() ?>" class="h-11 px-5 rounded-full bg-white text-on-surface hover:text-primary text-label-md font-semibold shadow-sm hover:bg-surface-container transition flex items-center gap-2">
      <span class="material-symbols-outlined text-[19px] text-secondary">file_download</span>Xuất dữ liệu</a>
    <button type="button" onclick="openModal()" class="h-11 px-6 rounded-full bg-primary-container text-on-primary text-label-md font-semibold shadow-md hover:bg-primary transition flex items-center gap-2 active:scale-95">
      <span class="material-symbols-outlined text-[20px]">add_circle</span>Tạo Đợt Thực tập Mới</button>
  </div>
</div>

<!-- KPI -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg mb-space-xl">
  <?php
  $cards = [
    ['Trạng thái vận hành', sprintf('%02d', $kpi['dang']), 'Đợt đang diễn ra', 'text-house-green', 'text-secondary', 'play_circle', 'bg-light-green/70 text-primary', $hero ? e($hero['TEN_DOT']) : 'Hiện chưa có đợt nào đang diễn ra', 'bg-secondary', round($kpi['dang'] / $tong * 100)],
    ['Kế hoạch tiếp theo', sprintf('%02d', $kpi['sap']), 'Đợt sắp mở ghi danh', 'text-accent-gold', 'text-on-surface', 'schedule', 'bg-status-warning/15 text-accent-gold', $next ? e($next['TEN_DOT']) . ' (Khai mở: ' . dmy($next['NGAY_BAT_DAU']) . ')' : 'Chưa có kế hoạch mới', 'bg-accent-gold', round($kpi['sap'] / $tong * 100)],
    ['Lưu trữ đào tạo', sprintf('%02d', $kpi['xong']), 'Đợt đã hoàn thành', 'text-on-surface', 'text-on-surface-variant', 'inventory_2', 'bg-surface-container text-on-surface-variant', 'Tổng cộng ' . number_format($svXong, 0, ',', '.') . ' lượt sinh viên đã tham gia', 'bg-on-surface-variant/40', round($kpi['xong'] / $tong * 100)],
  ];
  foreach ($cards as [$lb, $num, $cap, $cn, $cc, $ic, $icc, $desc, $bar, $pc]): ?>
  <div class="bg-white rounded-xl p-space-lg shadow-sm">
    <div class="flex items-start justify-between gap-3">
      <div>
        <span class="text-label-sm uppercase tracking-wider text-on-surface-variant"><?= $lb ?></span>
        <div class="flex items-baseline gap-2 mt-1"><span class="font-display font-bold text-display-lg <?= $cn ?>"><?= $num ?></span><span class="text-label-md font-semibold <?= $cc ?>"><?= $cap ?></span></div>
        <p class="text-body-sm text-on-surface-variant mt-2"><?= $desc ?></p>
      </div>
      <div class="w-12 h-12 rounded-full flex items-center justify-center shrink-0 <?= $icc ?>"><span class="material-symbols-outlined text-[26px]"><?= $ic ?></span></div>
    </div>
    <div class="w-full bg-surface-container-high h-1.5 rounded-full mt-4 overflow-hidden"><div class="<?= $bar ?> h-full rounded-full" style="width:<?= (int)$pc ?>%"></div></div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Đợt nổi bật -->
<?php if ($hero): ?>
<div class="bg-white rounded-xl p-space-lg lg:p-space-xl shadow-md mb-space-xl relative overflow-hidden">
  <div class="absolute -top-12 -right-12 w-64 h-64 rounded-full bg-light-green/30 blur-3xl pointer-events-none"></div>
  <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-space-lg relative">
    <div class="flex-1">
      <div class="flex flex-wrap items-center gap-space-sm mb-2">
        <span class="px-3 py-1 rounded-full bg-light-green text-primary text-label-sm font-semibold flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-primary animate-ping"></span>Đang diễn ra</span>
        <span class="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant text-label-sm">Mã đợt: <?= e($hero['MA_DOT']) ?></span>
        <span class="px-3 py-1 rounded-full bg-surface-container-low text-primary text-label-sm font-medium">CTU • Khoa CNTT&amp;TT</span>
      </div>
      <h2 class="font-display font-bold text-headline-lg text-house-green"><?= e($hero['TEN_DOT']) ?></h2>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-space-md mt-space-md">
        <?php foreach ([
          ['Niên khóa / Kỳ', $hero['TEN_NAM_HOC'] . ' • ' . (HOC_KY[$hero['HOC_KY']] ?? $hero['HOC_KY']), 'text-house-green'],
          ['Khung thời gian', dmy($hero['NGAY_BAT_DAU']) . ' – ' . dmy($hero['NGAY_KET_THUC']), ''],
          ['Cán bộ phụ trách', $hero['TEN_ADMIN'] ?? '—', ''],
          ['Quy mô chỉ tiêu', $hSV . ' / ' . $hChiTieu . ' Sinh viên', 'text-primary'],
        ] as [$l, $v, $c]): ?>
        <div><div class="text-label-sm text-on-surface-variant uppercase tracking-wider"><?= $l ?></div><div class="font-title font-semibold text-title-md mt-0.5 <?= $c ?>"><?= e($v) ?></div></div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="flex flex-wrap lg:flex-col gap-space-xs shrink-0 lg:w-56">
      <a href="dang_ky_thuc_tap.php?dot=<?= e($hero['MA_DOT']) ?>" class="w-full h-10 px-4 rounded-full bg-primary text-on-primary text-label-md font-semibold hover:bg-house-green transition flex items-center justify-center gap-2 active:scale-95 shadow-sm"><span class="material-symbols-outlined text-[18px]">group</span>Quản lý danh sách SV</a>
      <button type="button" onclick='openModal(<?= e(json_encode(['id'=>$hero['MA_DOT'],'ten'=>$hero['TEN_DOT'],'nam'=>$hero['MA_NAM_HOC'],'hk'=>$hero['HOC_KY'],'bd'=>$hero['NGAY_BAT_DAU'],'kt'=>$hero['NGAY_KET_THUC'],'tt'=>$hero['TRANG_THAI']])) ?>)' class="w-full h-10 px-4 rounded-full bg-surface-container-low text-primary hover:bg-light-green text-label-md font-semibold transition flex items-center justify-center gap-2"><span class="material-symbols-outlined text-[18px]">more_time</span>Thiết lập thời gian</button>
      <form method="post" onsubmit="return confirm('Khóa đợt này? Trạng thái sẽ chuyển sang Đã kết thúc.')" class="w-full">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="close"><input type="hidden" name="ma_dot" value="<?= e($hero['MA_DOT']) ?>">
        <button class="w-full h-10 px-4 rounded-full bg-white text-status-error hover:bg-error-container text-label-md font-semibold transition flex items-center justify-center gap-2"><span class="material-symbols-outlined text-[18px]">lock_clock</span>Khóa đợt tiếp nhận</button>
      </form>
    </div>
  </div>
  <div class="mt-space-lg pt-space-md relative">
    <div class="flex items-center justify-between mb-space-sm">
      <span class="text-label-md font-semibold text-house-green uppercase tracking-wider flex items-center gap-1.5"><span class="material-symbols-outlined text-secondary text-[20px]">account_tree</span>Lộ trình 4 giai đoạn thực hiện</span>
      <span class="text-label-sm text-on-surface-variant"><?= $curStage ? "Hiện tại: Giai đoạn $curStage ($heroPct% thời gian)" : "Tiến độ thời gian: $heroPct%" ?></span>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-space-sm">
      <?php foreach ($stages as $i => $sg):
        $now = $sg['state'] === 'now'; $soon = $sg['state'] === 'soon'; $done = $sg['state'] === 'done'; ?>
      <div class="p-space-md rounded-xl <?= $now ? 'bg-light-green/60' : 'bg-surface-container-low' ?> <?= $sg['state'] === 'next' ? 'opacity-85' : '' ?>">
        <div class="flex items-center justify-between mb-1.5">
          <span class="w-6 h-6 rounded-full text-label-sm flex items-center justify-center font-bold <?= $now || $done ? 'bg-primary text-on-primary' : 'bg-surface-container-highest text-on-surface' ?>"><?= $done ? '✓' : $i + 1 ?></span>
          <?php if ($now): ?><span class="px-2 py-0.5 rounded-full bg-primary text-on-primary text-label-sm">Đang mở</span>
          <?php elseif ($soon): ?><span class="px-2 py-0.5 rounded-full bg-status-warning/20 text-accent-gold text-label-sm">Sắp tới</span>
          <?php elseif ($done): ?><span class="text-label-sm text-on-surface-variant">Hoàn tất</span>
          <?php else: ?><span class="text-label-sm text-on-surface-variant">Chờ kích hoạt</span><?php endif; ?>
        </div>
        <div class="font-title font-bold text-title-md text-house-green"><?= e($sg['name']) ?></div>
        <p class="text-body-sm text-on-surface-variant mt-1"><?= date('d/m', $sg['a']) ?> – <?= date('d/m/Y', $sg['b']) ?></p>
        <div class="mt-2 text-label-sm flex items-center gap-1 <?= $now ? 'text-primary font-semibold' : 'text-on-surface-variant' ?>"><span class="material-symbols-outlined text-[16px]"><?= $sg['icon'] ?></span><?= e($sg['info']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Danh bạ các đợt -->
<div class="bg-white rounded-xl p-space-lg shadow-sm">
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-space-md mb-space-md">
    <div>
      <h3 class="font-display font-bold text-headline-sm text-house-green">Lịch sử &amp; Danh bạ các đợt thực tập</h3>
      <p class="text-body-sm text-on-surface-variant">Lưu vết niên giám và cấu hình của các đợt đã diễn ra hoặc đang lưu trữ</p>
    </div>
    <form method="get" class="flex flex-wrap items-center gap-space-sm">
      <input type="hidden" name="nam" value="<?= e($fYear) ?>">
      <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant text-[18px]">search</span>
        <input name="q" value="<?= e($fQ) ?>" placeholder="Tìm tên đợt, mã đợt..." class="h-10 pl-9 pr-4 rounded-full bg-surface-container text-body-sm outline-none focus:bg-white focus:ring-2 focus:ring-primary-container/40 transition">
      </div>
      <select name="tt" onchange="this.form.submit()" class="h-10 px-4 rounded-full bg-surface-container text-label-sm font-semibold outline-none cursor-pointer">
        <option value="">Tất cả trạng thái</option>
        <?php foreach (TRANG_THAI_DOT as $v => $l): ?><option value="<?= $v ?>" <?= $fTT === $v ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?>
      </select>
    </form>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead><tr class="bg-surface-container-low text-on-surface-variant text-label-sm uppercase tracking-wider">
        <th class="py-3 px-4 rounded-l-lg">Tên đợt / Mã định danh</th><th class="py-3 px-4">Năm học &amp; Kỳ</th><th class="py-3 px-4">Thời gian diễn ra</th>
        <th class="py-3 px-4">Số lượng SV</th><th class="py-3 px-4">Trạng thái</th><th class="py-3 px-4 text-right rounded-r-lg">Thao tác</th>
      </tr></thead>
      <tbody>
      <?php if (!$rows): ?><tr><td colspan="6" class="py-10 text-center text-on-surface-variant">Không có đợt thực tập nào phù hợp.</td></tr><?php endif; ?>
      <?php foreach ($rows as $r):
        $act = $r['TRANG_THAI'] === 'Dang dien ra';
        $days = (int)((strtotime($r['NGAY_KET_THUC']) - strtotime($r['NGAY_BAT_DAU'])) / 86400) + 1;
        $left = (int)ceil((strtotime($r['NGAY_KET_THUC']) - strtotime(date('Y-m-d'))) / 86400);
        $js = e(json_encode(['id'=>$r['MA_DOT'],'ten'=>$r['TEN_DOT'],'nam'=>$r['MA_NAM_HOC'],'hk'=>$r['HOC_KY'],'bd'=>$r['NGAY_BAT_DAU'],'kt'=>$r['NGAY_KET_THUC'],'tt'=>$r['TRANG_THAI']])); ?>
      <tr class="hover:bg-surface-container-low/70 transition-colors">
        <td class="py-3.5 px-4"><div class="flex items-center gap-space-sm">
          <div class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 <?= $act ? 'bg-light-green text-primary' : 'bg-surface-container text-on-surface-variant' ?>"><span class="material-symbols-outlined text-[20px]"><?= $r['HOC_KY'] === 'HE' ? 'wb_sunny' : 'layers' ?></span></div>
          <div><div class="font-title font-semibold text-title-md <?= $act ? 'text-primary' : '' ?>"><?= e($r['TEN_DOT']) ?></div>
          <div class="text-label-sm text-on-surface-variant"><?= e($r['MA_DOT']) ?> • <?= e($r['TEN_ADMIN'] ?? '—') ?></div></div></div></td>
        <td class="py-3.5 px-4"><span class="text-label-md font-medium"><?= e($r['TEN_NAM_HOC']) ?></span><span class="text-body-sm text-on-surface-variant block"><?= e(HOC_KY[$r['HOC_KY']] ?? $r['HOC_KY']) ?></span></td>
        <td class="py-3.5 px-4"><div class="text-body-sm font-medium"><?= dmy($r['NGAY_BAT_DAU']) ?> – <?= dmy($r['NGAY_KET_THUC']) ?></div>
          <?php if ($act && $left >= 0): ?><span class="text-label-sm text-secondary font-semibold">Còn <?= $left ?> ngày</span>
          <?php else: ?><span class="text-label-sm text-on-surface-variant"><?= round($days / 30, 1) ?> tháng đào tạo</span><?php endif; ?></td>
        <td class="py-3.5 px-4 font-semibold"><span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] <?= $act ? 'text-primary' : 'text-on-surface-variant' ?>">school</span><?= number_format((int)$r['SO_SV'], 0, ',', '.') ?> sinh viên</span></td>
        <td class="py-3.5 px-4"><?= badge($r['TRANG_THAI']) ?></td>
        <td class="py-3.5 px-4"><div class="flex items-center justify-end gap-1">
          <button type="button" title="Chỉnh sửa cấu hình" onclick='openModal(<?= $js ?>)' class="p-2 rounded-full hover:bg-surface-container text-on-surface-variant hover:text-primary transition"><span class="material-symbols-outlined text-[19px]">edit</span></button>
          <form method="post"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="duplicate"><input type="hidden" name="ma_dot" value="<?= e($r['MA_DOT']) ?>">
            <button title="Nhân bản đợt này" class="p-2 rounded-full hover:bg-surface-container text-on-surface-variant hover:text-primary transition"><span class="material-symbols-outlined text-[19px]">content_copy</span></button></form>
          <a title="Danh sách đăng ký" href="dang_ky_thuc_tap.php?dot=<?= e($r['MA_DOT']) ?>" class="p-2 rounded-full hover:bg-surface-container text-on-surface-variant hover:text-primary transition"><span class="material-symbols-outlined text-[19px]">bar_chart</span></a>
          <form method="post" onsubmit="return confirm('Xóa đợt «<?= e(addslashes($r['TEN_DOT'])) ?>»? Chỉ xóa được khi chưa có đăng ký.')"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="ma_dot" value="<?= e($r['MA_DOT']) ?>">
            <button title="Xóa đợt" class="p-2 rounded-full hover:bg-error-container text-on-surface-variant hover:text-status-error transition"><span class="material-symbols-outlined text-[19px]">delete</span></button></form>
        </div></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="flex flex-col sm:flex-row items-center justify-between gap-space-sm mt-space-md pt-space-sm">
    <div class="text-body-sm text-on-surface-variant">Hiển thị <b class="text-on-surface"><?= $total ? $off + 1 : 0 ?> - <?= min($off + $per, $total) ?></b> của <b class="text-on-surface"><?= $total ?></b> đợt thực tập đã thiết lập</div>
    <div class="flex items-center gap-1">
      <a href="<?= $page > 1 ? qs(['p' => $page - 1]) : '#' ?>" class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:bg-light-green transition <?= $page <= 1 ? 'opacity-40 pointer-events-none' : '' ?>"><span class="material-symbols-outlined text-[18px]">chevron_left</span></a>
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a href="<?= qs(['p' => $i]) ?>" class="w-8 h-8 rounded-full text-label-sm font-semibold flex items-center justify-center transition <?= $i === $page ? 'bg-primary text-on-primary' : 'bg-surface-container hover:bg-light-green' ?>"><?= $i ?></a>
      <?php endfor; ?>
      <a href="<?= $page < $pages ? qs(['p' => $page + 1]) : '#' ?>" class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:bg-light-green transition <?= $page >= $pages ? 'opacity-40 pointer-events-none' : '' ?>"><span class="material-symbols-outlined text-[18px]">chevron_right</span></a>
    </div>
  </div>
</div>

<!-- Modal Tạo / Sửa đợt -->
<div id="batchModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-space-md bg-house-green/40 backdrop-blur-sm">
  <div class="w-full max-w-2xl bg-white rounded-xl shadow-xl overflow-hidden flex flex-col max-h-[92vh]">
    <div class="px-space-lg py-space-md bg-surface-container-low flex items-center justify-between">
      <div class="flex items-center gap-space-sm">
        <div class="w-10 h-10 rounded-full bg-light-green text-primary flex items-center justify-center"><span class="material-symbols-outlined">playlist_add</span></div>
        <div><h3 id="mTitle" class="font-display font-bold text-headline-sm text-house-green">Thêm Đợt Thực Tập Mới</h3><p class="text-body-sm text-on-surface-variant">Thông tin lưu vào bảng <code>dot_thuc_tap</code></p></div>
      </div>
      <button type="button" onclick="closeModal()" class="w-8 h-8 rounded-full hover:bg-surface-container flex items-center justify-center"><span class="material-symbols-outlined text-[20px]">close</span></button>
    </div>
    <form method="post" id="batchForm" class="p-space-lg overflow-y-auto space-y-space-md">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="ma_dot" id="f_id">
      <div><label class="block text-label-md font-semibold mb-1">Tên đợt thực tập <span class="text-status-error">*</span></label>
        <input name="ten_dot" id="f_ten" maxlength="100" required placeholder="Ví dụ: Đợt Thực tập Học kỳ 2 Năm học 2026–2027" class="w-full h-11 px-4 rounded-lg bg-surface-container-low outline-none focus:bg-white focus:ring-2 focus:ring-primary-container/40"></div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
        <div><label class="block text-label-md font-semibold mb-1">Năm học <span class="text-status-error">*</span></label>
          <select name="ma_nam_hoc" id="f_nam" required class="w-full h-11 px-3 rounded-lg bg-surface-container-low outline-none cursor-pointer">
            <?php foreach ($years as $y): ?><option value="<?= e($y['MA_NAM_HOC']) ?>"><?= e($y['TEN_NAM_HOC']) ?></option><?php endforeach; ?></select></div>
        <div><label class="block text-label-md font-semibold mb-1">Học kỳ áp dụng <span class="text-status-error">*</span></label>
          <select name="hoc_ky" id="f_hk" required class="w-full h-11 px-3 rounded-lg bg-surface-container-low outline-none cursor-pointer">
            <?php foreach (HOC_KY as $v => $l): ?><option value="<?= $v ?>"><?= $l ?></option><?php endforeach; ?></select></div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
        <div><label class="block text-label-md font-semibold mb-1">Ngày bắt đầu <span class="text-status-error">*</span></label>
          <input type="date" name="ngay_bd" id="f_bd" required class="w-full h-11 px-3 rounded-lg bg-surface-container-low outline-none focus:bg-white focus:ring-2 focus:ring-primary-container/40"></div>
        <div><label class="block text-label-md font-semibold mb-1">Ngày kết thúc <span class="text-status-error">*</span></label>
          <input type="date" name="ngay_kt" id="f_kt" required class="w-full h-11 px-3 rounded-lg bg-surface-container-low outline-none focus:bg-white focus:ring-2 focus:ring-primary-container/40"></div>
      </div>
      <div><label class="block text-label-md font-semibold mb-1">Trạng thái</label>
        <select name="trang_thai" id="f_tt" class="w-full h-11 px-3 rounded-lg bg-surface-container-low outline-none cursor-pointer">
          <?php foreach (TRANG_THAI_DOT as $v => $l): ?><option value="<?= $v ?>"><?= $l ?></option><?php endforeach; ?></select></div>
    </form>
    <div class="px-space-lg py-space-md bg-surface-container-low flex items-center justify-end gap-space-sm">
      <button type="button" onclick="closeModal()" class="h-10 px-5 rounded-full text-on-surface-variant hover:bg-surface-container text-label-md font-semibold">Hủy bỏ</button>
      <button form="batchForm" class="h-10 px-6 rounded-full bg-primary-container text-on-primary text-label-md font-semibold hover:bg-primary shadow-sm active:scale-95 transition">Lưu &amp; Khởi tạo Đợt</button>
    </div>
  </div>
</div>

<script>
const modal = document.getElementById('batchModal');
function openModal(d) {
  const $ = id => document.getElementById(id);
  d = d || {};
  $('mTitle').textContent = d.id ? 'Chỉnh sửa Đợt Thực Tập' : 'Thêm Đợt Thực Tập Mới';
  $('f_id').value = d.id || ''; $('f_ten').value = d.ten || '';
  if (d.nam) $('f_nam').value = d.nam; if (d.hk) $('f_hk').value = d.hk; else $('f_hk').selectedIndex = 0;
  $('f_bd').value = d.bd || ''; $('f_kt').value = d.kt || ''; $('f_tt').value = d.tt || 'Sap dien ra';
  modal.classList.remove('hidden'); modal.classList.add('flex'); document.body.style.overflow = 'hidden';
}
function closeModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); document.body.style.overflow = ''; }
modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
document.getElementById('f_bd').addEventListener('change', e => { document.getElementById('f_kt').min = e.target.value; });
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
