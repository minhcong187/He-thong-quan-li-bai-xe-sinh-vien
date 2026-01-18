<?php require 'ketnoi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="refresh" content="5"> <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .count { font-size: 20px; color: red; font-weight: bold; margin-bottom: 10px; }
    </style>
</head>
<body>
    <?php
    // Đếm số xe đang gửi
    $count = $conn->query("SELECT COUNT(*) as total FROM lich_su WHERE trang_thai = 0")->fetch_assoc();
    ?>
    
    <div class="count">Tổng xe đang gửi: <?php echo $count['total']; ?> xe</div>

    <table>
        <thead>
            <tr>
                <th>MSSV</th>
                <th>Họ Tên</th>
                <th>Biển Số</th>
                <th>Giờ Vào</th>
                <th>Trạng Thái</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Lấy danh sách xe đang ở trong bãi (trang_thai = 0)
            $sql = "SELECT s.mssv, s.ho_ten, s.bien_so, l.thoi_gian_vao 
                    FROM lich_su l 
                    JOIN sinh_vien s ON l.mssv = s.mssv 
                    WHERE l.trang_thai = 0 
                    ORDER BY l.thoi_gian_vao DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>".$row['mssv']."</td>
                            <td>".$row['ho_ten']."</td>
                            <td>".$row['bien_so']."</td>
                            <td>".$row['thoi_gian_vao']."</td>
                            <td>Đang gửi</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Bãi xe trống</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>