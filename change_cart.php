<?php
require_once './utils.php';
require_once './config.php';
require_once './connect.php';

// Kiểm tra xem sản phẩm có sẵn trong giỏ hàng chưa
function isProductInCart($productId) {
    return isset($_SESSION['cart'][$productId]);
}

// Thêm sản phẩm vào giỏ hàng hoặc tăng số lượng nếu đã tồn tại
function addToCart($productId) {
    if (isProductInCart($productId)) {
        $_SESSION['cart'][$productId]['quantity']++;
        return false; // Sản phẩm đã tồn tại trong giỏ hàng
    } else {
        $_SESSION['cart'][$productId] = array('quantity' => 1);
        return true; // Sản phẩm được thêm vào giỏ hàng
    }
}

// Xử lý yêu cầu AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy ID sản phẩm từ yêu cầu POST
    $productId = $_POST['product_id'];

    // Thêm sản phẩm vào giỏ hàng và trả về phản hồi JSON
    $response = array();
    if (addToCart($productId)) {
        $response['success'] = true;
    } else {
        $response['success'] = false;
    }
    echo json_encode($response);
}
?>