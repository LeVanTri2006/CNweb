 <div class="bg-primary text-white py-12">
     <div class="max-w-7xl mx-auto px-4 text-center">
         <h1 class="text-3xl font-bold mb-4">
             Tìm kiếm chuyến bay hoàn hảo của bạn
         </h1>
         <p class="text-gray-200">Đặt vé máy bay dễ dàng với giá tốt nhất</p>
     </div>
 </div>

 <div class="max-w-5xl mx-auto px-4 py-12">
     <div class="bg-white rounded-xl shadow-xl p-8">
         <div class="flex gap-6 mb-6">
             <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="tripType" id="tripRoundtrip" checked
                     class="accent-primary text-primary focus:ring-primary" />
                 <span class="text-gray-700">Khứ hồi</span></label><label
                 class="flex items-center gap-2 cursor-pointer"><input type="radio" name="tripType" id="tripOneway"
                     class="accent-primary text-primary focus:ring-primary" />
                 <span class="text-gray-700">Một chiều</span></label>
         </div>
         <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
             <div>
                 <label class="block text-sm text-gray-700 mb-2">Điểm đi (From)</label>
                 <div class="relative">
                     <i data-lucide="plane"
                         class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i><input type="text"
                         placeholder="Hà Nội (HAN)"
                         class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0f4c81]" />
                 </div>
             </div>
             <div>
                 <label class="block text-sm text-gray-700 mb-2">Điểm đến (To)</label>
                 <div class="relative">
                     <i data-lucide="plane"
                         class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 rotate-90"></i><input
                         type="text" placeholder="TP. Hồ Chí Minh (SGN)"
                         class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0f4c81]" />
                 </div>
             </div>
         </div>
         <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
             <div id="departureDateWrapper">
                 <label class="block text-sm text-gray-700 mb-2">Ngày đi</label>
                 <div class="relative">
                     <i data-lucide="calendar"
                         class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i><input type="date"
                         class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0f4c81]" />
                 </div>
             </div>
             <div id="returnDateWrapper">
                 <label class="block text-sm text-gray-700 mb-2">Ngày về</label>
                 <div class="relative">
                     <i data-lucide="calendar"
                         class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i><input type="date"
                         class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0f4c81]" />
                 </div>
             </div>
         </div>
         <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
             <div class="relative">
                 <label class="block text-sm text-gray-700 mb-2">Số lượng hành khách</label><button
                     class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0f4c81] text-left flex items-center justify-between">
                     <div class="flex items-center gap-2">
                         <i data-lucide="users" class="w-5 h-5 text-gray-400"></i>
                         <span class="text-gray-700">1 Hành khách</span>
                     </div>
                     <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400"></i>
                 </button>
             </div>
             <div>
                 <label class="block text-sm text-gray-700 mb-2">Hạng vé</label><select
                     class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0f4c81] bg-white">
                     <option value="economy">Phổ thông (Economy)</option>
                     <option value="business">Thương gia (Business)</option>
                     <option value="first">Hạng nhất (First Class)</option>
                 </select>
             </div>
         </div>
         <button
             class="w-full py-4 bg-accent text-white rounded-lg hover:bg-[#e68a2e] transition-colors flex items-center justify-center gap-2 font-bold">
             <i data-lucide="plane" class="w-5 h-5"></i> Tìm kiếm chuyến bay
         </button>
     </div>

     <div class="mt-12">
         <h3 class="text-gray-900 mb-6 font-bold text-xl">Ưu đãi đặc biệt</h3>
         <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
             <div class="relative h-48 rounded-xl overflow-hidden group cursor-pointer">
                 <img src="https://images.unsplash.com/photo-1705803420366-58334fd4df1b?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" />
                 <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-transparent flex items-center">
                     <div class="p-6 text-white">
                         <p class="text-sm mb-2">Vietnam Airlines</p>
                         <h3 class="text-white mb-2 font-bold text-xl">
                             Giảm 30% vé nội địa
                         </h3>
                         <p class="text-sm text-gray-200">Áp dụng đến 31/12/2025</p>
                     </div>
                 </div>
             </div>
             <div class="relative h-48 rounded-xl overflow-hidden group cursor-pointer">
                 <img src="https://images.unsplash.com/photo-1570192076494-f399d7681378?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" />
                 <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-transparent flex items-center">
                     <div class="p-6 text-white">
                         <p class="text-sm mb-2">VietJet Air</p>
                         <h3 class="text-white mb-2 font-bold text-xl">Flash Sale 0đ</h3>
                         <p class="text-sm text-gray-200">Chỉ thanh toán phí và thuế</p>
                     </div>
                 </div>
             </div>
         </div>
     </div>

     <div class="mt-12 bg-blue-50 rounded-xl p-6">
         <h3 class="text-gray-900 mb-4 font-bold text-lg">
             💡 Mẹo đặt vé máy bay
         </h3>
         <ul class="space-y-2 text-gray-700">
             <li class="flex items-start gap-2">
                 <span class="text-[#ff9933] mt-1">•</span><span>Đặt vé sớm từ 3-4 tuần để có giá tốt nhất</span>
             </li>
             <li class="flex items-start gap-2">
                 <span class="text-[#ff9933] mt-1">•</span><span>Bay vào giữa tuần (Thứ 3, Thứ 4) thường rẻ hơn cuối
                     tuần</span>
             </li>
             <li class="flex items-start gap-2">
                 <span class="text-[#ff9933] mt-1">•</span><span>So sánh giá từ nhiều hãng hàng không khác nhau</span>
             </li>
             <li class="flex items-start gap-2">
                 <span class="text-[#ff9933] mt-1">•</span><span>Đăng ký nhận thông báo để không bỏ lỡ các chương trình
                     khuyến
                     mãi</span>
             </li>
         </ul>
     </div>
 </div>

 <script>
    document.addEventListener('DOMContentLoaded', function() {
        const roundtripRadio = document.getElementById('tripRoundtrip');
        const onewayRadio = document.getElementById('tripOneway');
        const returnDateWrapper = document.getElementById('returnDateWrapper');
        const departureDateWrapper = document.getElementById('departureDateWrapper');

        function toggleReturnDate() {
            if (onewayRadio.checked) {
                returnDateWrapper.style.display = 'none';
                if(departureDateWrapper) departureDateWrapper.classList.add('md:col-span-2');
            } else {
                returnDateWrapper.style.display = 'block';
                if(departureDateWrapper) departureDateWrapper.classList.remove('md:col-span-2');
            }
        }

        if (roundtripRadio && onewayRadio && returnDateWrapper) {
            roundtripRadio.addEventListener('change', toggleReturnDate);
            onewayRadio.addEventListener('change', toggleReturnDate);
            // Kích hoạt ngay lần đầu load trang
            toggleReturnDate();
        }
    });
 </script>