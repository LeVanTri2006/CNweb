<section class="relative min-h-[700px] flex items-center justify-center">
    <div class="absolute inset-0">
        <video autoplay loop muted playsinline class="w-full h-full object-cover">
            <source src="https://res.cloudinary.com/dh569ymfn/video/upload/v1766951922/123_wpodql.mp4"
                type="video/mp4" />
        </video>
        <div class="absolute inset-0 bg-black/5"></div>
    </div>

    <div class="relative z-10 text-center text-white px-4 w-full max-w-6xl mx-auto py-16">
        <h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-2xl tracking-tight">
            Khám phá Việt Nam cùng chúng tôi
        </h1>
        <p class="text-lg md:text-xl mb-12 drop-shadow-lg max-w-2xl mx-auto text-gray-100">
            Trải nghiệm du lịch trọn vẹn với hàng ngàn tour, vé máy bay và điểm
            đến hấp dẫn
        </p>

        <div class="bg-white/10 border-t border-white/20 rounded-3xl p-6 md:p-8 shadow-2xl">
            <div class="flex flex-wrap justify-center gap-3 mb-8">
                <button onclick="switchTab('flights')" id="btn-flights"
                    class="tab-btn flex items-center gap-2 px-6 py-3 rounded-xl font-medium transition-all bg-white text-gray-700 hover:bg-gray-100">
                    <i data-lucide="plane" class="w-5 h-5"></i> Vé máy bay
                </button>

                <button onclick="switchTab('tours')" id="btn-tours"
                    class="tab-btn active flex items-center gap-2 px-6 py-3 rounded-xl font-medium transition-all bg-[#ff9933] text-white shadow-lg">
                    <i data-lucide="palmtree" class="w-5 h-5"></i> Tour du lịch
                </button>

                <button onclick="switchTab('tickets')" id="btn-tickets"
                    class="tab-btn flex items-center gap-2 px-6 py-3 rounded-xl font-medium transition-all bg-white text-gray-700 hover:bg-gray-100">
                    <i data-lucide="ticket" class="w-5 h-5"></i> Vé vui chơi
                </button>
            </div>

            <div class="w-full">
                <div id="form-flights" class="tab-content hidden grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="relative">
                        <i data-lucide="map-pin" class="input-icon"></i>
                        <input type="text" placeholder="Điểm đi" class="search-input" />
                    </div>
                    <div class="relative">
                        <i data-lucide="map-pin" class="input-icon"></i>
                        <input type="text" placeholder="Điểm đến" class="search-input" />
                    </div>
                    <div class="relative">
                        <i data-lucide="calendar" class="input-icon"></i>
                        <input type="text" onfocus="(this.type='date')" placeholder="Ngày đi" class="search-input" />
                    </div>
                    <div class="relative">
                        <i data-lucide="calendar" class="input-icon"></i>
                        <input type="text" onfocus="(this.type='date')" placeholder="Ngày về" class="search-input" />
                    </div>
                </div>

                <div id="form-tours" class="tab-content grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="relative">
                        <i data-lucide="map-pin" class="input-icon"></i>
                        <input type="text" placeholder="Điểm đến" class="search-input" />
                    </div>
                    <div class="relative">
                        <i data-lucide="calendar" class="input-icon"></i>
                        <input type="text" onfocus="(this.type='date')" placeholder="Ngày khởi hành"
                            class="search-input" />
                    </div>
                    <div class="relative">
                        <i data-lucide="users" class="input-icon"></i>
                        <select class="search-input appearance-none cursor-pointer">
                            <option>Số lượng người</option>
                            <option>1 người</option>
                            <option>2 người</option>
                            <option>Nhóm 3-5 người</option>
                        </select>
                    </div>
                </div>

                <div id="form-tickets" class="tab-content hidden grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="relative">
                        <i data-lucide="map-pin" class="input-icon"></i>
                        <input type="text" placeholder="Địa điểm" class="search-input" />
                    </div>
                    <div class="relative">
                        <i data-lucide="calendar" class="input-icon"></i>
                        <input type="text" onfocus="(this.type='date')" placeholder="Ngày sử dụng"
                            class="search-input" />
                    </div>
                    <div class="relative">
                        <i data-lucide="ticket" class="input-icon"></i>
                        <select class="search-input appearance-none cursor-pointer">
                            <option>Loại vé</option>
                            <option>Công viên giải trí</option>
                            <option>Bảo tàng & Di tích</option>
                            <option>Show diễn</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mt-8 w-full">
                <button
                    class="w-full py-4 bg-[#0f4c81] text-white rounded-xl hover:bg-[#0d3f6b] flex items-center justify-center gap-2 font-bold text-lg shadow-lg hover:shadow-xl transition-all">
                    <i data-lucide="search" class="w-6 h-6"></i> Tìm kiếm ngay
                </button>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold text-primary text-center mb-12">
        Tour du lịch hot nhất
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div
            class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all group border border-gray-100">
            <div class="relative h-48 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1720777366540-ca547cbddfa1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
            </div>
            <div class="p-4">
                <h3 class="font-bold mb-2 text-gray-900">Tour Đà Nẵng - Hội An</h3>
                <p class="text-sm text-gray-600 mb-2">
                    <i data-lucide="calendar" class="w-4 h-4 inline"></i> 3N2Đ
                </p>
                <div class="flex justify-between items-center">
                    <span class="text-accent font-bold">4.999.000 VNĐ</span><span
                        class="text-sm flex items-center gap-1"><i data-lucide="star"
                            class="w-3 h-3 fill-yellow-400 text-yellow-400"></i>
                        4.8</span>
                </div>
                <button
                    class="w-full mt-4 px-4 py-2 bg-primary text-white rounded-lg hover:bg-[#0d3f6b] transition-colors">
                    Xem chi tiết
                </button>
            </div>
        </div>
        <div
            class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all group border border-gray-100">
            <div class="relative h-48 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1698809807960-758cf416e96e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
            </div>
            <div class="p-4">
                <h3 class="font-bold mb-2 text-gray-900">
                    Tour Phú Quốc Nghỉ Dưỡng
                </h3>
                <p class="text-sm text-gray-600 mb-2">
                    <i data-lucide="calendar" class="w-4 h-4 inline"></i> 4N3Đ
                </p>
                <div class="flex justify-between items-center">
                    <span class="text-accent font-bold">6.999.000 VNĐ</span><span
                        class="text-sm flex items-center gap-1"><i data-lucide="star"
                            class="w-3 h-3 fill-yellow-400 text-yellow-400"></i>
                        4.9</span>
                </div>
                <button
                    class="w-full mt-4 px-4 py-2 bg-primary text-white rounded-lg hover:bg-[#0d3f6b] transition-colors">
                    Xem chi tiết
                </button>
            </div>
        </div>
        <div
            class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all group border border-gray-100">
            <div class="relative h-48 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1682134900019-73bfd00d8289?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
            </div>
            <div class="p-4">
                <h3 class="font-bold mb-2 text-gray-900">Tour Hà Giang Mùa Hoa</h3>
                <p class="text-sm text-gray-600 mb-2">
                    <i data-lucide="calendar" class="w-4 h-4 inline"></i> 3N2Đ
                </p>
                <div class="flex justify-between items-center">
                    <span class="text-accent font-bold">3.999.000 VNĐ</span><span
                        class="text-sm flex items-center gap-1"><i data-lucide="star"
                            class="w-3 h-3 fill-yellow-400 text-yellow-400"></i>
                        4.7</span>
                </div>
                <button
                    class="w-full mt-4 px-4 py-2 bg-primary text-white rounded-lg hover:bg-[#0d3f6b] transition-colors">
                    Xem chi tiết
                </button>
            </div>
        </div>
        <div
            class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all group border border-gray-100">
            <div class="relative h-48 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1705803420366-58334fd4df1b?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
            </div>
            <div class="p-4">
                <h3 class="font-bold mb-2 text-gray-900">Tour Nhật Bản Mùa Xuân</h3>
                <p class="text-sm text-gray-600 mb-2">
                    <i data-lucide="calendar" class="w-4 h-4 inline"></i> 5N4Đ
                </p>
                <div class="flex justify-between items-center">
                    <span class="text-accent font-bold">25.999.000 VNĐ</span><span
                        class="text-sm flex items-center gap-1"><i data-lucide="star"
                            class="w-3 h-3 fill-yellow-400 text-yellow-400"></i>
                        5.0</span>
                </div>
                <button
                    class="w-full mt-4 px-4 py-2 bg-primary text-white rounded-lg hover:bg-[#0d3f6b] transition-colors">
                    Xem chi tiết
                </button>
            </div>
        </div>
    </div>
