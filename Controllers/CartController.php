<?php
class CartController
{
    protected $cart;
    public function __construct()
    {
        $this->cart = new Cart();
    }
    public function add()
    {
        $product_id = $_GET['id'] ?? null;
        $quantily = $_POST['quantily'] ?? 1;
        // khi chưa đnag nhập bấm thêm vào giỏi hàng thì hệ thống lưu lại sản phẩm bạn định mua và chuyển tới trang đnagư nhập
        if (!isset($_SESSION['user'])) {
            if ($product_id) {
                $_SESSION['intended_cart_product'] = [
                    'id' => $product_id,
                    'quantily' => $quantily
                ];
            }
            header('Location: ?c=login');
            exit;
        }

        if ($product_id) {
            $this->cart->add($product_id, $quantily);
        }
        header('Location: ?c=gio-hang');
        exit;
    }

    //Cập nhật số lượng
    public function update()
    {
        $product_id = $_POST['id'] ?? null;
        $quantily = $_POST['quantily'] ?? 1;
        if ($product_id) {
            $this->cart->update($product_id, $quantily);
        }
        header('Location: ?c=gio-hang');
        exit;
    }

    //Xóa sản phẩm
    public function remove()
    {
        $product_id = $_GET['id'] ?? null;
        if ($product_id) {
            $this->cart->remove($product_id);
        }
        header('Location: ?c=gio-hang');
        exit;
    }

    //Xem giỏ
    public function view()
    {
        $items = $this->cart->getCartItems();
        include_once __DIR__ . '/../Views/clients/cart.php';
    }

    //Trang thanh toán
    public function checkoutPage()
    {
        $items = $this->cart->getCartItems();
        $total = 0;
        // tính tổng tiền
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantily'];
        }
        include_once __DIR__ . '/../Views/clients/thanhtoan.php';
    }
    // xử lý lưu đơn hàng khi người dùng nhấn nút đặt hàng
    public function orderSave()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?c=gio-hang');
            exit;
        }
        // Lấy toàn bộ thông tin từ form
        $fullname = trim($_POST['fullname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $payment = $_POST['payment'] ?? null;
        // Kiểm tra người dùng có nhập đủ thông tin
        if ($fullname === '' || $email === '' || $phone === '' || $address === '' || !$payment) {
            $_SESSION['order_error'] = 'Vui lòng nhập đầy đủ thông tin nhận hàng.';
            header('Location: ?c=thanhtoan');
            exit;
        }
        // Kiểm tra đăng nhập, giỏ hàng có sản phẩm không
        $user_id = $_SESSION['user']['id'] ?? null;
        $items = $this->cart->getCartItems();
        if (!$user_id || empty($items)) {
            $_SESSION['order_error'] = 'Bạn cần đăng nhập và có ít nhất một sản phẩm trong giỏ hàng.';
            header('Location: ?c=thanhtoan');
            exit;
        }
        // Tính tổng tiền
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantily'];
        }
        $total = (float) $total;
        $total = round($total, 0);

        // tạo mảng
        $orderData = [
            'tai_khoan_id' => $user_id,
            'ten_nguoi_nhan' => $fullname,
            'email_nguoi_nhan' => $email,
            'sdt_nguoi_nhan' => $phone,
            'dia_chi_nguoi_nhan' => $address,
            'ngay_dat' => date('Y-m-d'),
            'tong_tien' => (float) $total,
            'ghi_chu' => $_POST['note'] ?? '',
            'phuong_thuc_thanh_toan_id' => (int) $payment,
            'trang_thai_id' => 1
        ];
        // lưu đơn xóa giỏi hàng
        (new Order)->create($orderData, $items);
        $this->cart->clear();
        header('Location: ?c=gio-hang&success=1');
        exit;
    }
    // thêm sản phẩm
    public function ajaxAdd()
    {
        header('Content-Type: application/json');
        //Lấy id sản phẩm
        $product_id = $_POST['id'] ?? $_GET['id'] ?? null;
        // Lấy số lượng
        $quantily = isset($_POST['quantily']) ? (int)$_POST['quantily'] : 1;
        // Nếu chưa login người dùng lại lưu sản phẩm dự định mua để khi login có thể thêm lại tự động.
        if (!isset($_SESSION['user'])) {
            if ($product_id) {
                $_SESSION['intended_cart_product'] = ['id' => $product_id, 'quantily' => $quantily];
            }
            echo json_encode(['ok' => false, 'need_login' => true]);
            return;
        }
        if ($product_id) {
            $this->cart->add($product_id, $quantily);
        }
        echo json_encode(['ok' => true]);
    }
    public function ajaxRemove()
    {
        header('Content-Type: application/json');
        // Lấy id sản phẩm để xoá
        $product_id = $_GET['id'] ?? null;
        if ($product_id) {
            $this->cart->remove($product_id);
        }
        $items = $this->cart->getCartItems();
        $total = 0;
        $count = 0;
        // tính lại tổng tiền và tổng số lượng
        foreach ($items as $i) {
            $total += $i['price'] * $i['quantily'];
            $count += $i['quantily'];
        }
        echo json_encode(['ok' => true, 'total' => $total, 'count' => $count, 'items' => $items]);
    }

    // cập nhật số lượng:
    public function ajaxUpdate()
    {
        header('Content-Type: application/json');
        $product_id = $_POST['id'] ?? null;
        $quantily = isset($_POST['quantily']) ? (int)$_POST['quantily'] : 1;
        if ($product_id) {
            $this->cart->update($product_id, $quantily);
        }
        $items = $this->cart->getCartItems();
        $total = 0;
        $count = 0;
        foreach ($items as $i) {
            $total += $i['price'] * $i['quantily'];
            $count += $i['quantily'];
        }
        echo json_encode(['ok' => true, 'total' => $total, 'count' => $count, 'items' => $items]);
    }
    // dùng để lấy tổng tiền hiện tại của giỏ khi trang vừa load
    public function ajaxSummary()
    {
        header('Content-Type: application/json');
        $items = $this->cart->getCartItems();
        $total = 0;
        $count = 0;
        foreach ($items as $i) {
            $total += $i['price'] * $i['quantily'];
            $count += $i['quantily'];
        }
        echo json_encode(['ok' => true, 'total' => $total, 'count' => $count, 'items' => $items]);
    }

    // thanh toán nhanh, k nhập thông tin người nhận
    public function checkout()
    {

        $user_id = $_SESSION['user']['id'] ?? null;
        $items = $this->cart->getCartItems();
        if (!$user_id || empty($items)) {
            header('Location: ?c=gio-hang&error=1');
            exit;
        }
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantily'];
        }
        $total = (float) $total;
        $total = round($total, 0);
        $orderData = [
            'tai_khoan_id' => $user_id,
            'ten_nguoi_nhan' => $_SESSION['user']['username'] ?? 'Khách',
            'email_nguoi_nhan' => $_SESSION['user']['email'] ?? '',
            'sdt_nguoi_nhan' => '',
            'dia_chi_nguoi_nhan' => '',
            'ngay_dat' => date('Y-m-d'),
            'tong_tien' => $total,
            'ghi_chu' => '',
            'phuong_thuc_thanh_toan_id' => 1,
            'trang_thai_id' => 1
        ];
        (new Order)->create($orderData, $items);
        $this->cart->clear();
        header('Location: ?c=gio-hang&success=1');
        exit;
    }
}
