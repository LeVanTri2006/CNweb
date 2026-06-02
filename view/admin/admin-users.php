<?php if(!defined('IS_ADMIN_ACCESS')) die('Bạn không có quyền truy cập file này!'); ?>
<main class="p-6">
    <!-- Thông báo kết quả -->
    <?php if(isset($_GET['locked'])): ?>
    <div class="mb-4 p-4 rounded-lg flex items-center gap-2 <?php echo $_GET['locked']=='1' ? 'bg-orange-50 text-orange-700 border border-orange-200' : 'bg-green-50 text-green-700 border border-green-200'; ?>">
        <i data-lucide="<?php echo $_GET['locked']=='1' ? 'lock' : 'unlock'; ?>" class="w-4 h-4"></i>
        <?php echo $_GET['locked']=='1' ? 'Đã khoá tài khoản thành công!' : 'Đã mở khoá tài khoản thành công!'; ?>
    </div>
    <?php endif; ?>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Quản lý người dùng</h2>
            <span class="text-sm text-gray-500"><?php echo isset($getUser) ? count($getUser) : 0; ?> tài khoản</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-3 w-4 h-4 text-gray-400"></i>
                <input type="text" id="searchInput" placeholder="Tìm người dùng..." class="w-full pl-10 p-2 border rounded-lg" oninput="filterTable()" />
            </div>
            <select id="roleFilter" class="p-2 border rounded-lg" onchange="filterTable()">
                <option value="">Tất cả vai trò</option>
                <option value="admin">Admin</option>
                <option value="user">User</option>
            </select>
            <select id="statusFilter" class="p-2 border rounded-lg" onchange="filterTable()">
                <option value="">Tất cả trạng thái</option>
                <option value="active">Hoạt động</option>
                <option value="locked">Đã khoá</option>
            </select>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left" id="usersTable">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-4 font-medium text-gray-500">Người dùng</th>
                    <th class="p-4 font-medium text-gray-500">Email</th>
                    <th class="p-4 font-medium text-gray-500">SĐT</th>
                    <th class="p-4 font-medium text-gray-500">Vai trò</th>
                    <th class="p-4 font-medium text-gray-500">Trạng thái</th>
                    <th class="p-4 text-right font-medium text-gray-500">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y" id="usersTableBody">
            <?php
            if(isset($getUser) && count($getUser) > 0):
                foreach ($getUser as $u):
                    $isLocked   = isset($u['is_locked']) && $u['is_locked'] == 1;
                    $isAdmin    = isset($u['role']) && $u['role'] == 1;
                    $statusClass = $isLocked ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700';
                    $statusText  = $isLocked ? 'Đã khoá' : 'Hoạt động';
                    $statusIcon  = $isLocked ? 'lock' : 'shield-check';
                    $lockAction  = $isLocked ? 'unlock' : 'lock';
                    $lockLabel   = $isLocked ? 'Mở khoá' : 'Khoá TK';
                    $lockBtnClass= $isLocked ? 'p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors' : 'p-2 text-orange-500 hover:bg-orange-50 rounded-lg transition-colors';
                    $lockIcon    = $isLocked ? 'unlock' : 'lock';
                    $lockUrl     = "index.php?act=admin-lock-user&id={$u['id']}&action={$lockAction}";
                    $initials    = mb_strtoupper(mb_substr($u['name'], 0, 1, 'UTF-8'), 'UTF-8');

                    // Tạo màu avatar ngẫu nhiên cố định theo tên
                    $avatarColors = [
                        ['bg' => '#0d9488', 'text' => '#ffffff'], // teal
                        ['bg' => '#f97316', 'text' => '#ffffff'], // orange
                        ['bg' => '#8b5cf6', 'text' => '#ffffff'], // violet
                        ['bg' => '#ec4899', 'text' => '#ffffff'], // pink
                        ['bg' => '#3b82f6', 'text' => '#ffffff'], // blue
                        ['bg' => '#10b981', 'text' => '#ffffff'], // emerald
                        ['bg' => '#f59e0b', 'text' => '#ffffff'], // amber
                        ['bg' => '#ef4444', 'text' => '#ffffff'], // red
                    ];
                    $colorIdx = crc32($u['name']) % count($avatarColors);
                    if($colorIdx < 0) $colorIdx += count($avatarColors);
                    $avatarBg   = $isLocked ? '#9ca3af' : $avatarColors[$colorIdx]['bg'];
                    $avatarText = $avatarColors[$colorIdx]['text'];
            ?>
                <tr class="hover:bg-gray-50 user-row"
                    data-name="<?php echo strtolower(htmlspecialchars($u['name'])); ?>"
                    data-email="<?php echo strtolower(htmlspecialchars($u['email'])); ?>"
                    data-role="<?php echo $isAdmin ? 'admin' : 'user'; ?>"
                    data-status="<?php echo $isLocked ? 'locked' : 'active'; ?>">

                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div style="background:<?php echo $avatarBg; ?>; color:<?php echo $avatarText; ?>; width:40px; height:40px; min-width:40px;" 
                                 class="rounded-full flex items-center justify-center font-bold text-base select-none">
                                <?php echo htmlspecialchars($initials); ?>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800"><?php echo htmlspecialchars($u['name']); ?></p>
                                <?php if($isLocked): ?>
                                <p class="text-xs text-red-500 flex items-center gap-1"><i data-lucide="lock" class="w-3 h-3"></i> Tài khoản bị khoá</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td class="p-4 text-gray-600"><?php echo htmlspecialchars($u['email']); ?></td>
                    <td class="p-4 text-gray-600"><?php echo htmlspecialchars($u['sdt']); ?></td>
                    <td class="p-4">
                        <?php if($isAdmin): ?>
                        <span style="background:#1e3a8a; color:#ffffff;" class="px-2 py-1 rounded text-xs font-semibold">Admin</span>
                        <?php else: ?>
                        <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs font-medium">User</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4">
                        <span class="px-2 py-1 <?php echo $statusClass; ?> rounded-full text-xs font-medium flex items-center gap-1 w-fit">
                            <i data-lucide="<?php echo $statusIcon; ?>" class="w-3 h-3"></i>
                            <?php echo $statusText; ?>
                        </span>
                    </td>
                    <td class="p-4 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <?php if(!$isAdmin): // Không cho khoá Admin ?>
                            <a href="<?php echo $lockUrl; ?>"
                               onclick="return confirmLock(this, '<?php echo htmlspecialchars($u['name']); ?>', <?php echo $isLocked ? 'true' : 'false'; ?>)"
                               class="<?php echo $lockBtnClass; ?>"
                               title="<?php echo $lockLabel; ?>">
                                <i data-lucide="<?php echo $lockIcon; ?>" class="w-4 h-4"></i>
                            </a>
                            <?php else: ?>
                            <span class="p-2 text-gray-300 cursor-not-allowed" title="Không thể khoá Admin">
                                <i data-lucide="shield" class="w-4 h-4"></i>
                            </span>
                            <?php endif; ?>
                            <button onclick="confirmDelete(<?php echo $u['id']; ?>, '<?php echo htmlspecialchars($u['name']); ?>')"
                                    class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                    title="Xoá tài khoản">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            <?php
                endforeach;
            else:
            ?>
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-400">
                        <i data-lucide="users" class="w-12 h-12 mx-auto mb-2 opacity-30"></i>
                        <p>Chưa có người dùng nào</p>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<!-- Modal xác nhận khoá/mở khoá -->
