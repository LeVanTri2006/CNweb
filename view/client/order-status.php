<?php
if (!isset($id_booking)) {
    $id_booking = 0;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiểm tra thanh toán</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-xl shadow-md text-center max-w-md w-full">
        <div id="loading-icon" class="mb-4">
            <svg class="animate-spin h-12 w-12 text-blue-500 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
        </div>
        <h2 class="text-2xl font-bold mb-2">Đang xử lý thanh toán...</h2>
        <p class="text-gray-600 mb-6">Vui lòng đợi trong giây lát, hệ thống đang kiểm tra giao dịch cho đơn hàng
            <b>#<?= $id_booking ?></b>.
        </p>

        <div id="status-message" class="text-sm font-semibold text-blue-600">Đang kết nối...</div>
    </div>

    <script>
    // Lấy ID từ PHP sang JS
    const bookingId = <?= $id_booking ?>;
    const checkInterval = 3000; // Kiểm tra mỗi 3 giây

    function checkPaymentStatus() {
        // Gọi API kiểm tra
        fetch("api/check_payment.php?id=" + bookingId)
            .then(response => response.json())
            .then(data => {
                console.log("Status:", data);

                if (data.status === "success") {
                    // 1. Nếu đã thanh toán: Hiển thị tích xanh
                    document.getElementById("loading-icon").innerHTML =
                        `<svg class="h-16 w-16 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`;
                    document.getElementById("status-message").className = "text-green-600 font-bold";
                    document.getElementById("status-message").innerText =
                        "Thanh toán thành công! Đang chuyển hướng...";

                    // Dừng polling
                    clearInterval(polling);

                    // Chuyển hướng sau 2 giây
                    setTimeout(() => {
                        window.location.href = "index.php?act=my-orders";
                    }, 2000);

                } else if (data.status === "pending") {
                    // 2. Nếu chưa thanh toán: Giữ nguyên
                    document.getElementById("status-message").innerText = "Đang chờ xác nhận từ ngân hàng...";
                }
            })
            .catch(error => {
                console.error("Lỗi:", error);
            });
    }


    checkPaymentStatus();

    const polling = setInterval(checkPaymentStatus, checkInterval);
    </script>
</body>

</html>