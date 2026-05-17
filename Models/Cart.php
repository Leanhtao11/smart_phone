<?php
class Cart extends BaseModel
{
    public function add($product_id, $quantily = 1)
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantily;
        } else {
            $_SESSION['cart'][$product_id] = $quantily;
        }
    }
    public function update($product_id, $quantily)
    {
        if (isset($_SESSION['cart'][$product_id])) {
            if ($quantily > 0) {
                $_SESSION['cart'][$product_id] = $quantily;
            } else {
                unset($_SESSION['cart'][$product_id]);
            }
        }
    }
    public function remove($product_id)
    {
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }
    }
    public function getCartItems()
    {
        $items = [];
        if (!empty($_SESSION['cart'])) {
            $productModel = new Product();
            foreach ($_SESSION['cart'] as $product_id => $quantily) {
                $product = $productModel->find($product_id);
                if ($product) {
                    $product['quantily'] = $quantily;
                    $items[] = $product;
                }
            }
        }
        return $items;
    }
    public function clear()
    {
        $_SESSION['cart'] = [];
    }
}
