<div class="bg-primary text-white py-12">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-3xl font-bold mb-4">Tìm kiếm Tour du lịch cho bạn</h1>
        <p class="text-gray-200">
            Khám phá những điểm đến tuyệt vời với các gói tour đa dạng
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <aside class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                <h3 class="text-gray-900 mb-4 pb-3 border-b border-gray-200 font-bold">
                    Bộ lọc tìm kiếm
                </h3>
                <div class="mb-6">
                    <h4 class="text-gray-900 mb-3 font-medium">Điểm đến</h4>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox"
                                class="rounded text-primary" />
                            <span class="text-sm">Đà Nẵng</span></label><label
                            class="flex items-center gap-2 cursor-pointer"><input type="checkbox"
                                class="rounded text-primary" />
                            <span class="text-sm">Phú Quốc</span></label><label
                            class="flex items-center gap-2 cursor-pointer"><input type="checkbox"
                                class="rounded text-primary" />
                            <span class="text-sm">Hà Giang</span></label>
                    </div>
                </div>
                <div class="mb-6">
                    <h4 class="text-gray-900 mb-3 font-medium">Ngày khởi hành</h4>
                    <input type="date" class="w-full px-3 py-2 border rounded-lg text-sm" />
                </div>
                <div class="mb-6">
                    <h4 class="text-gray-900 mb-3 font-medium">Mức giá</h4>
                    <input type="range" min="0" max="50000000" class="w-full accent-primary" />
                    <div class="flex justify-between text-sm text-gray-600 mt-2">
                        <span>0 đ</span><span>50.000.000 đ</span>
                    </div>
                </div>
                <div class="mb-6">
                    <h4 class="text-gray-900 mb-3 font-medium">Loại tour</h4>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2"><input type="checkbox" /> Nghỉ dưỡng</label><label
                            class="flex items-center gap-2"><input type="checkbox" /> Khám phá</label>
                    </div>
                </div>
                <button class="w-full py-2 bg-accent text-white rounded-lg hover:bg-[#e68a2e] transition-colors">
                    Áp dụng bộ lọc
                </button>
            </div>
        </aside>

        <div class="lg:col-span-3">
            <div class="mb-6 flex items-center justify-between">
                <p class="text-gray-600">Hiển thị 9 trong số 9 tour</p>
                <select class="px-4 py-2 border border-gray-300 rounded-lg text-sm outline-none">
                    <option>Phổ biến nhất</option>
                    <option>Giá thấp đến cao</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="relative h-48">
                        <img src="https://images.unsplash.com/photo-1720777366540-ca547cbddfa1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                            class="w-full h-full object-cover" />
                        <div class="absolute top-3 right-3 bg-accent text-white px-3 py-1 rounded-full text-sm">
                            Khám phá
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-gray-900 mb-2 line-clamp-2 font-bold">
                            Tour Đà Nẵng - Hội An - Bà Nà Hills
                        </h3>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-2">
                            <i data-lucide="map-pin" class="w-4 h-4"></i> Đà Nẵng
                        </div>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-3">
                            <i data-lucide="clock" class="w-4 h-4"></i> 3 ngày 2 đêm
                        </div>
                        <div class="flex items-center gap-1 mb-3">
                            <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400"></i><span
                                class="text-sm">4.8 (152 đánh giá)</span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t">
                            <div>
                                <p class="text-xs text-gray-500">Từ</p>
                                <p class="text-accent font-bold">4.999.000đ</p>
                            </div>
                            <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm hover:bg-[#0d3f6b]">
                                Xem chi tiết
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="relative h-48">
                        <img src="https://images.unsplash.com/photo-1698809807960-758cf416e96e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                            class="w-full h-full object-cover" />
                        <div class="absolute top-3 right-3 bg-accent text-white px-3 py-1 rounded-full text-sm">
                            Nghỉ dưỡng
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-gray-900 mb-2 line-clamp-2 font-bold">
                            Tour Phú Quốc Nghỉ Dưỡng 5 Sao
                        </h3>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-2">
                            <i data-lucide="map-pin" class="w-4 h-4"></i> Phú Quốc
                        </div>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-3">
                            <i data-lucide="clock" class="w-4 h-4"></i> 4 ngày 3 đêm
                        </div>
                        <div class="flex items-center gap-1 mb-3">
                            <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400"></i><span
                                class="text-sm">4.9 (203 đánh giá)</span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t">
                            <div>
                                <p class="text-xs text-gray-500">Từ</p>
                                <p class="text-accent font-bold">6.999.000đ</p>
                            </div>
                            <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm hover:bg-[#0d3f6b]">
                                Xem chi tiết
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="relative h-48">
                        <img src="https://images.unsplash.com/photo-1682134900019-73bfd00d8289?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                            class="w-full h-full object-cover" />
                        <div class="absolute top-3 right-3 bg-accent text-white px-3 py-1 rounded-full text-sm">
                            Khám phá
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-gray-900 mb-2 line-clamp-2 font-bold">
                            Tour Hà Giang - Cao Nguyên Đá
                        </h3>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-2">
                            <i data-lucide="map-pin" class="w-4 h-4"></i> Hà Giang
                        </div>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-3">
                            <i data-lucide="clock" class="w-4 h-4"></i> 3 ngày 2 đêm
                        </div>
                        <div class="flex items-center gap-1 mb-3">
                            <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400"></i><span
                                class="text-sm">4.7 (98 đánh giá)</span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t">
                            <div>
                                <p class="text-xs text-gray-500">Từ</p>
                                <p class="text-accent font-bold">3.999.000đ</p>
                            </div>
                            <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm hover:bg-[#0d3f6b]">
                                Xem chi tiết
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="relative h-48">
                        <img src="https://images.unsplash.com/photo-1705803420366-58334fd4df1b?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                            class="w-full h-full object-cover" />
                        <div class="absolute top-3 right-3 bg-accent text-white px-3 py-1 rounded-full text-sm">
                            Văn hóa
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-gray-900 mb-2 line-clamp-2 font-bold">
                            Tour Nhật Bản Mùa Hoa Anh Đào
                        </h3>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-2">
                            <i data-lucide="map-pin" class="w-4 h-4"></i> Nhật Bản
                        </div>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-3">
                            <i data-lucide="clock" class="w-4 h-4"></i> 5 ngày 4 đêm
                        </div>
                        <div class="flex items-center gap-1 mb-3">
                            <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400"></i><span
                                class="text-sm">5.0 (421 đánh giá)</span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t">
                            <div>
                                <p class="text-xs text-gray-500">Từ</p>
                                <p class="text-accent font-bold">25.999.000đ</p>
                            </div>
                            <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm hover:bg-[#0d3f6b]">
                                Xem chi tiết
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="relative h-48">
                        <img src="https://images.unsplash.com/photo-1570192076494-f399d7681378?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                            class="w-full h-full object-cover" />
                        <div class="absolute top-3 right-3 bg-accent text-white px-3 py-1 rounded-full text-sm">
                            Văn hóa
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-gray-900 mb-2 line-clamp-2 font-bold">
                            Tour Hàn Quốc Seoul - Jeju
                        </h3>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-2">
                            <i data-lucide="map-pin" class="w-4 h-4"></i> Hàn Quốc
                        </div>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-3">
                            <i data-lucide="clock" class="w-4 h-4"></i> 5 ngày 4 đêm
                        </div>
                        <div class="flex items-center gap-1 mb-3">
                            <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400"></i><span
                                class="text-sm">4.8 (287 đánh giá)</span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t">
                            <div>
                                <p class="text-xs text-gray-500">Từ</p>
                                <p class="text-accent font-bold">18.999.000đ</p>
                            </div>
                            <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm hover:bg-[#0d3f6b]">
                                Xem chi tiết
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="relative h-48">
                        <img src="https://images.unsplash.com/photo-1657051647344-fef7e9737598?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                            class="w-full h-full object-cover" />
                        <div class="absolute top-3 right-3 bg-accent text-white px-3 py-1 rounded-full text-sm">
                            Văn hóa
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-gray-900 mb-2 line-clamp-2 font-bold">
                            Tour Châu Âu 5 Nước
                        </h3>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-2">
                            <i data-lucide="map-pin" class="w-4 h-4"></i> Châu Âu
                        </div>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-3">
                            <i data-lucide="clock" class="w-4 h-4"></i> 7 ngày 6 đêm
                        </div>
                        <div class="flex items-center gap-1 mb-3">
                            <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400"></i><span
                                class="text-sm">4.9 (156 đánh giá)</span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t">
                            <div>
                                <p class="text-xs text-gray-500">Từ</p>
                                <p class="text-accent font-bold">45.999.000đ</p>
                            </div>
                            <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm hover:bg-[#0d3f6b]">
                                Xem chi tiết
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="relative h-48">
                        <img src="https://images.unsplash.com/photo-1668000018482-a02acf02b22a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                            class="w-full h-full object-cover" />
                        <div class="absolute top-3 right-3 bg-accent text-white px-3 py-1 rounded-full text-sm">
                            Khám phá
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-gray-900 mb-2 line-clamp-2 font-bold">
                            Tour Hạ Long - Sapa
                        </h3>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-2">
                            <i data-lucide="map-pin" class="w-4 h-4"></i> Miền Bắc
                        </div>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-3">
                            <i data-lucide="clock" class="w-4 h-4"></i> 4 ngày 3 đêm
                        </div>
                        <div class="flex items-center gap-1 mb-3">
                            <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400"></i><span
                                class="text-sm">4.6 (134 đánh giá)</span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t">
                            <div>
                                <p class="text-xs text-gray-500">Từ</p>
                                <p class="text-accent font-bold">5.499.000đ</p>
                            </div>
                            <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm hover:bg-[#0d3f6b]">
                                Xem chi tiết
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="relative h-48">
                        <img src="https://images.unsplash.com/photo-1649530928914-c2df337e3007?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                            class="w-full h-full object-cover" />
                        <div class="absolute top-3 right-3 bg-accent text-white px-3 py-1 rounded-full text-sm">
                            Khám phá
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-gray-900 mb-2 line-clamp-2 font-bold">
                            Tour Sapa Trekking Ruộng Bậc Thang
                        </h3>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-2">
                            <i data-lucide="map-pin" class="w-4 h-4"></i> Sapa
                        </div>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-3">
                            <i data-lucide="clock" class="w-4 h-4"></i> 2 ngày 1 đêm
                        </div>
                        <div class="flex items-center gap-1 mb-3">
                            <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400"></i><span
                                class="text-sm">4.7 (89 đánh giá)</span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t">
                            <div>
                                <p class="text-xs text-gray-500">Từ</p>
                                <p class="text-accent font-bold">2.999.000đ</p>
                            </div>
                            <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm hover:bg-[#0d3f6b]">
                                Xem chi tiết
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="relative h-48">
                        <img src="https://images.unsplash.com/photo-1579077926357-365f07b70b01?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080"
                            class="w-full h-full object-cover" />
                        <div class="absolute top-3 right-3 bg-accent text-white px-3 py-1 rounded-full text-sm">
                            Nghỉ dưỡng
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-gray-900 mb-2 line-clamp-2 font-bold">
                            Tour Nha Trang Biển Đảo
                        </h3>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-2">
                            <i data-lucide="map-pin" class="w-4 h-4"></i> Nha Trang
                        </div>
                        <div class="flex items-center gap-2 text-gray-600 text-sm mb-3">
                            <i data-lucide="clock" class="w-4 h-4"></i> 3 ngày 2 đêm
                        </div>
                        <div class="flex items-center gap-1 mb-3">
                            <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400"></i><span
                                class="text-sm">4.5 (176 đánh giá)</span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t">
                            <div>
                                <p class="text-xs text-gray-500">Từ</p>
                                <p class="text-accent font-bold">4.499.000đ</p>
                            </div>
                            <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm hover:bg-[#0d3f6b]">
                                Xem chi tiết
                            </button>
                        </div>
                    </div>
                </div>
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
    </div>
</div>