<div id="lockModal" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center">
    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/40" onclick="closeLockModal()"></div>
    <!-- Card -->
    <div class="relative bg-white rounded-2xl shadow-2xl p-6 w-80 mx-4">
        <div class="text-center mb-5">
            <div id="lockModalIcon" class="w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3"></div>
            <h3 id="lockModalTitle" class="text-base font-bold text-gray-800"></h3>
            <p id="lockModalDesc" class="text-xs text-gray-500 mt-1 leading-relaxed"></p>
        </div>
        <div class="flex gap-2">
            <button onclick="closeLockModal()"
                class="flex-1 px-3 py-2 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition-colors font-medium">
                Huỷ
            </button>
            <a id="lockModalBtn" href="#"
                class="flex-1 px-3 py-2 rounded-xl text-white text-center text-sm font-semibold transition-opacity hover:opacity-90">
                Xác nhận
            </a>
        </div>
    </div>
</div>

</div>
<script>
lucide.createIcons();

// ===== Lọc bảng =====
function filterTable(){
    const search = document.getElementById('searchInput').value.toLowerCase();
    const role   = document.getElementById('roleFilter').value;
    const status = document.getElementById('statusFilter').value;
    document.querySelectorAll('.user-row').forEach(row => {
        const name   = row.dataset.name || '';
        const email  = row.dataset.email || '';
        const rowRole   = row.dataset.role || '';
        const rowStatus = row.dataset.status || '';

        const matchSearch = name.includes(search) || email.includes(search);
        const matchRole   = !role   || rowRole   === role;
        const matchStatus = !status || rowStatus === status;

        row.style.display = (matchSearch && matchRole && matchStatus) ? '' : 'none';
    });
}

// ===== Modal khoá/mở khoá =====
let _lockHref = '';
function confirmLock(el, name, isLocked){
    _lockHref = el.href;
    const modal = document.getElementById('lockModal');
    const icon  = document.getElementById('lockModalIcon');
    const title = document.getElementById('lockModalTitle');
    const desc  = document.getElementById('lockModalDesc');
    const btn   = document.getElementById('lockModalBtn');

    if(isLocked){
        // Mở khoá → màu xanh lá
        icon.style.background = '#dcfce7';
        icon.className = 'w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3';
        icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 9.9-1"></path></svg>';
        title.textContent = 'Mở khoá tài khoản?';
        desc.textContent  = `Tài khoản "${name}" sẽ có thể đăng nhập trở lại sau khi mở khoá.`;
        btn.style.background = '#16a34a';
        btn.textContent = 'Mở khoá';
    } else {
        // Khoá → màu cam
        icon.style.background = '#ffedd5';
        icon.className = 'w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3';
        icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>';
        title.textContent = 'Khoá tài khoản?';
        desc.textContent  = `Người dùng "${name}" sẽ không thể đăng nhập sau khi bị khoá.`;
        btn.style.background = '#ea580c';
        btn.textContent = 'Khoá tài khoản';
    }
    btn.href = _lockHref;
    modal.style.display = 'flex';
    return false;
}

function closeLockModal(){
    document.getElementById('lockModal').style.display = 'none';
}

// ===== Xoá tài khoản =====
function confirmDelete(id, name){
    if(confirm(`Bạn có chắc muốn XOÁ tài khoản "${name}"?\nHành động này không thể hoàn tác!`)){
        window.location.href = 'index.php?act=admin-del-user&id=' + id;
    }
}
</script>
</body>
</html>