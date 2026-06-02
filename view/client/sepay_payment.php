<?php
if (!isset($booking)) {
    $booking = ['id' => 0, 'tong_tien' => 0];
}
if (!isset($qr_url)) {
    $qr_url = '';
}
if (!isset($ngan_hang)) {
    $ngan_hang = '';
}
if (!isset($so_tai_khoan)) {
    $so_tai_khoan = '';
}
if (!isset($noi_dung_ck)) {
    $noi_dung_ck = '';
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán đơn hàng #<?= $booking['id'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center py-10">
    <div class="bg-white p-6 md:p-8 rounded-xl shadow-lg text-center max-w-lg w-full">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Thanh toán đơn hàng</h2>
        <p class="text-gray-500 mb-6">Mã đơn: <span class="font-bold text-blue-600">#DH<?= $booking['id'] ?></span></p>

        <div class="border-2 border-blue-500 rounded-lg p-2 mb-6 inline-block">
            <img src="<?= $qr_url ?>" alt="Mã QR Thanh toán" class="w-full max-w-xs mx-auto">
        </div>

        <div class="bg-blue-50 p-4 rounded-lg mb-6 text-left text-sm text-gray-700 space-y-2">
            <p><strong>Ngân hàng:</strong> <?= $ngan_hang ?></p>
            <p><strong>Số tài khoản:</strong> <?= $so_tai_khoan ?></p>
            <p><strong>Số tiền:</strong> <span
                    class="text-red-600 font-bold text-lg"><?= number_format($booking['tong_tien']) ?> đ</span></p>
            <p><strong>Nội dung:</strong> <span
                    class="font-mono bg-yellow-200 px-2 py-1 rounded font-bold text-black"><?= $noi_dung_ck ?></span>
            </p>
            <p class="text-xs text-gray-500 italic mt-2">(Vui lòng nhập chính xác nội dung nếu chuyển khoản thủ công)
            </p>
        </div>

        <div id="status-area">
            <div class="flex justify-center items-center space-x-2 text-blue-600 font-semibold animate-pulse">
                <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
                <span>Đang chờ thanh toán...</span>
            </div>
            <p class="text-xs text-gray-400 mt-2">Hệ thống sẽ tự động chuyển trang khi nhận được tiền.</p>
        </div>
    </div>

    <script>
    const bookingId = <?= $booking['id'] ?>;
    const checkInterval = 2000; // 2 giây kiểm tra 1 lần

    const intervalId = setInterval(() => {

        fetch('api/check_payment.php?id=' + bookingId)
            .then(res => res.json())
            .then(data => {
                console.log(data);
                if (data.status === 'success') {
                    clearInterval(intervalId);
                    // Đổi giao diện sang thành công
                    document.getElementById('status-area').innerHTML = `
                            <div class="text-green-600 font-bold text-xl mb-2">
                                <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Thanh toán thành công!
                            </div>
                            <p class="text-gray-600">Đang chuyển về trang chủ...</p>
                        `;
                    // Chuyển hướng sau 2 giây
                    setTimeout(() => {
                        window.location.href = 'index.php?act=my-orders';
                    }, 2000);
                }
            })
            .catch(err => console.error("Lỗi:", err));
    }, checkInterval);

    function checkPaymentStatus(orderId) {
        setInterval(() => {
            fetch(`../../api/check_payment.php?order_id=${orderId}`)
                .then(response => response.json())
                .then(data => {
                    // NẾU THANH TOÁN THÀNH CÔNG
                    if (data.status === 'success' || data.status === 'paid') {
                        alert("Thanh toán thành công! Đang chuyển hướng...");


                        window.location.href = 'my-orders.php';

                    }
                })
                .catch(error => console.error('Lỗi:', error));
        }, 2000); // Kiểm tra mỗi 2 giây
    }
    </script>
</body>

</html>