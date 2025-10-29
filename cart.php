<?php
require_once './utils.php';
require_once './config.php';
require_once './connect.php';
require_once './layout/header.php';
?>

<body>
    <div id="content-wrap">
        <section id="content-app">
            <h1>Giỏ hàng</h1>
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
                            <th>Tính Năng</th>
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
                                <td data-product-id="<?php echo $productId; ?>">
                                    <input type="number" min="1" value="<?php echo $product['quantity']; ?>"
                                        class="quantity-input" onchange="updateSubtotal(this)">
                                </td>
                                <td>$
                                    <span id="subtotal-<?php echo $productId; ?>" class="subtotal">
                                        <?php echo $subtotal; ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="remove-btn btn btn-secondary" data-product-id="<?php echo $productId; ?>"
                                        onclick="removeFromCart(this)">Xóa</button>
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
                <button class="btn btn-dark" id="checkout-btn"><a href="checkout.php">Thanh toán</a></button>
                <?php
            } else {
                echo "<p>Giỏ hàng của bạn đang trống.</p>";
            }
            ?>
        </section>
        <?php
        require_once './layout/footer.php';
        ?>
    </div>
</body>

</html>
<script>
    function updateSubtotal(element) {
        var quantity = element.value;
        var productId = element.closest('td').getAttribute('data-product-id');
        var productPrice = parseInt(document.getElementById('product-price-' + productId).innerText);
        var subtotalElement = document.getElementById('subtotal-' + productId);

        var subtotal = quantity * productPrice;
        subtotalElement.innerText = subtotal;

        updateTotalPrice();

        // Gửi yêu cầu cập nhật số lượng sản phẩm lên server
        updateQuantityInSession(productId, quantity);
    }

    function updateTotalPrice() {
        var total = 0;
        var subtotals = document.getElementsByClassName('subtotal');

        for (var i = 0; i < subtotals.length; i++) {
            var subtotal = parseInt(subtotals[i].innerText);
            total += subtotal;
        }

        document.getElementById('total-price').innerText = total;
    }

    function updateQuantityInSession(productId, quantity) {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'update_cart.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function () {
            if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
                // Xử lý phản hồi từ server nếu cần
            }
        };
        xhr.send('productId=' + encodeURIComponent(productId) + '&quantity=' + encodeURIComponent(quantity));
    }
    function removeFromCart(element) {
        var productId = element.getAttribute('data-product-id');
        var tr = element.closest('tr');
        var subtotalElement = document.getElementById('subtotal-' + productId);
        var subtotal = parseFloat(subtotalElement.innerText);

        // Xóa sản phẩm khỏi DOM
        tr.remove();

        // Cập nhật tổng giá trị
        updateTotalPrice();

        // Cập nhật số lượng sản phẩm trong session
        updateQuantityInSession(productId, 0);
    }
</script>