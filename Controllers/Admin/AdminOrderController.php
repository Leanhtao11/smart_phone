<?php
class AdminOrderController
{
    public function __construct()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '?c=login');
            exit;
        }
        if (empty($_SESSION['user']['role']) || intval($_SESSION['user']['role']) !== 1) {
            header('Location: ' . BASE_URL . '?c=login');
            exit;
        }
    }
    // lấy oder models gọi all lấy toàn bộ đơn hàng
    public function index()
    {
        $orderModel = new Order();
        $orders = $orderModel->all();
        include_once __DIR__ . '/../../Views/admin/orders/list.php';
    }

    // hiện thị chi tiết đơn hàng
    public function detail()
    {
        // lấy id có/không null
        $id = $_GET['id'] ?? null;
        $orderModel = new Order();
        // lấy chi tiết đưn hàng
        $order = $orderModel->find($id);
        // lấy trạng thái
        $statuses = $orderModel->getStatuses();
        // phuong thức tt
        $payments = $orderModel->getThanhToan();
        include_once __DIR__ . '/../../Views/admin/orders/detail.php';
    }
    // xóa đơn hàng
    public function delete()
    {
        (new Order)->delete($_GET['id']);
        header('Location: ?c=admin-order');
        exit;
    }
    // xác nhận đơn hàng
    public function confirm()
    {
        // cập nhật trạng thái 2 tương ứng vs hệ thống 
        (new Order)->updateStatus($_GET['id'], 2);
        header('Location: ?c=admin-order-detail&id=' . $_GET['id']);
        exit;
    }
    // cập nhật trạng thái theo id,trang thai id tù post
    public function update()
    {
        $id = $_GET['id'];
        $status = $_POST['trang_thai_id'];

        (new Order)->updateStatus($id, $status);
        header('Location: ?c=admin-order-detail&id=' . $id);
    }
}