</section>

<section class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-primary text-center mb-12">
            Những điểm đến không thể bỏ lỡ
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="md:col-span-2 relative h-80 rounded-xl overflow-hidden group cursor-pointer">
                <img src="https://images.unsplash.com/photo-1720777366540-ca547cbddfa1"
                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                    <div>
                        <h3 class="text-xl font-bold">Đà Nẵng</h3>
                        <p class="text-sm">233 khách sạn</p>
                    </div>
                </div>
            </div>
            <div class="relative h-80 rounded-xl overflow-hidden group cursor-pointer">
                <img src="https://images.unsplash.com/photo-1586595276832-b6840c79bdfc"
                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                    <div>
                        <h3 class="text-xl font-bold">Đà Lạt</h3>
                        <p class="text-sm">156 khách sạn</p>
                    </div>
                </div>
            </div>
            <div class="relative h-80 rounded-xl overflow-hidden group cursor-pointer">
                <img src="https://images.unsplash.com/photo-1670313463553-be7b032fe735"
                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                    <div>
                        <h3 class="text-xl font-bold">Quy Nhơn</h3>
                        <p class="text-sm">89 khách sạn</p>
                    </div>
                </div>
            </div>

            <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                <img src="https://images.unsplash.com/photo-1663159935126-4bb481e70016"
                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                    <div>
                        <h3 class="text-xl font-bold">Vũng Tàu</h3>
                        <p class="text-sm">178 khách sạn</p>
                    </div>
                </div>
            </div>
            <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                <img src="https://images.unsplash.com/photo-1698809807960-758cf416e96e"
                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                    <div>
                        <h3 class="text-xl font-bold">Phú Quốc</h3>
                        <p class="text-sm">245 khách sạn</p>
                    </div>
                </div>
            </div>
            <div class="md:col-span-2 relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                <img src="https://images.unsplash.com/photo-1533002832-1721d16b4bb9"
                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                    <div>
                        <h3 class="text-xl font-bold">Nha Trang</h3>
                        <p class="text-sm">321 khách sạn</p>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2 relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                <img src="https://images.unsplash.com/photo-1702744228739-0123d6e79871"
                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                    <div>
                        <h3 class="text-xl font-bold">Phan Thiết</h3>
                        <p class="text-sm">173 khách sạn</p>
                    </div>
                </div>
            </div>
            <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                <img src="https://images.unsplash.com/photo-1579077926357-365f07b70b01"
                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                    <div>
                        <h3 class="text-xl font-bold">Phú Yên</h3>
                        <p class="text-sm">112 khách sạn</p>
                    </div>
                </div>
            </div>
            <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                <img src="https://images.unsplash.com/photo-1682134900019-73bfd00d8289"
                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                    <div>
                        <h3 class="text-xl font-bold">Hà Giang</h3>
                        <p class="text-sm">67 khách sạn</p>
                    </div>
                </div>
            </div>

            <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                <img src="https://images.unsplash.com/photo-1665905905591-fb66b0496481"
                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                    <div>
                        <h3 class="text-xl font-bold">Sapa</h3>
                        <p class="text-sm">95 khách sạn</p>
                    </div>
                </div>
            </div>
            <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                <img src="https://images.unsplash.com/photo-1664650440553-ab53804814b3"
                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                    <div>
                        <h3 class="text-xl font-bold">Hội An</h3>
                        <p class="text-sm">198 khách sạn</p>
                    </div>
                </div>
            </div>
            <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                <img src="https://images.unsplash.com/photo-1686766219304-5e2fb0df9d2d"
                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                    <div>
                        <h3 class="text-xl font-bold">Ninh Bình</h3>
                        <p class="text-sm">142 khách sạn</p>
                    </div>
                </div>
            </div>
            <div class="relative h-72 rounded-xl overflow-hidden group cursor-pointer">
                <img src="https://images.unsplash.com/photo-1560113781-cb0bddd6772b"
                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110" />
                <div class="absolute inset-0 bg-black/5 flex items-end p-6 text-white">
                    <div>
                        <h3 class="text-xl font-bold">Hạ Long</h3>
                        <p class="text-sm">287 khách sạn</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-primary text-center mb-4">
            Trải nghiệm dịch vụ tốt nhất
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-20">
            <div class="text-center">
                <div class="w-24 h-24 bg-primary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="dollar-sign" class="w-12 h-12 text-white"></i>
                </div>
                <h3 class="font-bold text-xl mb-3 text-gray-900">Giá tốt nhất</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Cam kết giá tốt nhất thị trường với nhiều ưu đãi hấp dẫn
                </p>
            </div>
            <div class="text-center">
                <div class="w-24 h-24 bg-primary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="headphones" class="w-12 h-12 text-white"></i>
                </div>
                <h3 class="font-bold text-xl mb-3 text-gray-900">Hỗ trợ 24/7</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Đội ngũ tư vấn chuyên nghiệp sẵn sàng hỗ trợ mọi lúc mọi nơi
                </p>
            </div>
            <div class="text-center">
                <div class="w-24 h-24 bg-primary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="shield-check" class="w-12 h-12 text-white"></i>
                </div>
                <h3 class="font-bold text-xl mb-3 text-gray-900">Thanh toán an toàn</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Hệ thống thanh toán được mã hóa, bảo mật tuyệt đối
                </p>
            </div>
        </div>
    </div>
