<?php
class Order extends BaseModel
{
    protected $table = 'don_hangs';
    public function create($data, $items)
    {
        // Tạo mã đơn hàng
        $data['ma_don_hang'] = 'DH' . time() . rand(100, 999);

        // Nếu trong session có user (tài khoản)
        $data['tai_khoan_id'] = $_SESSION['user']['id'] ?? null;

        // Nếu thiếu giá trị, gán chuỗi rỗng để không bị lỗi
        $data['ghi_chu'] = $data['ghi_chu'] ?? '';
        $data['phuong_thuc_thanh_toan_id'] = $data['phuong_thuc_thanh_toan_id'] ?? 1;
        $data['trang_thai_id'] = $data['trang_thai_id'] ?? 1;

        $sql = "INSERT INTO don_hangs 
        (ma_don_hang, tai_khoan_id, ten_nguoi_nhan, email_nguoi_nhan, sdt_nguoi_nhan, 
         dia_chi_nguoi_nhan, ngay_dat, tong_tien, ghi_chu, phuong_thuc_thanh_toan_id, trang_thai_id)
         VALUES (:ma_don_hang, :tai_khoan_id, :ten_nguoi_nhan, :email_nguoi_nhan, :sdt_nguoi_nhan,
         :dia_chi_nguoi_nhan, :ngay_dat, :tong_tien, :ghi_chu, :phuong_thuc_thanh_toan_id, :trang_thai_id)";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($data);

        return $this->conn->lastInsertId();
    }
    public function all()
    {
        $sql = "SELECT dh.*, 
                       tt.ten_trang_thai, 
                       pttt.ten_phuong_thuc
                FROM don_hangs dh
                LEFT JOIN trang_thai_don_hangs tt ON dh.trang_thai_id = tt.id
                LEFT JOIN phuong_thuc_thanh_toans pttt ON dh.phuong_thuc_thanh_toan_id = pttt.id
                ORDER BY dh.id DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    public function find($id)
    {
        $sql = "SELECT dh.*, 
                       tt.ten_trang_thai,
                       pttt.ten_phuong_thuc
                FROM don_hangs dh
                LEFT JOIN trang_thai_don_hangs tt ON dh.trang_thai_id = tt.id
                LEFT JOIN phuong_thuc_thanh_toans pttt ON dh.phuong_thuc_thanh_toan_id = pttt.id
                WHERE dh.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function delete($id)
    {
        $sql = "DELETE FROM don_hangs WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
    }
    public function updateStatus($id, $status)
    {
        $sql = "UPDATE don_hangs SET trang_thai_id = :status WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['status' => $status, 'id' => $id]);
    }
    public function getStatuses()
    {
        $sql = "SELECT id, ten_trang_thai FROM trang_thai_don_hangs ORDER BY id ASC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    public function getThanhToan()
    {
        $sql = "SELECT id, ten_phuong_thuc FROM phuong_thuc_thanh_toans ORDER BY id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
