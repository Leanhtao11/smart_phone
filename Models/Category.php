<?php

class Category extends BaseModel
{
    public function all()
    {
        $sql = "SELECT * FROM categories";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }
    public function create($data)
    {
        $sql = "INSERT INTO categories (name, slug) VALUES (:name, :slug)";
        $stmt = $this->conn->prepare($sql);
        try {
            $stmt->execute(['name' => $data['name'] ?? '', 'slug' => $data['slug'] ?? '']);
        } catch (PDOException $e) {
            if ($e->getCode() === '42S22' || stripos($e->getMessage(), 'Unknown column') !== false) {
                $sql2 = "INSERT INTO categories (name) VALUES (:name)";
                $stmt2 = $this->conn->prepare($sql2);
                $stmt2->execute(['name' => $data['name'] ?? '']);
            } else {
                throw $e;
            }
        }
    }
    public function find($id)
    {
        $sql = "SELECT * FROM categories WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function update($id, $data)
    {
        $sql = "UPDATE categories SET name = :name, slug = :slug WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        try {
            $stmt->execute(['name' => $data['name'] ?? '', 'slug' => $data['slug'] ?? '', 'id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '42S22' || stripos($e->getMessage(), 'Unknown column') !== false) {
                $sql2 = "UPDATE categories SET name = :name WHERE id = :id";
                $stmt2 = $this->conn->prepare($sql2);
                $stmt2->execute(['name' => $data['name'] ?? '', 'id' => $id]);
            } else {
                throw $e;
            }
        }
    }
    public function delete($id)
    {
        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
    }
}