</section>

<section class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-primary text-center mb-12">
            Cẩm nang du lịch
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div class="h-48">
                    <img src="https://images.unsplash.com/photo-1579077926357-365f07b70b01?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=800"
                        class="w-full h-full object-cover" />
                </div>
                <div class="p-6">
                    <h3 class="font-bold mb-2 text-gray-900">
                        Top 10 điểm đến hấp dẫn năm 2025
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Khám phá những địa điểm tuyệt vời và trải nghiệm độc đáo trong
                        chuyến đi của bạn...
                    </p>
                    <a href="#" class="text-accent hover:text-[#e68a2e] text-sm font-medium">Đọc thêm →</a>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div class="h-48">
                    <img src="https://images.unsplash.com/photo-1579077926357-365f07b70b01?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=800"
                        class="w-full h-full object-cover" />
                </div>
                <div class="p-6">
                    <h3 class="font-bold mb-2 text-gray-900">
                        Kinh nghiệm du lịch tiết kiệm
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Khám phá những địa điểm tuyệt vời và trải nghiệm độc đáo trong
                        chuyến đi của bạn...
                    </p>
                    <a href="#" class="text-accent hover:text-[#e68a2e] text-sm font-medium">Đọc thêm →</a>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div class="h-48">
                    <img src="https://images.unsplash.com/photo-1579077926357-365f07b70b01?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=800"
                        class="w-full h-full object-cover" />
                </div>
                <div class="p-6">
                    <h3 class="font-bold mb-2 text-gray-900">
                        Cẩm nang du lịch Đà Nẵng
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Khám phá những địa điểm tuyệt vời và trải nghiệm độc đáo trong
                        chuyến đi của bạn...
                    </p>
                    <a href="#" class="text-accent hover:text-[#e68a2e] text-sm font-medium">Đọc thêm →</a>
                </div>
            </div>
        </div>
    </div>
</section>