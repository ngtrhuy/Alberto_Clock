<?php
require_once '../utils.php';
require_once '../config.php';
require_once '../connect.php';
require_once './check_login.php';

try {
    $sql = 'SELECT COUNT(id) as qty_order FROM orders';
    $res = $conn->query($sql);
    if ($res) {
        $row = $res->fetch_assoc();
        $number_of_result = $row['qty_order'];
        $results_per_page = 5;
        $number_of_page = ceil($number_of_result / $results_per_page);
        $page = 1;
        if (isset($_GET['page'])) {
            $page = intval(sanitize($_GET['page']));
        }
        $page_first_result = ($page - 1) * $results_per_page;
        // get categories active
        $sql = 'SELECT * FROM orders LIMIT ?, ?';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $page_first_result, $results_per_page);
        $stmt->execute();
        $res = $stmt->get_result();
        $orders_data = $res->fetch_all(MYSQLI_ASSOC);
    }
} catch (Exception $e) {
    die('Retrieving data from database failed: ' . $e->getMessage());
}
require_once './layout/header.php'
    ?>
<div class="container-fluid px-0">
    <div class="bg-white admin-wraps">
        <div id="admin__nav" class="">
            <div class="d-flex align-items-center mb-3 position-relative admin__nav-info">
                <i class="las la-user"></i>
                <h4 class="ms-2 mb-0 text-capitalize admin__nav-info-name">
                    <?= $admin['name'] ?>
                </h4>
                <a class="btn btn-primary" href="./logout.php">Logout</a>
            </div>
            <ul class="list-unstyled text-capitalize">
                <li class="mb-1 admin__nav-item">
                    <a href="./orders.php"
                        class="p-2 rounded admin__nav-item-link admin__nav-item-link--active">Order</a>
                </li>
                <li class="mb-1 admin__nav-item">
                    <a href="./menu.php" class="p-2 rounded admin__nav-item-link">Menu</a>
                </li>
                <li class="mb-1 admin__nav-item">
                    <a href="./feedback.php" class="p-2 rounded admin__nav-item-link">Feedback</a>
                </li>
                <li class="mb-1 admin__nav-item">
                    <a href="./product_feedback.php" class="p-2 rounded admin__nav-item-link">Product Feedback</a>
                </li>
                <li class="mb-1 admin__nav-item">
                    <a href="./franchising.php" class="p-2 rounded admin__nav-item-link">Franchising</a>
                </li>
                <li class="mb-1 admin__nav-item">
                    <a href="./categories.php" class="p-2 rounded admin__nav-item-link">Categories</a>
                </li>
                <li class="mb-1 admin__nav-item">
                    <a href="./products.php" class="p-2 rounded admin__nav-item-link">Products</a>
                </li>
                <li class="mb-1 admin__nav-item">
                    <a href="./brands.php" class="p-2 rounded admin__nav-item-link">Brands</a>
                </li>
                <li class="mb-1 admin__nav-item">
                    <a href="./news.php" class="p-2 rounded admin__nav-item-link">News</a>
                </li>
            </ul>
        </div>
    </div>
    <div class="admin__views">
        <div class="row admin__view-page">
            <div class="col-md-12 mt-4">
                <div class="p-3 bg-white rounded">
                    <div class="d-flex align-items-center justify-content-between">
                        <h3>Order</h3>
                    </div>
                    <table class="table table-responsive">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Total Bill</th>
                                <th>Address</th>
                                <th>Status</th>
                                <th>Functions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($orders_data as $order) {
                                echo "<tr>";
                                echo "<td>" . $order['id'] . "</td>";
                                echo "<td>" . $order['fullname'] . "</td>";
                                echo "<td>" . $order['total_bill'] . "</td>";
                                echo "<td>" . $order['address'] . "</td>";
                                echo "<td>" . $order['status'] . "</td>";
                                echo '<td><a class="btn btn-warning me-2" href="./order_view.php?id=' . $order['id'] . '">View Order</a>  <a class="btn btn-danger del-order-btn" data-id="' . $order['id'] . '">Delete</a></td>';
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                    <?php
                    if ($number_of_page > 1):
                        ?>
                        <nav aria-label="Page navigation example" class="mt-3">
                            <ul class="pagination justify-content-center">
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= ($page - 1) < 1 ? $number_of_page : $page - 1 ?>"
                                        aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                <?php
                                for ($i = 0; $i < $number_of_page; $i++):
                                    ?>
                                    <li class="page-item"><a
                                            class="page-link<?= (($i + 1) == $page) ? ' border border-light text-white bg-danger' : '' ?>"
                                            href="?page=<?= $i + 1 ?>"><?= $i + 1 ?></a></li>
                                    <?php
                                endfor;
                                ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= ($page + 1) > $number_of_page ? 1 : $page + 1 ?>"
                                        aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                        <?php
                    endif;
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
require_once './layout/footer.php'
    ?>
<script>
    $('.del-order-btn').on('click', function (e) {
        let option = window.confirm('Do you want to delete order ?');
        if (option) {
            window.location.href = `./order_view.php?remove=${$(this).data('id')}`;
        }
    });
</script>