<?php
  session_start();
  ob_start();
  include "../model/connectdb.php";
  include "../model/user.php";
  if((isset($_POST['dangky']))&&($_POST['dangky'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $sdt=$_POST['sdt'];
        $pass=$_POST['pass'];
        $confirm_password=$_POST['confirm_password'];
        if($pass!=$confirm_password){
            $txt_error="Mật khẩu xác nhận không khớp";
        }else{
            dangky($name,$email,$sdt,$pass);
           echo '<script>alert("Đăng ký thành công!"); window.location.href="login.php";</script>';
            exit();
        }
  }

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng ký - TravelHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
    @import url("https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap");

    body {
        font-family: "Inter", sans-serif;
    }
    </style>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: "#0f4c81",
                    accent: "#ff9933"
                }
            },
        },
    };
    </script>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col pt-16">
    <nav class="bg-white shadow-md fixed top-0 left-0 right-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-16 flex justify-between items-center">
            <a href="../index.php?act=home" class="flex items-center gap-2">
                <div class="bg-primary p-2 rounded-lg">
                    <i data-lucide="plane" class="text-white w-6 h-6"></i>
                </div>
                <span class="text-primary font-bold text-lg">apexdesign.id.vn</span>
            </a>
        </div>
    </nav>

    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl w-full grid grid-cols-1 lg:grid-cols-2 bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="hidden lg:block relative">
                <img src="https://images.unsplash.com/photo-1579077926357-365f07b70b01"
                    class="w-full h-full object-cover" />
                <div
                    class="absolute inset-0 bg-gradient-to-br from-[#0f4c81]/90 to-[#ff9933]/90 flex items-center justify-center p-12">
                    <div class="text-white text-center">
                        <h2 class="text-3xl font-bold mb-4">Tạo tài khoản mới</h2>
                        <p class="text-lg">
                            Nhận ngay ưu đãi độc quyền khi đăng ký thành viên.
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-8 lg:p-12">
                <div class="max-w-md mx-auto">
                    <div class="flex gap-2 mb-8 p-1 bg-gray-100 rounded-lg">
                        <a href="./login.php"
                            class="flex-1 py-2 px-4 rounded-lg text-center text-gray-600 hover:text-gray-900 transition-all">
                            Đăng nhập
                        </a>
                        <a href="./register.php"
                            class="flex-1 py-2 px-4 rounded-lg text-center bg-primary text-white shadow-md font-medium">
                            Đăng ký
                        </a>
                    </div>

                    <h2 class="text-gray-900 mb-2 text-center text-2xl font-bold">
                        Tạo tài khoản mới
                    </h2>
                    <p class="text-gray-600 text-center mb-8">
                        Điền thông tin để đăng ký
                    </p>

                    <form action="<?php echo $_SERVER['PHP_SELF']?>" method="POST" class="space-y-4">
                        <div>
                            <label class="block text-gray-700 mb-2 text-sm">Họ và tên <span
                                    class="text-red-500">*</span></label>
                            <div class="relative">
                                <i data-lucide="user"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                                <input type="text" name="name" required placeholder="Nguyễn Văn A"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0f4c81]" />
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 mb-2 text-sm">Email <span
                                    class="text-red-500">*</span></label>
                            <div class="relative">
                                <i data-lucide="mail"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                                <input type="email" name="email" required placeholder="email@example.com"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0f4c81]" />
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 mb-2 text-sm">Số điện thoại <span
                                    class="text-red-500">*</span></label>
                            <div class="relative">
                                <i data-lucide="phone"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                                <input type="tel" name="sdt" required placeholder="0901234567"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0f4c81]" />
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 mb-2 text-sm">Mật khẩu <span
                                    class="text-red-500">*</span></label>
                            <div class="relative">
                                <i data-lucide="lock"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                                <input type="password" name="pass" required placeholder="••••••••"
                                    class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0f4c81]" />
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 mb-2 text-sm">Xác nhận mật khẩu <span
                                    class="text-red-500">*</span></label>
                            <div class="relative">
                                <i data-lucide="lock"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                                <input type="password" name="confirm_password" required placeholder="••••••••"
                                    class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0f4c81]" />
                            </div>
                        </div>
                        <?php
                            if((isset($txt_error))&&($txt_error!="")){
                                echo "<div class='text-red-500 text-sm mb-4 text-center'>".$txt_error."</div>";
                            }
                        
                        ?>

                        <div>
                            <label class="flex items-start gap-2 cursor-pointer text-sm">
                                <input type="checkbox" name="terms" required
                                    class="rounded text-primary focus:ring-primary mt-0.5" />
                                <span class="text-gray-700">Tôi đồng ý với
                                    <a href="#" class="text-primary hover:underline">Điều khoản dịch vụ</a>
                                    và
                                    <a href="#" class="text-primary hover:underline">Chính sách bảo mật</a></span>
                            </label>
                        </div>

                        <button type="submit" name="dangky" value="1"
                            class="w-full py-3 bg-accent text-white rounded-lg hover:bg-[#e68a2e] transition-colors font-bold">
                            Đăng ký ngay
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    lucide.createIcons();

    function toggleMobileMenu() {
        const menu = document.getElementById("mobile-menu");
        menu.classList.toggle("hidden");
    }
    </script>
</body>

</html>