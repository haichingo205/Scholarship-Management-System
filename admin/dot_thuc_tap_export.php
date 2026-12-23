<?php
// Xuất danh sách đợt thực tập ra CSV (mở được bằng Excel, có BOM UTF-8)
require_once __DIR__ . '/../includes/helpers.php';
require_admin();
$where = []; $args = [];
if (($_GET['nam'] ?? '') !== '') { $where[] = 'd.MA_NAM_HOC=?'; $args[] = $_GET['nam']; }
if (isset(TRANG_THAI_DOT[$_GET['tt'] ?? ''])) { $where[] = 'd.TRANG_THAI=?'; $args[] = $_GET['tt']; }
if (trim($_GET['q'] ?? '') !== '') { $where[] = '(d.TEN_DOT LIKE ? OR d.MA_DOT LIKE ?)'; $args[] = '%' . trim($_GET['q']) . '%'; $args[] = '%' . trim($_GET['q']) . '%'; }
$st = db()->prepare('SELECT d.*, n.TEN_NAM_HOC, a.HO_TEN, (SELECT COUNT(DISTINCT MA_SV) FROM dang_ky_thuc_tap k WHERE k.MA_DOT=d.MA_DOT) sv
  FROM dot_thuc_tap d JOIN nam_hoc n USING(MA_NAM_HOC) LEFT JOIN admin a ON a.MA_ADMIN=d.MA_ADMIN ' . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY d.NGAY_BAT_DAU DESC');
$st->execute($args);
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="dot_thuc_tap_' . date('Ymd') . '.csv"');
$o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF");
fputcsv($o, ['Mã đợt', 'Tên đợt', 'Năm học', 'Học kỳ', 'Ngày bắt đầu', 'Ngày kết thúc', 'Phụ trách', 'Số SV', 'Trạng thái']);
foreach ($st as $r) fputcsv($o, [$r['MA_DOT'], $r['TEN_DOT'], $r['TEN_NAM_HOC'], HOC_KY[$r['HOC_KY']] ?? $r['HOC_KY'], dmy($r['NGAY_BAT_DAU']), dmy($r['NGAY_KET_THUC']), $r['HO_TEN'], $r['sv'], TRANG_THAI_DOT[$r['TRANG_THAI']] ?? $r['TRANG_THAI']]);
