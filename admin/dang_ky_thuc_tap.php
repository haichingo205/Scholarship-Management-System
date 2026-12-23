<?php
require_once __DIR__ . '/../includes/helpers.php';
require_admin();
$pdo = db();
$admin = $_SESSION['admin'];

function status_label(string $s): string {
    return match ($s) {
        'Da duyet' => 'Đã duyệt', 'Tu choi' => 'Từ chối', default => 'Chờ duyệt'
    };
}
function status_class(string $s): string {
    return match ($s) {
        'Da duyet' => 'approved', 'Tu choi' => 'rejected', default => 'pending'
    };
}

// Xử lý duyệt / từ chối / phân công giảng viên / ghi chú.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = trim($_POST['ma_dang_ky'] ?? '');
    $action = $_POST['action'] ?? '';
    $allowed = ['Da duyet', 'Tu choi', 'Cho duyet'];
    $check = $pdo->prepare('SELECT MA_DANG_KY FROM dang_ky_thuc_tap WHERE MA_DANG_KY = ?');
    $check->execute([$id]);
    if (!$check->fetchColumn()) {
        $_SESSION['flash'] = ['type'=>'error','message'=>'Không tìm thấy đơn đăng ký.'];
    } elseif ($action === 'approve' || $action === 'reject') {
        $status = $action === 'approve' ? 'Da duyet' : 'Tu choi';
        $note = trim($_POST['ghi_chu'] ?? '');
        $gv = trim($_POST['ma_gv'] ?? '');
        $stmt = $pdo->prepare('UPDATE dang_ky_thuc_tap SET TRANG_THAI=?, NGAY_DUYET=CURDATE(), MA_GV_DUYET=?, GHI_CHU=? WHERE MA_DANG_KY=?');
        $stmt->execute([$status, $gv !== '' ? $gv : null, $note !== '' ? $note : null, $id]);
        $_SESSION['flash'] = ['type'=>'success','message'=>$status === 'Da duyet' ? 'Đã phê duyệt đơn đăng ký.' : 'Đã từ chối đơn đăng ký.'];
    } elseif ($action === 'save_review') {
        $gv = trim($_POST['ma_gv'] ?? '');
        $note = trim($_POST['ghi_chu'] ?? '');
        $stmt = $pdo->prepare('UPDATE dang_ky_thuc_tap SET MA_GV_DUYET=?, GHI_CHU=? WHERE MA_DANG_KY=?');
        $stmt->execute([$gv !== '' ? $gv : null, $note !== '' ? $note : null, $id]);
        $_SESSION['flash'] = ['type'=>'success','message'=>'Đã lưu phân công và ghi chú xử lý.'];
    }
    $query = $_SERVER['QUERY_STRING'] ? '?' . $_SERVER['QUERY_STRING'] : '';
    redirect(BASE_URL . '/admin/dang_ky_thuc_tap.php' . $query . '&selected=' . urlencode($id));
}

