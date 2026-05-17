<?php

class User extends BaseModel
{
    public function findEmail($email)
    {
        $sql = "SELECT * FROM user WHERE email=:email";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(
            ['email' => $email]
        );
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result;
    }
    public function create($data)
    {
        $sql = "INSERT INTO user(username, password, email, role) VALUES(:username, :password, :email, :role)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($data);
    }
    public function all()
    {
        $sql = "SELECT * FROM user ORDER BY id DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    public function find($id)
    {
        $sql = "SELECT * FROM user WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function update($id, $data)
    {
        $set = [];
        $params = [];
        foreach ($data as $k => $v) {
            $set[] = "$k = :$k";
            $params[$k] = $v;
        }
        $params['id'] = $id;
        $sql = "UPDATE user SET " . implode(', ', $set) . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }
    public function delete($id)
    {
        $sql = "DELETE FROM user WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
}
