<?php
class AuthorController
{
    // Hàm login để xử lý khi người dùng truy cập trang đăng nhập.
    public function login()
    {
        //Kiểm tra nếu form đăng nhập được gửi bằng post, thì xử lý login, nếu k phải thì chỉ hienj thị trang login
        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            $email = $_POST['email'];
            $password = $_POST['password'];

            // nếu email rỗng báo lỗi
            if (trim($email) == "") {
                $error = "Vui lòng nhập đầy đủ thông tin";
                include_once "Views/clients/login.php";
                return;
            }
            // nếu không có lỗi email thì tiêp tục
            if (isset($error) == false) {
                // Tạo user và tìm user theo email trong db.
                $user = (new User)->findEmail($email);
                // nếu tìm thấy user thì ktra mk
                if ($user) {
                    // so sánh người dùng vs mk trong db
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user'] = $user;
                        // người dùng thêm sản phẩm vào giỏ nhưng chưa login,Hệ thống lưu sản phẩm đó vào session
                        if (isset($_SESSION['intended_cart_product'])) {
                            $p = $_SESSION['intended_cart_product'];
                            $cart = new Cart();
                            $cart->add($p['id'], $p['quantily'] ?? 1);
                            unset($_SESSION['intended_cart_product']);
                            header('Location: ?c=gio-hang');
                            return;
                        }
                        if (!empty($user['role']) && intval($user['role']) === 1) {
                            header('Location: ?c=admin');
                        } else {
                            header('Location: ?c=');
                        }
                    } else {
                        $message = "Mật khẩu không đúng";
                        include_once "Views/clients/login.php";
                    }
                } else {
                    $message = "Email không tồn tại";
                    include_once "Views/clients/login.php";
                }
            }
        }
        include_once "Views/clients/login.php";
    }

    //Hàm xử lý đăng ký tài khoản.
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            //Lấy thông tin form và mã hóa mật khẩu
            $username = $_POST['username'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $email = $_POST['email'];
            // thêm user vào db
            $user = new User();
            $user->create([
                'username' => $username,
                'password' => $password,
                'email' => $email,
                'role' => 0
            ]);
            header('Location: ?c=login');
        }
        include_once "Views/clients/register.php";
    }

    // Xóa SESSION user đăng xuất
    public function logout()
    {
        unset($_SESSION['user']);
        header('Location: ?c=login');
    }
}