$q = trim($_GET['q'] ?? '');
$dot = trim($_GET['dot'] ?? '');
$nganh = trim($_GET['nganh'] ?? '');
$status = trim($_GET['status'] ?? '');
$gvFilter = trim($_GET['gv'] ?? '');
$selected = trim($_GET['selected'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = (int)($_GET['limit'] ?? 10);
if (!in_array($perPage, [5,10,20,50], true)) $perPage = 10;

$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(dk.MA_DANG_KY LIKE ? OR sv.MA_SV LIKE ? OR sv.HO_TEN LIKE ? OR dn.TEN_DN LIKE ? OR tt.TIEU_DE LIKE ?)';
    $like = "%$q%"; array_push($params, $like, $like, $like, $like, $like);
}
if ($dot !== '') { $where[] = 'dk.MA_DOT = ?'; $params[] = $dot; }
if ($nganh !== '') { $where[] = 'sv.MA_NGANH = ?'; $params[] = $nganh; }
if ($status !== '') { $where[] = 'dk.TRANG_THAI = ?'; $params[] = $status; }
if ($gvFilter === 'none') { $where[] = 'dk.MA_GV_DUYET IS NULL'; }
elseif ($gvFilter !== '') { $where[] = 'dk.MA_GV_DUYET = ?'; $params[] = $gvFilter; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$from = " FROM dang_ky_thuc_tap dk
    JOIN sinh_vien sv ON sv.MA_SV=dk.MA_SV
    JOIN tin_tuyen_dung tt ON tt.MA_TIN=dk.MA_TIN
    JOIN doanh_nghiep dn ON dn.MA_DN=tt.MA_DN
    JOIN dot_thuc_tap dot ON dot.MA_DOT=dk.MA_DOT
    LEFT JOIN nganh n ON n.MA_NGANH=sv.MA_NGANH
    LEFT JOIN giang_vien gv ON gv.MA_GV=dk.MA_GV_DUYET";
$countStmt = $pdo->prepare('SELECT COUNT(*)' . $from . $whereSql);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;
$sql = 'SELECT dk.*, sv.HO_TEN AS TEN_SV, sv.MA_SV, sv.LOP, sv.KHOA_HOC, sv.EMAIL AS EMAIL_SV,
        n.TEN_NGANH, tt.TIEU_DE, dn.TEN_DN, dot.TEN_DOT, dot.HOC_KY, dot.MA_NAM_HOC,
        gv.HO_TEN AS TEN_GV,
        (SELECT GROUP_CONCAT(vt.TEN_VI_TRI SEPARATOR ", ") FROM vi_tri_thuc_tap vt WHERE vt.MA_TIN=tt.MA_TIN) AS VI_TRI'
        . $from . $whereSql . ' ORDER BY FIELD(dk.TRANG_THAI,"Cho duyet","Da duyet","Tu choi"), dk.NGAY_DANG_KY DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$offset;
$stmt = $pdo->prepare($sql); $stmt->execute($params); $rows = $stmt->fetchAll();

$stats = $pdo->query("SELECT COUNT(*) tong,
    SUM(TRANG_THAI='Cho duyet') cho_duyet,
    SUM(TRANG_THAI='Da duyet') da_duyet,
    SUM(TRANG_THAI='Tu choi') tu_choi FROM dang_ky_thuc_tap")->fetch();
$round = fn($n) => $stats['tong'] ? round(($n / $stats['tong']) * 100, 1) : 0;
$dots = $pdo->query('SELECT MA_DOT,TEN_DOT,HOC_KY FROM dot_thuc_tap ORDER BY NGAY_BAT_DAU DESC')->fetchAll();
$majors = $pdo->query('SELECT MA_NGANH,TEN_NGANH FROM nganh ORDER BY TEN_NGANH')->fetchAll();
$lecturers = $pdo->query('SELECT MA_GV,HO_TEN,HOC_VI FROM giang_vien ORDER BY HO_TEN')->fetchAll();

if ($selected === '' && $rows) $selected = $rows[0]['MA_DANG_KY'];
$detailStmt = $pdo->prepare('SELECT dk.*, sv.HO_TEN TEN_SV,sv.MA_SV,sv.LOP,sv.KHOA_HOC,sv.EMAIL EMAIL_SV,sv.SDT,
    n.TEN_NGANH,tt.TIEU_DE,dn.TEN_DN,dn.DIA_CHI,dot.TEN_DOT,gv.HO_TEN TEN_GV,
    (SELECT GROUP_CONCAT(vt.TEN_VI_TRI SEPARATOR ", ") FROM vi_tri_thuc_tap vt WHERE vt.MA_TIN=tt.MA_TIN) VI_TRI,
    sy.FILE_CV,sy.KY_NANG,kh.DIEM_TONG_KET,kh.TIN_CHI
    FROM dang_ky_thuc_tap dk JOIN sinh_vien sv ON sv.MA_SV=dk.MA_SV
    JOIN tin_tuyen_dung tt ON tt.MA_TIN=dk.MA_TIN JOIN doanh_nghiep dn ON dn.MA_DN=tt.MA_DN
    JOIN dot_thuc_tap dot ON dot.MA_DOT=dk.MA_DOT LEFT JOIN nganh n ON n.MA_NGANH=sv.MA_NGANH
    LEFT JOIN giang_vien gv ON gv.MA_GV=dk.MA_GV_DUYET
    LEFT JOIN so_yeu_ly_lich sy ON sy.MA_SV=sv.MA_SV
    LEFT JOIN ket_qua_hoc_tap kh ON kh.MA_SYLL=sy.MA_SYLL WHERE dk.MA_DANG_KY=?');
$detailStmt->execute([$selected]); $detail = $detailStmt->fetch();
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);

// Xuất danh sách theo bộ lọc hiện tại dạng CSV UTF-8 BOM, mở được bằng Excel.
if (isset($_GET['export'])) {
    $exportSql = 'SELECT dk.MA_DANG_KY,sv.MA_SV,sv.HO_TEN,sv.LOP,n.TEN_NGANH,tt.TIEU_DE,dn.TEN_DN,gv.HO_TEN TEN_GV,dk.NGAY_DANG_KY,dk.TRANG_THAI,dk.GHI_CHU' . $from . $whereSql . ' ORDER BY dk.NGAY_DANG_KY DESC';
    $ex = $pdo->prepare($exportSql); $ex->execute($params);
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="danh-sach-dang-ky-thuc-tap.csv"');
    echo "\xEF\xBB\xBF"; $out = fopen('php://output','w');
    fputcsv($out, ['Mã đăng ký','MSSV','Họ tên','Lớp','Ngành','Vị trí/Tin tuyển dụng','Doanh nghiệp','Giảng viên','Ngày đăng ký','Trạng thái','Ghi chú']);
    while ($r=$ex->fetch()) { $r['TRANG_THAI']=status_label($r['TRANG_THAI']); fputcsv($out,$r); }
    fclose($out); exit;
}
function query_url(array $replace=[]): string {
    $data = $_GET; unset($data['export']); foreach ($replace as $k=>$v) { if ($v===null || $v==='') unset($data[$k]); else $data[$k]=$v; }
    return '?' . http_build_query($data);
}
?>
<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Quản lý đăng ký thực tập • S-Intern CTU</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
<link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/admin.css"></head>
<body>
<aside class="sidebar"><div class="brand"><div class="brand-mark">CTU</div><div><b>CNTT&TT • CTU</b><small>Thực tập tốt nghiệp</small></div><span class="collapse">«</span></div>
<div class="role"><span>♢</span><div><small>CHẾ ĐỘ PHÂN QUYỀN</small><b>Quản trị viên Khoa</b></div></div>
<nav class="side-nav">
<div class="nav-label">Tổng thể</div><a href="#"><span>▦</span>Tổng quan</a>
<div class="nav-label">Quản lý thực thể</div><a href="#"><span>♙</span>Quản lý tài khoản</a><a href="#"><span>♧</span>Quản lý sinh viên</a><a href="#"><span>♟</span>Quản lý giảng viên</a><a href="#"><span>▤</span>Quản lý doanh nghiệp</a>
<div class="nav-label">Chương trình & khóa</div><a href="#"><span>◇</span>Quản lý ngành học</a><a href="#"><span>▦</span>Quản lý năm học</a><a href="#"><span>◈</span>Quản lý đợt thực tập</a>
<div class="nav-label">Nghiệp vụ thực tập</div><a href="#"><span>▣</span>Quản lý tin tuyển dụng</a><a class="active" href="<?= e(BASE_URL) ?>/admin/dang_ky_thuc_tap.php"><span>☑</span>Quản lý đăng ký thực tập</a><a href="#"><span>♧</span>Quản lý thông báo</a>
<div class="nav-label">Hệ thống</div><a href="#"><span>⌁</span>Thống kê & báo cáo</a><a href="#"><span>⚙</span>Cài đặt hệ thống</a></nav>
<div class="side-bottom"><span class="online-dot"></span> Hệ thống S-Intern v3.2 <a href="<?= e(BASE_URL) ?>/logout.php">Đăng xuất ↗</a></div></aside>
<div class="app"><header class="topbar"><div class="crumb">⌂ <span>Hệ thống</span> / <b>Quản lý thực tập CNTT&TT</b></div><div class="top-actions"><span class="semester">♧ &nbsp; Học kỳ 1 • 2026–2027</span><span class="bell">♧ <i>4</i></span><div class="profile"><div class="avatar admin-avatar"><?= e(mb_strtoupper(mb_substr($admin['ho_ten'] ?? 'AD',0,1))) ?></div><div><b><?= e($admin['ho_ten'] ?? 'Quản trị viên') ?></b><small>Quản trị viên Khoa</small></div><a href="<?= e(BASE_URL) ?>/logout.php">⌄</a></div></div></header>
<main class="main"><div class="page-heading"><div><div class="breadcrumb">Admin&nbsp; / &nbsp;Quản lý&nbsp; / &nbsp;<b>Đăng ký thực tập</b></div><h1>Quản lý Đăng ký Thực tập</h1><p>Xét duyệt hồ sơ điều kiện thực tập, liên kết doanh nghiệp và phân công giảng viên hướng dẫn</p></div><div class="heading-actions"><a class="btn btn-outline" href="<?= e(query_url()) ?>#filters">☷ &nbsp; Bộ lọc nâng cao</a><a class="btn btn-primary" href="<?= e(query_url()) ?>&export=1">⇩ &nbsp; Xuất danh sách (.csv)</a></div></div>
<?php if ($flash): ?><div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<section class="stats"><article class="stat-card"><div><label>TỔNG SỐ HỒ SƠ</label><strong><?= number_format((int)$stats['tong']) ?></strong><small>Toàn bộ đơn đăng ký</small></div><span class="stat-icon">▣</span></article><article class="stat-card"><div><label>CHỜ XÉT DUYỆT</label><strong class="amber"><?= number_format((int)$stats['cho_duyet']) ?></strong><small><?= $round((int)$stats['cho_duyet']) ?>% tổng hồ sơ</small></div><span class="stat-icon amber-bg">⌛</span></article><article class="stat-card"><div><label>ĐÃ PHÊ DUYỆT</label><strong class="green"><?= number_format((int)$stats['da_duyet']) ?></strong><small><?= $round((int)$stats['da_duyet']) ?>% tổng hồ sơ</small></div><span class="stat-icon green-bg">✧</span></article><article class="stat-card"><div><label>BỊ TỪ CHỐI</label><strong class="red"><?= number_format((int)$stats['tu_choi']) ?></strong><small><?= $round((int)$stats['tu_choi']) ?>% tổng hồ sơ</small></div><span class="stat-icon red-bg">⊠</span></article></section>
<section class="filter-card" id="filters"><form method="get" class="filters"><div class="search-wrap"><span>⌕</span><input name="q" value="<?= e($q) ?>" placeholder="Tìm theo MSSV, họ tên, mã đơn, doanh nghiệp..."></div><select name="dot"><option value="">Tất cả đợt thực tập</option><?php foreach($dots as $d): ?><option value="<?= e($d['MA_DOT']) ?>" <?= $dot===$d['MA_DOT']?'selected':'' ?>><?= e($d['TEN_DOT']) ?></option><?php endforeach; ?></select><select name="nganh"><option value="">Tất cả ngành học</option><?php foreach($majors as $m): ?><option value="<?= e($m['MA_NGANH']) ?>" <?= $nganh===$m['MA_NGANH']?'selected':'' ?>><?= e($m['TEN_NGANH']) ?></option><?php endforeach; ?></select><select name="status"><option value="">Tất cả trạng thái</option><option value="Cho duyet" <?= $status==='Cho duyet'?'selected':'' ?>>Chờ duyệt</option><option value="Da duyet" <?= $status==='Da duyet'?'selected':'' ?>>Đã duyệt</option><option value="Tu choi" <?= $status==='Tu choi'?'selected':'' ?>>Từ chối</option></select><select name="gv"><option value="">GV phụ trách: Tất cả</option><option value="none" <?= $gvFilter==='none'?'selected':'' ?>>Chưa phân công</option><?php foreach($lecturers as $l): ?><option value="<?= e($l['MA_GV']) ?>" <?= $gvFilter===$l['MA_GV']?'selected':'' ?>><?= e($l['HO_TEN']) ?></option><?php endforeach; ?></select><input type="hidden" name="limit" value="<?= $perPage ?>"><button class="btn btn-primary" type="submit">Lọc dữ liệu</button><a class="reset" href="<?= e(BASE_URL) ?>/admin/dang_ky_thuc_tap.php">Đặt lại</a></form><div class="filter-foot"><span>Bộ lọc đang áp dụng: <b><?= $q!==''?'Từ khóa: '.e($q).' · ':'' ?><?= $status!==''?e(status_label($status)).' · ':'' ?><?= $dot!==''?'Đợt đã chọn · ':'' ?></b></span><span>Tìm thấy <b><?= number_format($total) ?></b> kết quả phù hợp</span></div></section>
<div class="content-grid"><section class="table-card"><div class="table-title"><div><span class="table-symbol">▤</span><b>Danh sách đơn đăng ký thực tập</b><span class="count-pill"><?= number_format((int)$stats['cho_duyet']) ?> đang chờ</span></div><a title="Làm mới" href="<?= e(query_url()) ?>">⟳</a></div><div class="table-scroll"><table><thead><tr><th>Mã ĐK</th><th>Sinh viên</th><th>Vị trí & doanh nghiệp</th><th>Giảng viên</th><th>Ngày nộp</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
<?php if (!$rows): ?><tr><td colspan="7" class="empty">Không tìm thấy đơn đăng ký phù hợp.</td></tr><?php endif; ?>
<?php foreach($rows as $r): $isSelected=$r['MA_DANG_KY']===$selected; $initials=mb_strtoupper(mb_substr($r['TEN_SV'],0,1).(mb_strpos($r['TEN_SV'],' ')!==false?mb_substr($r['TEN_SV'],mb_strrpos($r['TEN_SV'],' ')+1,1):'')); ?>
<tr class="<?= $isSelected?'selected-row':'' ?>"><td><a class="code" href="<?= e(query_url(['selected'=>$r['MA_DANG_KY']])) ?>"><?= e($r['MA_DANG_KY']) ?></a><small><?= e($r['HOC_KY'].' '.$r['MA_NAM_HOC']) ?></small></td><td><div class="student"><span class="avatar"><?= e($initials) ?></span><div><b><?= e($r['TEN_SV']) ?></b><small><?= e($r['MA_SV'].' • '.$r['LOP']) ?></small></div></div></td><td><b><?= e($r['VI_TRI'] ?: $r['TIEU_DE']) ?></b><small>▦ <?= e($r['TEN_DN']) ?></small></td><td><?= e($r['TEN_GV'] ?: 'Chưa phân công') ?></td><td><?= date('d/m/Y',strtotime($r['NGAY_DANG_KY'])) ?></td><td><span class="badge <?= status_class($r['TRANG_THAI']) ?>"><?= e(status_label($r['TRANG_THAI'])) ?></span></td><td><a class="view-link" href="<?= e(query_url(['selected'=>$r['MA_DANG_KY']])) ?>" title="Xem chi tiết">◉</a></td></tr>
<?php endforeach; ?></tbody></table></div><div class="pagination"><div>Hiển thị <form method="get" class="inline-form"><?php foreach($_GET as $k=>$v) if(!in_array($k,['limit','page','export'])): ?><input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>"><?php endif; ?><select name="limit" onchange="this.form.submit()"><?php foreach([5,10,20,50] as $n): ?><option <?= $perPage===$n?'selected':'' ?>><?= $n ?></option><?php endforeach; ?></select></form> trên tổng số <b><?= number_format($total) ?></b> đơn đăng ký</div><div class="pages"><?php if($page>1): ?><a href="<?= e(query_url(['page'=>$page-1])) ?>">‹</a><?php endif; ?><span><?= $page ?> / <?= $pages ?></span><?php if($page<$pages): ?><a href="<?= e(query_url(['page'=>$page+1])) ?>">›</a><?php endif; ?></div></div></section>
<aside class="review-card"><?php if($detail): ?><div class="review-head"><span class="live-dot"></span><small>CỬA SỔ PHÊ DUYỆT</small><a href="<?= e(query_url(['selected'=>null])) ?>">×</a><h3><?= e($detail['MA_DANG_KY']) ?></h3><span><?= e(status_label($detail['TRANG_THAI'])) ?></span></div><div class="review-student"><span class="avatar big-avatar"><?= e(mb_strtoupper(mb_substr($detail['TEN_SV'],0,1))) ?></span><div><b><?= e($detail['TEN_SV']) ?></b><small>MSSV: <?= e($detail['MA_SV']) ?></small><small><?= e($detail['TEN_NGANH'] ?: $detail['LOP']) ?> • <?= e($detail['KHOA_HOC']) ?></small><small>Điểm tích lũy: <?= $detail['DIEM_TONG_KET']!==null?e($detail['DIEM_TONG_KET']):'Chưa cập nhật' ?> &nbsp; • &nbsp; Tín chỉ: <?= $detail['TIN_CHI']!==null?e($detail['TIN_CHI']):'—' ?></small></div></div><div class="review-body"><div class="job-box"><b>♧ &nbsp; VỊ TRÍ ỨNG TUYỂN & ĐƠN VỊ THỰC TẬP</b><strong><?= e($detail['VI_TRI'] ?: $detail['TIEU_DE']) ?></strong><p><?= e($detail['TEN_DN']) ?></p><small><?= e($detail['DIA_CHI']) ?></small><?php if($detail['FILE_CV']): ?><a href="<?= e($detail['FILE_CV']) ?>" target="_blank">↗ Xem hồ sơ đính kèm</a><?php endif; ?></div>
<form method="post" class="review-form"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="ma_dang_ky" value="<?= e($detail['MA_DANG_KY']) ?>"><label>Phân công Giảng viên duyệt & Hướng dẫn</label><select name="ma_gv"><option value="">-- Chưa phân công --</option><?php foreach($lecturers as $l): ?><option value="<?= e($l['MA_GV']) ?>" <?= $detail['MA_GV_DUYET']===$l['MA_GV']?'selected':'' ?>><?= e(trim(($l['HOC_VI']??'').' '.$l['HO_TEN'])) ?></option><?php endforeach; ?></select><label>Ghi chú xử lý / Phản hồi</label><textarea name="ghi_chu" rows="4" placeholder="Nhập nội dung phản hồi cho sinh viên..."><?= e($detail['GHI_CHU']) ?></textarea><button class="btn btn-outline save-btn" name="action" value="save_review">Lưu phân công & ghi chú</button><div class="review-actions"><button class="btn btn-cancel" type="button" onclick="history.back()">Quay lại</button><?php if($detail['TRANG_THAI']!=='Da duyet'): ?><button class="btn btn-primary" name="action" value="approve" onclick="return confirm('Bạn chắc chắn muốn phê duyệt đơn này?')">✓ Phê duyệt</button><?php endif; ?><?php if($detail['TRANG_THAI']!=='Tu choi'): ?><button class="btn btn-danger" name="action" value="reject" onclick="return confirm('Bạn chắc chắn muốn từ chối đơn này?')">Từ chối</button><?php endif; ?></div></form></div><?php else: ?><div class="empty-review">Chọn một đơn đăng ký để xem thông tin và xét duyệt.</div><?php endif; ?></aside></div>
<section class="notice"><span class="notice-icon">◎</span><div><b>Quy trình xét duyệt thực tập</b><p>Kiểm tra điều kiện học tập, hồ sơ sinh viên và thông tin doanh nghiệp trước khi phê duyệt.</p></div><a href="#filters">Xem danh sách xét duyệt ↑</a></section>
</main></div></body></html>
