 <main class="p-6">
     <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6">
         <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
             <div class="relative">
                 <i data-lucide="search" class="absolute left-3 top-3 w-4 h-4 text-gray-400"></i><input type="text"
                     placeholder="Tìm người dùng..." class="w-full pl-10 p-2 border rounded-lg" />
             </div>
             <select class="p-2 border rounded-lg">
                 <option>Tất cả vai trò</option>
                 <option>Admin</option>
                 <option>User</option>
             </select>
             <select class="p-2 border rounded-lg">
                 <option>Tất cả trạng thái</option>
                 <option>Active</option>
                 <option>Blocked</option>
             </select>
         </div>
     </div>

     <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
         <table class="w-full text-left">
             <thead class="bg-gray-50 border-b">
                 <tr>
                     <th class="p-4 font-medium text-gray-500">Người dùng</th>
                     <th class="p-4 font-medium text-gray-500">Email</th>
                     <th class="p-4 font-medium text-gray-500">SĐT</th>
                     <th class="p-4 font-medium text-gray-500">Vai trò</th>
                     <th class="p-4 font-medium text-gray-500">Ngày tham gia</th>
                     <th class="p-4 font-medium text-gray-500">Trạng thái</th>
                     <th class="p-4 text-right font-medium text-gray-500">
                         Hành động
                     </th>
                 </tr>
             </thead>
             <tbody class="divide-y">
                 <tr class="hover:bg-gray-50">
                     <td class="p-4 flex items-center gap-3">
                         <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center">
                             N
                         </div>
                         <span class="font-medium">Nguyễn Văn A</span>
                     </td>
                     <td class="p-4">nguyenvana@example.com</td>
                     <td class="p-4">0901234567</td>
                     <td class="p-4">
                         <span class="px-2 py-1 bg-gray-100 rounded text-xs">User</span>
                     </td>
                     <td class="p-4">10/11/2025</td>
                     <td class="p-4">
                         <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">Active</span>
                     </td>
                     <td class="p-4 text-right">
                         <button class="p-2 text-gray-500">
                             <i data-lucide="pencil" class="w-4 h-4"></i></button><button
                             class="p-2 text-gray-500 hover:text-accent">
                             <i data-lucide="lock" class="w-4 h-4"></i></button><button
                             class="p-2 text-gray-500 hover:text-red-600">
                             <i data-lucide="trash-2" class="w-4 h-4"></i>
                         </button>
                     </td>
                 </tr>
                 <tr class="hover:bg-gray-50">
                     <td class="p-4 flex items-center gap-3">
                         <div class="w-8 h-8 rounded-full bg-accent text-white flex items-center justify-center">
                             A
                         </div>
                         <span class="font-medium">Admin User</span>
                     </td>
                     <td class="p-4">admin@apex.vn</td>
                     <td class="p-4">0909999999</td>
                     <td class="p-4">
                         <span class="px-2 py-1 bg-primary text-white rounded text-xs">Admin</span>
                     </td>
                     <td class="p-4">01/11/2025</td>
                     <td class="p-4">
                         <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">Active</span>
                     </td>
                     <td class="p-4 text-right">
                         <button class="p-2 text-gray-500">
                             <i data-lucide="pencil" class="w-4 h-4"></i>
                         </button>
                     </td>
                 </tr>
             </tbody>
         </table>
     </div>
 </main>
 </div>
 <script>
lucide.createIcons();
 </script>
 </body>

 </html>