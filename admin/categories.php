<?php
require_once '../utils.php';
require_once '../config.php';
require_once '../connect.php';
require_once './check_login.php';

try {
    $sql = 'SELECT * FROM categories';
    $res = $conn->query($sql);
    if ($res) {
        $cate_data = $res->fetch_all(MYSQLI_ASSOC);
    } else {
        die('Error get data from menu');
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
                    <a href="./product_feedback.php" class="p-2 rounded admin__nav-item-link">Product Feedback</a>
                </li>
                <li class="mb-1 admin__nav-item">
                    <a href="./franchising.php" class="p-2 rounded admin__nav-item-link">Franchising</a>
                </li>
                <li class="mb-1 admin__nav-item">
                    <a href="./categories.php"
                        class="p-2 rounded admin__nav-item-link admin__nav-item-link--active">Categories</a>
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
    <div class=" admin__views">
        <div class="row admin__view-page">
            <div class="col-md-12 mt-4">
                <div class="p-3 bg-white rounded">
                    <div class="d-flex align-items-center justify-content-between">
                        <h3>Category List</h3>
                        <div>
                            <a href="./add-cate.php" class="btn btn-primary">Add category</a>
                        </div>
                    </div>
                    <table class="table table-responsive">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Functions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($cate_data as $cate) {
                                echo "<tr>";
                                echo "<td>" . $cate['id'] . "</td>";
                                echo "<td>" . $cate['name'] . "</td>";
                                echo '<td><a class="btn btn-warning me-2" href="./edit-cate.php?id=' . $cate['id'] . '">Edit</a>  <a onclick="deletecate(event, ' . $cate['id'] . ')" class="btn btn-danger">Delete</a></td>';
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
require_once './layout/footer.php'
    ?>
        ?>
<script>
    function deletecate(event, cateID) {
        event.preventDefault();
        if (confirm('Bạn có muốn xóa sản phẩm này không?')) {
            window.location.href = './delete-cate.php?id=' + cateID;
        }
    }
</script>