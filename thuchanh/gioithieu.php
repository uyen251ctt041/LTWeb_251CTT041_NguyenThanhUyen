<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><title>Giới thiệu bản thân</title></head>
<body>
<?php

$hoTen = "Nguyễn Thanh Uyên";
$maSinhVien = "251CTT041";
$lop = "DHC25CTT01";
$email = "251ctt041_uyen@pyu.edu.vn";
$soThich = "Đọc sách, nghe nhạc";
function hienThi(string $giaTri): string {
    return htmlspecialchars($giaTri, ENT_QUOTES, "UTF-8");
}
?>
<h1>Giới thiệu bản thân</h1>
<p>Họ tên: <?= hienThi($hoTen) ?></p>
<ul>
    <li>MSSV: <?= hienThi($maSinhVien) ?></li>
    <li>Lớp: <?= hienThi($lop) ?></li>
    <li>Email: <?= hienThi($email) ?></li>
    <li>Sở thích: <?= hienThi($soThich) ?></li>
</ul>
</body>
</html>