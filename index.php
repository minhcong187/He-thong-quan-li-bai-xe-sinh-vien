<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hệ Thống Kiểm Soát Bãi Xe Nhóm 8</title>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        body { display: flex; font-family: Arial, sans-serif; }
        .left-panel { width: 40%; padding: 20px; border-right: 2px solid #ccc; }
        .right-panel { width: 60%; padding: 20px; background: #f9f9f9; }
        #reader { width: 100%; }
        #ketqua { padding: 20px; border: 2px dashed #333; margin-top: 20px; font-size: 18px; }
    </style>
</head>
<body>
    <div class="left-panel">
        <h3>CAMERA QUÉT MÃ (CỔNG BẢO VỆ)</h3>
        <div id="reader"></div>
        <div id="ketqua">Đang chờ quét...</div>
    </div>

    <div class="right-panel">
        <h3>DASHBOARD THỜI GIAN THỰC</h3>
        <iframe src="dashboard.php" width="100%" height="500px" style="border:none;"></iframe>
    </div>

    <script>
        let isProcessing = false; // Chống quét liên tục (debounce)

        function onScanSuccess(decodedText) {
            if (isProcessing) return;
            isProcessing = true;

            document.getElementById('ketqua').innerHTML = "Đang xử lý...";

            // Gọi API xử lý
            fetch('xuly_quet.php?mssv=' + decodedText)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('ketqua').innerHTML = data;
                    // Reset sau 3 giây để quét người tiếp theo
                    setTimeout(() => { isProcessing = false; document.getElementById('ketqua').innerHTML = "Mời xe tiếp theo..."; }, 3000);
                });
        }

        let html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
        html5QrcodeScanner.render(onScanSuccess);
    </script>
</body>
</html>