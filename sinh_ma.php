<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thẻ Xe Sinh Viên</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        body { font-family: Arial; text-align: center; padding: 20px; }
        #qr-code { margin-top: 20px; display: flex; justify-content: center; }
    </style>
</head>
<body>
    <h2>THẺ XE ĐIỆN TỬ (QR CODE)</h2>
    <input type="text" id="mssv" placeholder="Nhập mã SV (VD: SV001)">
    <button onclick="taoQR()">Tạo Mã Xe</button>
    
    <div id="qr-code"></div>
    <p>Dùng mã này để quét khi Ra/Vào cổng</p>

    <script>
        function taoQR() {
            var mssv = document.getElementById("mssv").value;
            var container = document.getElementById("qr-code");
            container.innerHTML = ""; // Xóa mã cũ
            if(mssv) {
                // Tạo QR chứa nội dung chính là MSSV
                new QRCode(container, {
                    text: mssv,
                    width: 200,
                    height: 200
                });
            }
        }
    </script>
</body>
</html>