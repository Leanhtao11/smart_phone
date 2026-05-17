<?php
class AdminProductController
{
    public function __construct()
    {
        // Nếu chưa đăng nhập chuyển về trang login
        if (!isset($_SESSION['user'])) {
            header("location:" . BASE_URL . '?c=login');
        }
        // role !== 1 nghĩa là không phải admin đẩy về trang login
        if (empty($_SESSION['user']['role']) || intval($_SESSION['user']['role']) !== 1) {
            header("location:" . BASE_URL . '?c=login');
            exit;
        }
    }
    // lấy tất cả product và category
    public function index()
    {
        $products = (new Product)->all();
        $categories = (new Category)->all();
        $categoriesMap = [];
        // Chuyển danh mục thành dạng mảng
        foreach ($categories as $c) {
            $categoriesMap[$c['id']] = $c['name'];
        }
        include_once "Views/admin/products/list.php";
    }
    // hiện thị from thêm sản phẩm
    public function create()
    {
        $categories = (new Category)->all();
        include_once "Views/admin/products/add.php";
    }
    // Xử lý lưu sản phẩm mới
    public function store()
    {
        // Gán mặc định ảnh chính & album trống
        $data = $_POST;
        $data['image'] = '';
        $data['album'] = '';
        // nếu k nhập giá sale mặc định là không
        $data['price_sale'] = isset($data['price_sale']) ? $data['price_sale'] : 0;
        // nếu người dùng không nhập thì lấy ngày hiện tại
        $data['ngay_nhap'] = !empty($data['ngay_nhap']) ? $data['ngay_nhap'] : date('Y-m-d H:i:s');
        if (!empty($data['ngay_nhap']) && strpos($data['ngay_nhap'], 'T') !== false) {
            $d = str_replace('T', ' ', $data['ngay_nhap']);
            if (strlen($d) <= 16) {
                $d .= ':00';
            }
            $data['ngay_nhap'] = $d;
        }
        // ktra có ảnh thì di chuyển vào mục ảnh upload
        $file = $_FILES['image'];
        if ($file && $file['size'] > 0) {
            $image = 'uploads/' . $file['name'];
            move_uploaded_file($file['tmp_name'], $image);
            $data['image'] = $image;
        }
        // upload ablum nhiều ảnh
        if (isset($_FILES['album'])) {
            $albums = $_FILES['album'];
            $paths = [];
            // lặp từng ảnh
            for ($i = 0; $i < count($albums['name']); $i++) {
                // ảnh hợp lệ
                if ($albums['error'][$i] === 0 && $albums['size'][$i] > 0) {
                    $name = time() . '_' . basename($albums['name'][$i]);
                    $dest = 'uploads/imgproduct/' . $name;
                    move_uploaded_file($albums['tmp_name'][$i], $dest);
                    $paths[] = $dest;
                }
            }
            // nối chuỗi ảnh thành nhiều dạng
            if (!empty($paths)) {
                $data['album'] = implode(',', $paths);
            }
        }
        (new Product)->create($data);
        header("location:" . BASE_URL . '?c=admin-product');
        die;
    }
    public function delete()
    {
        $id = $_GET['id'];
        (new Product)->delete($id);
        header("location:" . BASE_URL . '?c=admin-product');
        die;
    }
    public function edit()
    {
        $id = $_GET['id'];
        $product = (new Product)->find($id);
        $categories = (new Category)->all();
        include_once "Views/admin/products/edit.php";
    }
    // Lưu thay đổi sản phẩm
    public function update()
    {
        // Lấy sản phẩm cũ để so sánh và giữ ảnh cũ
        $id = $_GET['id'];
        $product = (new Product)->find($id);
        // Mặc định giữ ảnh cũ nếu không upload mới
        $data = $_POST;
        $data['image'] = $product['image'];
        $data['album'] = isset($product['album']) ? $product['album'] : '';
        $data['price_sale'] = isset($data['price_sale']) ? $data['price_sale'] : (isset($product['price_sale']) ? $product['price_sale'] : 0);
        $data['ngay_nhap'] = !empty($data['ngay_nhap']) ? $data['ngay_nhap'] : (isset($product['ngay_nhap']) ? $product['ngay_nhap'] : date('Y-m-d H:i:s'));
        if (!empty($data['ngay_nhap']) && strpos($data['ngay_nhap'], 'T') !== false) {
            $d = str_replace('T', ' ', $data['ngay_nhap']);
            if (strlen($d) <= 16) {
                $d .= ':00';
            }
            $data['ngay_nhap'] = $d;
        }
        // xử lý ablum nhiều ảnh
        $file = $_FILES['image'];
        if ($file && $file['size'] > 0) {
            $image = 'uploads/' . $file['name'];
            move_uploaded_file($file['tmp_name'], $image);
            $data['image'] = $image;
        }
        if (isset($_FILES['album'])) {
            $albums = $_FILES['album'];
            $paths = [];
            for ($i = 0; $i < count($albums['name']); $i++) {
                if ($albums['error'][$i] === 0 && $albums['size'][$i] > 0) {
                    $name = time() . '_' . basename($albums['name'][$i]);
                    $dest = 'uploads/imgproduct/' . $name;
                    move_uploaded_file($albums['tmp_name'][$i], $dest);
                    $paths[] = $dest;
                }
            }
            if (!empty($paths)) {
                $data['album'] = implode(',', $paths);
            }
        }
        (new Product)->update($id, $data);
        header("location:" . BASE_URL . '?c=admin-product');
        die;
    }
}
