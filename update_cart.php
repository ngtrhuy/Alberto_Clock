<?php
session_start();

if (isset($_POST['productId']) && isset($_POST['quantity'])) {
    $productId = $_POST['productId'];
    $quantity = $_POST['quantity'];

    if ($quantity == 0) {
        // Xóa sản phẩm khỏi giỏ hàng
        unset($_SESSION['cart'][$productId]);
    } else {
        // Cập nhật số lượng sản phẩm trong session
        $_SESSION['cart'][$productId]['quantity'] = $quantity;
    }
}