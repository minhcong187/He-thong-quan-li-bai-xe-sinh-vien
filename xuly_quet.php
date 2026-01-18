<?php
require 'ketnoi.php';

// Lấy mã QR gửi từ client
$mssv = $_GET['mssv'] ?? '';

if (!$mssv) {
    echo "Lỗi: Không đọc được mã!";
    exit;
}

// 1. Kiểm tra mã SV có tồn tại trong hệ thống không? (Source 96: Kiểm tra mã hợp lệ)
$sql_check_sv = "SELECT * FROM sinh_vien WHERE mssv = '$mssv'";
$sv = $conn->query($sql_check_sv)->fetch_assoc();

if (!$sv) {
    echo "<span style='color:red'>CẢNH BÁO: Mã SV không tồn tại hoặc thẻ giả!</span>";
    exit;
}

// 2. Kiểm tra trạng thái xe (Source 97: Phát hiện bất thường/Xe vào chưa ra)
// Tìm xem sinh viên này có xe nào đang gửi (trang_thai = 0) không?
$sql_check_xe = "SELECT * FROM lich_su WHERE mssv = '$mssv' AND trang_thai = 0";
$xe_trong_bai = $conn->query($sql_check_xe);

date_default_timezone_set('Asia/Ho_Chi_Minh');

if ($xe_trong_bai->num_rows > 0) {
    // === XE ĐANG Ở TRONG BÃI -> CHO RA ===
    $conn->query("UPDATE lich_su SET thoi_gian_ra = NOW(), trang_thai = 1 WHERE mssv = '$mssv' AND trang_thai = 0");
    
    echo "<div style='color:blue; font-weight:bold'>";
    echo "TRẠNG THÁI: XE RA HỢP LỆ <br>";
    echo "Sinh viên: " . $sv['ho_ten'] . "<br>";
    echo "Biển số: " . $sv['bien_so'] . "<br>";
    echo "Thời gian: " . date('H:i:s d/m/Y');
    echo "</div>";
} else {
    // === XE KHÔNG Ở TRONG BÃI -> CHO VÀO ===
    $conn->query("INSERT INTO lich_su (mssv, thoi_gian_vao) VALUES ('$mssv', NOW())");
    
    echo "<div style='color:green; font-weight:bold'>";
    echo "TRẠNG THÁI: XE VÀO THÀNH CÔNG <br>";
    echo "Sinh viên: " . $sv['ho_ten'] . "<br>";
    echo "Biển số: " . $sv['bien_so'] . "<br>";
    echo "Thời gian: " . date('H:i:s d/m/Y');
    echo "</div>";
}
?>