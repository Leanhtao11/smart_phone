<?php

class AdminCategoryController
{
    // dùng để ktra phân quyền đăng nhập
    public function __construct()
    {
        // nếu user không tồn tại người dùng chưa login thì chuyển đến trang login
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '?c=login');
            exit;
        }
        // ktra role của user rỗng hoặc khác 1 k phải admin, thì chuyển về login
        if (empty($_SESSION['user']['role']) || intval($_SESSION['user']['role']) !== 1) {
            header('Location: ' . BASE_URL . '?c=login');
            exit;
        }
    }
    // lấy toàn bộ danh mục
    public function index()
    {
        $categories = (new Category())->all();
        include_once "Views/admin/categories/list.php";
    }
    // hiện thị form thêm mới danh mục
    public function create()
    {
        include_once "Views/admin/categories/add.php";
    }
    // xử lý lưu danh mục mới
    public function store()
    {
        // lấy dữ liệu
        $data = $_POST;
        (new Category())->create($data);
        header('Location: ' . BASE_URL . '?c=admin-category');
        die;
    }

    // xóa danh mục 
    public function delete()
    {
        $id = $_GET['id'];
        (new Category())->delete($id);
        header('Location: ' . BASE_URL . '?act=admin-category');
        die;
    }

    // chỉnh sửa danh mục có id
    public function edit()
    {
        $id = $_GET['id'];
        // lấy dữ liệu danh mục hiện thị form
        $category = (new Category())->find($id);
        include_once "Views/admin/categories/edit.php";
    }

    // xử lý lưu thay đổi danh mục
    public function update()
    {
        $id = $_GET['id'];
        // dữ liệu cập nhật
        $data = $_POST;
        (new Category())->update($id, $data);
        header('Location: ' . BASE_URL . '?act=admin-category');
        die;
    }
}
