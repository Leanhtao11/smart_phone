<?php
class Product extends BaseModel
{
    public function all()
    {
        $sql = "SELECT * FROM products";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // lấy sản phẩm theo từng danh mục
    public function productInCategory($category_id = null)
    {
        if ($category_id === null) {
            $sql = "SELECT * FROM products";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
        } else {
            $sql = "SELECT * FROM products WHERE category_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$category_id]);
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function searchByName($keyword)
    {
        $sql = "SELECT * FROM products WHERE name LIKE ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['%' . $keyword . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function searchAdvanced($filters = [])
    {
        $where = [];
        $params = [];
        if (!empty($filters['q'])) {
            $where[] = 'name LIKE ?';
            $params[] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['category_id'])) {
            $where[] = 'category_id = ?';
            $params[] = $filters['category_id'];
        }
        if (isset($filters['price_min']) && $filters['price_min'] !== '') {
            $where[] = 'price >= ?';
            $params[] = $filters['price_min'];
        }
        if (isset($filters['price_max']) && $filters['price_max'] !== '') {
            $where[] = 'price <= ?';
            $params[] = $filters['price_max'];
        }
        $sql = 'SELECT * FROM products';
        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // lấy chi tiết sản phẩm
    public function find($id)
    {
        $sql = "SELECT * FROM products WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function create($data)
    {
        $sql = "INSERT INTO products(name, price, price_sale, image, album, descreption, quantily, color, storage, ngay_nhap, category_id) VALUES(:name, :price, :price_sale, :image, :album, :descreption, :quantily, :color, :storage, :ngay_nhap, :category_id)";
        $stmt = $this->conn->prepare($sql);
        $params = [
            'name' => isset($data['name']) ? $data['name'] : '',
            'price' => isset($data['price']) ? $data['price'] : 0,
            'price_sale' => isset($data['price_sale']) ? $data['price_sale'] : 0,
            'image' => isset($data['image']) ? $data['image'] : '',
            'album' => isset($data['album']) ? $data['album'] : '',
            'descreption' => isset($data['descreption']) ? $data['descreption'] : '',
            'quantily' => isset($data['quantily']) ? $data['quantily'] : 0,
            'color' => isset($data['color']) ? $data['color'] : '',
            'storage' => isset($data['storage']) ? $data['storage'] : '',
            'ngay_nhap' => isset($data['ngay_nhap']) ? $data['ngay_nhap'] : date('Y-m-d H:i:s'),
            'category_id' => isset($data['category_id']) ? $data['category_id'] : null,
        ];
        $stmt->execute($params);
    }
    public function update($id, $data)
    {
        $sql = "UPDATE products SET name=:name, price=:price, price_sale=:price_sale, image=:image, album=:album, descreption=:descreption, quantily=:quantily, color=:color, storage=:storage, ngay_nhap=:ngay_nhap, category_id =:category_id  WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $params = [
            'name' => isset($data['name']) ? $data['name'] : '',
            'price' => isset($data['price']) ? $data['price'] : 0,
            'price_sale' => isset($data['price_sale']) ? $data['price_sale'] : 0,
            'image' => isset($data['image']) ? $data['image'] : '',
            'album' => isset($data['album']) ? $data['album'] : '',
            'descreption' => isset($data['descreption']) ? $data['descreption'] : '',
            'quantily' => isset($data['quantily']) ? $data['quantily'] : 0,
            'color' => isset($data['color']) ? $data['color'] : '',
            'storage' => isset($data['storage']) ? $data['storage'] : '',
            'ngay_nhap' => isset($data['ngay_nhap']) ? $data['ngay_nhap'] : date('Y-m-d H:i:s'),
            'category_id' => isset($data['category_id']) ? $data['category_id'] : null,
            'id' => $id,
        ];
        $stmt->execute($params);
    }
    public function delete($id)
    {
        $sql = "DELETE FROM products WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
    }
}
