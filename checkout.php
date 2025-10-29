<?php
require_once './utils.php';
require_once './config.php';
require_once './connect.php';
require_once './layout/header.php';

// Xử lý khi người dùng nhấn nút "Checkout"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $totalPrice = 0;
    foreach ($_SESSION['cart'] as $productId => $product) {
        $sql = "SELECT price FROM products WHERE id = $productId";
        $res = $conn->query($sql);
        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $productPrice = $row['price'];
            $subtotal = $product['quantity'] * $productPrice;
            $totalPrice += $subtotal;
        }
    }
    // Lấy thông tin từ biểu mẫu
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Kiểm tra xem người dùng đã đăng nhập hay chưa
    if (isset($_SESSION['user'])) {
        $userId = $_SESSION['user']['id']; // Lấy ID của người dùng từ session

        // Lưu đơn hàng vào bảng orders với user_id là ID của người dùng
        $sql = "INSERT INTO orders (user_id, fullname, phone, address, total_bill) VALUES ('$userId', '$fullname', '$phone', '$address', $totalPrice)";
        $res = $conn->query($sql);
        $orderId = $conn->insert_id;

        // Lưu thông tin chi tiết đơn hàng vào bảng orders_details
        foreach ($_SESSION['cart'] as $productId => $product) {
            $sql = "SELECT price FROM products WHERE id = $productId";
            $res = $conn->query($sql);
            if ($res->num_rows > 0) {
                $row = $res->fetch_assoc();
                $productPrice = $row['price'];
                $quantity = $product['quantity'];
                $sql = "INSERT INTO orders_detail (order_id, product_id, price, quantity) VALUES ($orderId, $productId, $productPrice, $quantity)";
                $res = $conn->query($sql);
            }
        }
    } else {
        // Lưu đơn hàng vào bảng orders với user_id là NULL (không đăng nhập)
        $sql = "INSERT INTO orders (fullname, phone, address, total_bill) VALUES ('$fullname', '$phone', '$address', $totalPrice)";
        $res = $conn->query($sql);
        $orderId = $conn->insert_id;

        // Lưu thông tin chi tiết đơn hàng vào bảng orders_details
        foreach ($_SESSION['cart'] as $productId => $product) {
            $sql = "SELECT price FROM products WHERE id = $productId";
            $res = $conn->query($sql);
            if ($res->num_rows > 0) {
                $row = $res->fetch_assoc();
                $productPrice = $row['price'];
                $quantity = $product['quantity'];
                $sql = "INSERT INTO orders_detail (order_id, product_id, price, quantity) VALUES ($orderId, $productId, $productPrice, $quantity)";
                $res = $conn->query($sql);
            }
        }
    }

    // Xóa giỏ hàng và tổng giá trị khỏi session
    unset($_SESSION['cart']);
    echo '<script type="text/javascript">';
    echo 'alert("Thank you for choosing us!");';
    echo 'window.location.href = "index.php";';
    echo '</script>';
    exit();
}
?>

<body>
    <div id="content-wrap">
        <section id="content-app">
            <h1>Thanh toán</h1>
            <div class="cart-summary">
                <h2>Thông tin giỏ hàng:</h2>
                <?php
                // Kiểm tra xem giỏ hàng có sản phẩm hay không
                if (!empty($_SESSION['cart'])) {
                    ?>
                    <table class="shadow-sm mt-5">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $totalPrice = 0;
                            foreach ($_SESSION['cart'] as $productId => $product) {
                                $sql = "SELECT name, price FROM products WHERE id = $productId";
                                $res = $conn->query($sql);
                                if ($res->num_rows > 0) {
                                    $row = $res->fetch_assoc();
                                    $productName = $row['name'];
                                    $productPrice = $row['price'];
                                }
                                // Lấy thông tin sản phẩm từ cơ sở dữ liệu hoặc nguồn dữ liệu khác
                                // Tính thành tiền cho sản phẩm
                                $subtotal = $product['quantity'] * $productPrice;
                                $totalPrice += $subtotal;
                                ?>
                                <tr>
                                    <td>
                                        <?php echo $productName; ?>
                                    </td>
                                    <td>$
                                        <span id="product-price-<?php echo $productId; ?>">
                                            <?php echo $productPrice; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span>
                                            <?php echo $product['quantity'] ?>
                                        </span>
                                    </td>
                                    <td>$
                                        <span id="subtotal-<?php echo $productId; ?>" class="subtotal">
                                            <?php echo $subtotal; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>

                    <p>Tổng giá trị: $
                        <span id="total-price">
                            <?php echo $totalPrice; ?>
                        </span>
                    </p>
                    <?php
                } else {
                    echo "<p>Giỏ hàng của bạn đang trống.</p>";
                }
                ?>
            </div>

            <hr>

            <h2>Thông tin thanh toán:</h2>
            <form action="checkout.php" method="post">
                <label for="fullname">Họ và tên:</label>
                <input type="text" id="fullname" name="fullname"
                    value="<?php echo isset($fullname) ? $fullname : ''; ?>" required><br>

                <label for="phone">Số điện thoại:</label>
                <input type="tel" id="phone" name="phone" value="<?php echo isset($phone) ? $phone : ''; ?>"
                    required><br>

                <label for="address">Địa chỉ:</label>
                <input type="text" id="address" name="address" required><br>

                <button type="submit" class="btn btn-primary">Checkout</button>
            </form>
        </section>
        <?php require_once './layout/footer.php'; ?>
    </div>
</body>

</html>