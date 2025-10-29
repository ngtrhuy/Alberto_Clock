<?php
require_once '../utils.php';
require_once '../config.php';
require_once '../connect.php';
require_once './check_login.php';

try {
    $sql = 'SELECT COUNT(id) as qty_new FROM product_feedback';
    $res = $conn->query($sql);
    if ($res) {
        $row = $res->fetch_assoc();
        $number_of_result = $row['qty_new'];
        $results_per_page = 5;
        $number_of_page = ceil($number_of_result / $results_per_page);
        $page = 1;
        if (isset($_GET['page'])) {
            $page = intval(sanitize($_GET['page']));
        }
        $page_first_result = ($page - 1) * $results_per_page;
        // get new
        $sql = 'SELECT product_feedback.id, product_feedback.rating, product_feedback.created_at, product_feedback.comments, users.email as email , products.name as product_name FROM product_feedback JOIN users on product_feedback.user_id = users.id JOIN products ON product_feedback.product_id = products.id LIMIT ?, ?';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $page_first_result, $results_per_page);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows > 0) {
            $feedback_data = $res->fetch_all(MYSQLI_ASSOC);
        } else {
            die('Get data from table product_feedback failed');
        }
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
                    <a href="./orders.php" class="p-2 rounded admin__nav-item-link">Order</a>
                </li>
                <li class="mb-1 admin__nav-item">
                    <a href="./menu.php" class="p-2 rounded admin__nav-item-link">Menu</a>
                </li>
                <li class="mb-1 admin__nav-item">
                    <a href="./feedback.php" class="p-2 rounded admin__nav-item-link ">Feedback</a>
                </li>
                <li class="mb-1 admin__nav-item">
                    <a href="./product_feedback.php" class="p-2 rounded admin__nav-item-link admin__nav-item-link--active ">Product Feedback</a>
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
                    <a href="./news.php" class="p-2 rounded admin__nav-item-link ">News</a>
                </li>
            </ul>
        </div>
    </div>
    <div class=" admin__views">
        <div class="row admin__view-page">
            <div class="col-md-12 mt-4">
                <div class="p-3 bg-white rounded">
                    <div class="d-flex align-items-center justify-content-between">
                        <h3>Product Feedback List</h3>
                    </div>
                    <table class="table table-responsive">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Email</th>
                                <th>Product Name</th>
                                <th>Rating</th>
                                <th>Message</th>
                                <th>Created At</th>
                                <th>Functions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($feedback_data as $data) {
                                echo "<tr>";
                                echo "<td>" . $data['id'] . "</td>";
                                echo "<td>" . $data['email'] . "</td>";
                                echo "<td>" . $data['product_name'] . "</td>";
                                echo "<td>" . $data['rating'] . '/5' . "</td>";
                                echo "<td>" . htmlspecialchars_decode($data['comments']) . "</td>";
                                echo "<td>" . $data['created_at'] . "</td>";
                                echo '<td><a onclick="deletefeedback(event, ' . $data['id'] . ')" class="btn btn-danger">Delete</a></td>';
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
    function deletefeedback(event, feedbackID) {
        event.preventDefault();
        if (confirm('Bạn có muốn xóa sản phẩm này không?')) {
            window.location.href = './delete-feedback.php?id=' + feedbackID;
        }
    }
</script>