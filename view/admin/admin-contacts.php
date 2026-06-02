<?php if(!defined('IS_ADMIN_ACCESS')) die('Bạn không có quyền truy cập file này!'); ?>
<main class="p-6">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-3 w-4 h-4 text-gray-400"></i><input type="text"
                    placeholder="Tìm kiếm tin nhắn..." class="w-full pl-10 p-2 border rounded-lg" />
            </div>
            <select class="p-2 border rounded-lg">
                <option>Tất cả</option>
                <option>Mới</option>
                <option>Đã đọc</option>
            </select>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-4 font-medium text-gray-500">Người gửi</th>
                    <th class="p-4 font-medium text-gray-500">Email</th>
                    <th class="p-4 font-medium text-gray-500">SĐT</th>
                    <th class="p-4 font-medium text-gray-500">Chủ đề</th>
                    <th class="p-4 font-medium text-gray-500">Ngày gửi</th>
                    <th class="p-4 font-medium text-gray-500">Trạng thái</th>
                    <th class="p-4 text-right font-medium text-gray-500">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php
                $map_chu_de = ['tour'=>'Hỗ trợ đặt tour','payment'=>'Thanh toán','booking'=>'Hủy booking','feedback'=>'Góp ý','other'=>'Khác'];

                if(isset($list_contact) && count($list_contact) > 0)
                foreach($list_contact as $c){
                    $chu_de_text = isset($map_chu_de[$c['chu_de']]) ? $map_chu_de[$c['chu_de']] : $c['chu_de'];
                    $ngay_gui    = date('d/m/Y H:i', strtotime($c['ngay_gui']));
                    $noi_dung_js = json_encode($c['noi_dung']);

                    if($c['trang_thai'] == 'chua_xu_ly'){
                        $badge = '<span class="px-3 py-1 bg-accent text-white rounded-full text-xs font-medium">Mới</span>';
                    } else {
                        $badge = '<span class="px-3 py-1 bg-gray-200 text-gray-600 rounded-full text-xs font-medium">Đã đọc</span>';
                    }

                    $noi_dung_js = htmlspecialchars(json_encode($c['noi_dung']), ENT_QUOTES);
                    $ho_ten_js   = htmlspecialchars(json_encode($c['ho_ten']),   ENT_QUOTES);
                    $email_js    = htmlspecialchars(json_encode($c['email']),    ENT_QUOTES);
                    $chu_de_js   = htmlspecialchars(json_encode($chu_de_text),   ENT_QUOTES);

                    echo '
                    <tr class="hover:bg-gray-50">
                        <td class="p-4 font-medium text-gray-800">'.$c['ho_ten'].'</td>
                        <td class="p-4 text-gray-600">'.$c['email'].'</td>
                        <td class="p-4 text-gray-600">'.$c['so_dt'].'</td>
                        <td class="p-4 text-gray-600">'.$chu_de_text.'</td>
                        <td class="p-4 text-gray-600">'.$ngay_gui.'</td>
                        <td class="p-4"><span id="badge-'.$c['id'].'" class="px-3 py-1 rounded-full text-xs font-medium '.($c['trang_thai']=='chua_xu_ly' ? 'bg-accent text-white' : 'bg-gray-200 text-gray-600').'">'.(($c['trang_thai']=='chua_xu_ly') ? 'Mới' : 'Đã đọc').'</span></td>
                        <td class="p-4 text-right flex items-center justify-end gap-1">
                            <button onclick="viewContact('.$c['id'].', '.$noi_dung_js.', '.$ho_ten_js.', '.$email_js.', '.$chu_de_js.')"
                                class="p-2 text-gray-500 hover:text-primary rounded-lg hover:bg-gray-100 transition-colors" title="Xem nội dung">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                            <a href="mailto:'.$c['email'].'?subject=Re: '.$chu_de_text.'&body=Kính gửi '.$c['ho_ten'].'," class="p-2 text-primary hover:bg-blue-50 rounded-lg transition-colors" title="Gửi email phản hồi">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </a>
                        </td>
                    </tr>';

                } else {
                    echo '<tr><td colspan="7" class="p-10 text-center text-gray-400">Chưa có yêu cầu liên hệ nào.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>

<!-- Modal xem nội dung -->
<div id="contactModal" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40" onclick="closeContact()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="mail-open" class="w-5 h-5 text-primary"></i>
                Nội dung tin nhắn
            </h3>
            <button onclick="closeContact()" class="p-1 hover:bg-gray-100 rounded-lg text-gray-400">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <div id="contactDetail" class="space-y-3 text-sm">
            <div class="flex gap-2"><span class="text-gray-400 w-24 shrink-0">Người gửi:</span><span id="modalHoTen" class="text-gray-800 font-medium"></span></div>
            <div class="flex gap-2"><span class="text-gray-400 w-24 shrink-0">Email:</span><span id="modalEmail" class="text-gray-700"></span></div>
            <div class="flex gap-2"><span class="text-gray-400 w-24 shrink-0">Chủ đề:</span><span id="modalChuDe" class="text-gray-700"></span></div>
            <div class="border-t pt-3">
                <p class="text-gray-400 mb-1">Nội dung:</p>
                <p id="contactNoidung" class="text-gray-700 leading-relaxed whitespace-pre-wrap bg-gray-50 rounded-lg p-3"></p>
            </div>
        </div>
    </div>
</div>

<script>
function viewContact(id, noidung, hoTen, email, chuDe){
    document.getElementById('contactNoidung').textContent = noidung;
    document.getElementById('modalHoTen').textContent     = hoTen;
    document.getElementById('modalEmail').textContent     = email;
    document.getElementById('modalChuDe').textContent     = chuDe;
    document.getElementById('contactModal').style.display = 'flex';
    lucide.createIcons();

    // Mark as read nếu đang là Mới
    var badgeEl = document.getElementById('badge-' + id);
    if(badgeEl && badgeEl.textContent.trim() === 'Mới'){
        fetch('index.php?act=admin-contact-read&id=' + id)
            .then(r => r.json())
            .then(data => {
                if(data.ok){
                    badgeEl.textContent = 'Đã đọc';
                    badgeEl.className = 'px-3 py-1 bg-gray-200 text-gray-600 rounded-full text-xs font-medium';
                }
            });
    }
}
function closeContact(){
    document.getElementById('contactModal').style.display = 'none';
}
</script>
</main>
</div>
<script>
lucide.createIcons();
</script>
</body>

</html>