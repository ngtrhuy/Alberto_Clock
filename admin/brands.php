<?php
require_once '../utils.php';
require_once '../config.php';
require_once '../connect.php';
require_once './check_login.php';

try {
    $sql = 'SELECT * FROM brands';
    $res = $conn->query($sql);
    if ($res) {
        $brands_data = $res->fetch_all(MYSQLI_ASSOC);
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
                    <a href="./brands.php"
                        class="p-2 rounded admin__nav-item-link admin__nav-item-link--active">Brands</a>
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
                        <h3>Brand List</h3>
                        <div>
                            <a href="./add-brands.php" class="btn btn-primary">Add Brand</a>
                        </div>
                    </div>
                    <table class="table table-responsive">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Image</th>
                                <th>Functions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($brands_data as $brand) {
                                echo "<tr>";
                                echo "<td>" . $brand['id'] . "</td>";
                                echo "<td>" . $brand['name'] . "</td>";
                                echo "<td><img class='table-img' src='../assets/img/brands/" . $brand['image_path'] . "'></td>";
                                echo '<td><a class="btn btn-warning me-2" href="./edit-brand.php?id=' . $brand['id'] . '">Edit</a>  <a onclick="deletebrand(event, ' . $brand['id'] . ')" class="btn btn-danger">Delete</a></td>';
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
<script>
    function deletebrand(event, brandID) {
        event.preventDefault();
        if (confirm('Bạn có muốn xóa sản phẩm này không?')) {
            window.location.href = './delete-brands.php?id=' + brandID;
        }
    }
</script>