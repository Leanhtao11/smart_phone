<?php
class AdminController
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
    public function index()
    {
        // lấy danh sách sản phẩm bằng models
        $products = (new Product())->all();
        $orders = (new Order())->all();
        $users = (new User())->all();
        include_once __DIR__ . '/../../Views/admin/dashboard.php';
    }
}
