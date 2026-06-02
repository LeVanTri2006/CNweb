<div class="bg-primary text-white py-12">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-3xl font-bold mb-4">Tìm kiếm Tour du lịch cho bạn</h1>
        <p class="text-gray-200">
            <?php
                $so_ket_qua = isset($getall) ? count($getall) : 0;
                if(isset($diem_den) && $diem_den != ""){
                    echo 'Kết quả tìm kiếm cho "<strong>' . htmlspecialchars($diem_den) . '</strong>": ' . $so_ket_qua . ' tour';
                } else {
                    echo 'Khám phá những điểm đến tuyệt vời với các gói tour đa dạng';
                }
            ?>
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-8">
    <form class="grid grid-cols-1 lg:grid-cols-4 gap-8" id="filterForm" method="GET" action="index.php">
        <input type="hidden" name="act" value="tours">
        <input type="hidden" name="diem_den" value="<?php echo isset($diem_den) ? htmlspecialchars($diem_den) : ''; ?>">
        <aside class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                <h3 class="text-gray-900 mb-4 pb-3 border-b border-gray-200 font-bold">
                    Bộ lọc tìm kiếm
                </h3>
                <div class="mb-6">
                    <h4 class="text-gray-900 mb-3 font-medium">Danh mục Tour:</h4>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="danh_muc" value="Khám Phá" <?php echo (isset($danh_muc) && $danh_muc=='Khám Phá') ? 'checked' : ''; ?>
                                class="accent-primary text-primary focus:ring-primary" />
                            <span class="text-sm">Khám Phá</span></label><label
                            class="flex items-center gap-2 cursor-pointer"><input type="radio" name="danh_muc" value="Nghỉ Dưỡng" <?php echo (isset($danh_muc) && $danh_muc=='Nghỉ Dưỡng') ? 'checked' : ''; ?>
                                class="accent-primary text-primary focus:ring-primary" />
                            <span class="text-sm">Nghỉ Dưỡng</span></label><label
                            class="flex items-center gap-2 cursor-pointer"><input type="radio" name="danh_muc" value="Văn Hoá" <?php echo (isset($danh_muc) && $danh_muc=='Văn Hoá') ? 'checked' : ''; ?>
                                class="accent-primary text-primary focus:ring-primary" />
                            <span class="text-sm">Văn Hoá</span></label>
                    </div>
                </div>
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-3">
                        <h4 class="text-gray-900 font-medium">Mức giá</h4>
                        <span class="text-accent font-bold text-sm" id="priceDisplay"><?php echo isset($muc_gia) && $muc_gia > 0 ? number_format($muc_gia,0,',','.').' đ' : '50.000.000 đ'; ?></span>
                    </div>
                    <input type="range" id="priceRange" name="muc_gia" min="0" max="50000000" step="500000" value="<?php echo isset($muc_gia) && $muc_gia > 0 ? $muc_gia : 50000000; ?>" class="w-full accent-primary" />
                    <div class="flex justify-between text-xs text-gray-400 mt-2">
                        <span>0 đ</span><span>50.000.000 đ</span>
                    </div>
                </div>
               
                <button type="submit" class="w-full py-2 bg-accent text-white rounded-lg hover:bg-[#e68a2e] transition-colors">
                    Áp dụng bộ lọc
                </button>
            </div>
        </aside>

        <div class="lg:col-span-3">
            <div class="mb-6 flex items-center justify-between">
                <p class="text-gray-600">Hiển thị <?php echo $so_ket_qua; ?> tour<?php if(isset($diem_den) && $diem_den != "") echo ' cho từ khóa "'.htmlspecialchars($diem_den).'"'; ?></p>
                <select name="sap_xep" onchange="document.getElementById('filterForm').submit();" class="px-4 py-2 border border-gray-300 rounded-lg text-sm outline-none">
                    <option value="">Lắp đặt mặc định</option>
                    <option value="pho_bien" <?php echo (isset($sap_xep) && $sap_xep=='pho_bien') ? 'selected' : ''; ?>>Phổ biến nhất</option>
                    <option value="gia_thap" <?php echo (isset($sap_xep) && $sap_xep=='gia_thap') ? 'selected' : ''; ?>>Giá thấp đến cao</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                <?php
                    if((isset($getall))&&(count($getall)>0)){
                        foreach ($getall as $httour) {
                           echo '
                           <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="relative h-48">
                        <img src="'.$httour['anh_dai_dien'].'"
                            class="w-full h-full object-cover" />
                        <div class="absolute top-3 right-3 bg-accent text-white px-3 py-1 rounded-full text-sm">
                            '.$httour['danh_muc'].'
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-gray-900 mb-2 line-clamp-2 font-bold">
                            '.$httour['ten_tour'].'
                        </h3>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-2">
                            <i data-lucide="map-pin" class="w-4 h-4"></i> '.$httour['dia_diem'].'
                        </div>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-3">
                            <i data-lucide="clock" class="w-4 h-4"></i> '.$httour['thoi_gian'].'
                        </div>
                        <div class="flex items-center gap-1 mb-3">
                            <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400"></i><span
                                class="text-sm">'.$httour['danh_gia'].'  ('.$httour['so_luot_danh_gia'].' đánh giá) </span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t">
                            <div>
                                <p class="text-xs text-gray-500">Từ</p>
                                <p class="text-accent font-bold">'.number_format($httour['gia_nguoi_lon'],0,',','.').'</p>
                            </div>
                            <a href="index.php?act=tours-detail&id='.$httour['id'].'" class="px-4 py-2 bg-primary text-white rounded-lg text-sm hover:bg-[#0d3f6b]">
                                Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>
                           ';
                        }
                    }
                
                ?>

            </div>

            <div class="mt-8 flex items-center justify-center gap-2">
                <button class="p-2 rounded-lg border border-gray-300 hover:bg-gray-100 disabled:opacity-50">
                    <i data-lucide="chevron-left" class="w-5 h-5"></i>
                </button>
                <button class="px-4 py-2 rounded-lg bg-primary text-white">
                    1
                </button>
                <button class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-100">
                    2
                </button>
                <button class="p-2 rounded-lg border border-gray-300 hover:bg-gray-100">
                    <i data-lucide="chevron-right" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const priceRange = document.getElementById('priceRange');
        const priceDisplay = document.getElementById('priceDisplay');
        
        if(priceRange && priceDisplay) {
            priceRange.addEventListener('input', function() {
                let val = parseInt(this.value);
                priceDisplay.textContent = val.toLocaleString('vi-VN') + ' đ';
            });
        }
    });
</script>