<?php
    session_start();
    ob_start();
    include "../model/connectdb.php";
    include "../model/user.php";
    if((isset($_POST['dangnhap']))&&($_POST['dangnhap'])){
        $email=$_POST['email'];
        $pass=$_POST['pass'];
        $user=check_user($email,$pass);
        if($user === 'locked'){
            // Tài khoản bị khoá bởi Admin
            $txt_error = "⚠️ Tài khoản của bạn đã bị khoá. Vui lòng liên hệ quản trị viên!";
        } elseif((isset($user))&&(is_array($user))){
            $_SESSION['role']=$user['role'];
            $_SESSION['name']=$user['name'];
            $_SESSION['id']=$user['id'];
            // Kiểm tra xem có yêu cầu quay lại trang cũ không (Lấy từ thẻ input hidden form gửi lên)
        if(isset($_POST['redirect']) && !empty($_POST['redirect'])){
            header('Location: ' . $_POST['redirect']);
            exit();
        }
            if($user['role']==1){
            header('Location:../index.php?act=admin-dashboard');
            exit();
        }else{
            header('Location:../index.php?act=home'); 
        }
        }else{
            $txt_error = "Email hoặc mật khẩu không đúng!";
        }
        
    }
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng nhập - TravelHub</title>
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
            <div class="hidden md:flex gap-8">
                <a href="../index.php?act=home" class="text-gray-700 hover:text-primary">Trang chủ</a>
            </div>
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
                        <h2 class="text-3xl font-bold mb-4">Chào mừng trở lại!</h2>
                        <p class="text-lg">Đăng nhập để tiếp tục hành trình của bạn.</p>
                    </div>
                </div>
            </div>

            <div class="p-8 lg:p-12">
                <div class="max-w-md mx-auto">
                    <div class="flex gap-2 mb-8 p-1 bg-gray-100 rounded-lg">
                        <a href="./login.php"
                            class="flex-1 py-2 px-4 rounded-lg text-center bg-primary text-white shadow-md font-medium">
                            Đăng nhập
                        </a>
                        <a href="./register.php"
                            class="flex-1 py-2 px-4 rounded-lg text-center text-gray-600 hover:text-gray-900 transition-all">
                            Đăng ký
                        </a>
                    </div>

                    <h2 class="text-gray-900 mb-2 text-center text-2xl font-bold">
                        Đăng nhập tài khoản
                    </h2>
                    <p class="text-gray-600 text-center mb-8">
                        Nhập email và mật khẩu của bạn
                    </p>

                    <form action="<?php $_SERVER['PHP_SELF']?>" method="POST" class="space-y-4">
                        <?php if(isset($_GET['redirect'])): ?>
                        <input type="hidden" name="redirect"
                            value="<?php echo htmlspecialchars($_GET['redirect']); ?>" />
                        <?php endif; ?>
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
                            <label class="block text-gray-700 mb-2 text-sm">Mật khẩu <span
                                    class="text-red-500">*</span></label>
                            <div class="relative">
                                <i data-lucide="lock"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                                <input type="password" name="pass" required placeholder="••••••••"
                                    class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0f4c81]" />
                            </div>
                        </div>

                        <?php
                        if((isset($txt_error))&&($txt_error!=""))
                        echo "<font color='red'>".$txt_error."</font>";
                        ?>

                        <div class="flex items-center justify-between text-sm">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="remember"
                                    class="rounded text-primary focus:ring-primary" />
                                <span class="text-gray-700">Ghi nhớ đăng nhập</span>
                            </label>
                            <a href="#" class="text-primary hover:text-[#0d3f6b]">Quên mật khẩu?</a>
                        </div>

                        <button type="submit" name="dangnhap" value="1"
                            class="w-full py-3 bg-accent text-white rounded-lg hover:bg-[#e68a2e] transition-colors font-bold">
                            Đăng nhập
                        </button>
                    </form>

                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-white text-gray-500">Hoặc tiếp tục với</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <button
                            class="flex items-center justify-center gap-2 py-3 px-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Google
                        </button>
                        <button
                            class="flex items-center justify-center gap-2 py-3 px-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Facebook
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    lucide.createIcons();
    // Chỉ giữ lại hàm menu mobile
    function toggleMobileMenu() {
        const menu = document.getElementById("mobile-menu");
        menu.classList.toggle("hidden");
    }
    </script>
</body>

</html>