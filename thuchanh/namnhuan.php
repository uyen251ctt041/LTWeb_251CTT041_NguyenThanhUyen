<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><title>Năm nhuận</title></head>
<body>
<?php
$nam = 2024;
$thang = 2;
$laNamNhuan = ($nam % 400 == 0) || ($nam % 4 == 0 && $nam % 100 != 0);
?>
<h1>Kiểm tra năm nhuận</h1>
<p>Năm <?= $nam ?> <?= $laNamNhuan ? "là năm nhuận" : "không là năm nhuận" ?>.</p>
<?php
if ($thang < 1 || $thang > 12) {
    echo "<p>Tháng không hợp lệ.</p>";
} else {
    $soNgayTheoThang = [1 => 31, 2 => $laNamNhuan ? 29 : 28, 3 => 31,
        4 => 30, 5 => 31, 6 => 30, 7 => 31, 8 => 31, 9 => 30,
        10 => 31, 11 => 30, 12 => 31];
    echo "<p>Tháng $thang có " . $soNgayTheoThang[$thang] . " ngày.</p>";
}
?>
</body>
</html>