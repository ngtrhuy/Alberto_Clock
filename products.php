<?php
session_start();
require_once './utils.php';
require_once './config.php';
require_once './connect.php';
$category_selected = isset($_GET['category']);
$cartProducts = array();
$search_query = '';
$search_keyword = '';
if (isset($_GET['search'])) {
    $search_keyword = sanitize($_GET['search']);
    $search_keyword = $conn->real_escape_string($search_keyword);
    $search_query = "AND name LIKE '%$search_keyword%'";
}
if (isset($_GET['category'])) {
    $category_id = sanitize($_GET['category']);
    $category_id = $conn->real_escape_string($category_id);
    try {
        $sql = 'SELECT * FROM categories WHERE id = ?';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $category_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows === 1) {
            $category_data = $res->fetch_assoc();
        } else {
            $error = 'Invalid category';
        }
    } catch (\Exception $e) {
        die('Error getting data from database: ' . $e->getMessage());
    }
} else {
    $category_data = array('name' => 'Our Products');
}

$sql = "SELECT COUNT(id) as qty_products FROM products WHERE 1 $search_query";
if ($category_selected) {
    $sql .= " AND category_id = $category_id";
}

$res = $conn->query($sql);
$row = $res->fetch_assoc();
$number_of_result = $row['qty_products'];
$results_per_page = 8;
$number_of_page = ceil($number_of_result / $results_per_page);
$page = isset($_GET['page']) ? intval(sanitize($_GET['page'])) : 1;
$page_first_result = ($page - 1) * $results_per_page;

if (isset($_GET['category'])) {
    $sql = "SELECT products.id, products.name, products.price, products.description, products.image_path FROM products WHERE category_id = ? $search_query LIMIT ?, ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iii', $category_id, $page_first_result, $results_per_page);
} else {
    $sql = "SELECT products.id, products.name, products.price, products.description, products.image_path FROM products WHERE 1 $search_query LIMIT ?, ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $page_first_result, $results_per_page);
}

$stmt->execute();
$res = $stmt->get_result();
$products_data = $res->fetch_all(MYSQLI_ASSOC);

if (count($products_data) === 0) {
    $error = 'No products';
}

require_once './layout/header.php';
?>
<div id="content-wrap">
    <?php
    if (!isset($error)):
        ?>
        <section id="content-app" class="py-4">
            <div class="products">
                <div class="container">
                    <div class="d-none d-lg-block col-lg-5 mb-3" style="margin: auto;">
                        <form action="products.php" method="get">
                            <div class="d-flex shadow-sm search-wrap p-1">
                                <input type="text" name="search" placeholder="Search products" id="header-search"
                                    class="ms-3 my-1 p-0">
                                <?php if ($category_selected): ?>
                                    <input type="hidden" name="category" value="<?= $category_id ?>" />
                                <?php endif; ?>
                                <div class="px-3 py-2 search-button">
                                    <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <h4 class="products-cate">
                        <?php echo $category_data['name']; ?>
                    </h4>
                    <ul class="list-unstyled row mb-3 products__lst">
                        <?php
                        foreach ($products_data as $product):
                            ?>
                            <li class="col-12 col-md-6 col-xxl-3">
                                <div id="product-<?= $product['id'] ?>" class="product-wrap" data-id="<?= $product['id'] ?>">
                                    <div class="products-img" data-img="<?= $product['image_path'] ?>"
                                        data-id="<?= $product['id'] ?>"></div>
                                    <div class="products-body">
                                        <p class="products-name" data-id="<?= $product['id'] ?>">
                                            <?= $product['name'] ?>
                                        </p>
                                        <?php
                                        if (strlen($product['description']) !== 0):
                                            ?>
                                            <p class="text-justify products-desc">
                                                <?= $product['description'] ?>
                                            </p>
                                            <p class="products-price">$
                                                <?= $product['price'] ?>
                                            </p>
                                            <?php
                                        else:
                                            ?>
                                            <p class="products__item-price">$
                                                <?= $product['price'] ?>
                                            </p>
                                            <p class="text-justify products__item-desc">
                                                <?= $product['description'] ?>
                                            </p>
                                            <?php
                                        endif;
                                        ?>
                                        <div class="row btns-primary">
                                            <div class="col-12 col-md-6">
                                                <button class="w-100 btn btn-dark btn-cart">Add to cart</button>
                                            </div>
                                            <div class="mt-2 mt-md-0 col-12 col-md-6">
                                                <button class="w-100 btn btn-dark buy-btn">Buy</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <?php
                        endforeach;
                        ?>
                    </ul>
                    <?php
                    if ($number_of_page > 1 && $category_selected):
                        ?>
                        <nav aria-label="Page navigation example" class="mt-3">
                            <ul class="pagination justify-content-center">
                                <li class="page-item">
                                    <a class="page-link"
                                        href="?search=<?= $search_keyword ?>&category=<?= $category_data['id'] ?>&page=<?= ($page - 1) < 1 ? $number_of_page : $page - 1 ?>"
                                        aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                <?php
                                for ($i = 0; $i < $number_of_page; $i++):
                                    ?>
                                    <li class="page-item"><a class="page-link<?= (($i + 1) == $page) ? ' active' : '' ?>"
                                            href="?search=<?= $search_keyword ?>&category=<?= $category_data['id'] ?>&page=<?= $i + 1 ?>"><?= $i + 1 ?></a></li>
                                    <?php
                                endfor;
                                ?>
                                <li class="page-item">
                                    <a class="page-link"
                                        href="?search=<?= $search_keyword ?>&category=<?= $category_data['id'] ?>&page=<?= ($page + 1) > $number_of_page ? 1 : $page + 1 ?>"
                                        aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                        <?php
                    elseif ($number_of_page > 1 && !$category_selected):
                        ?>
                        <nav aria-label="Page navigation example" class="mt-3">
                            <ul class="pagination justify-content-center">
                                <li class="page-item">
                                    <a class="page-link"
                                        href="?search=<?= $search_keyword ?>&page=<?= ($page - 1) < 1 ? $number_of_page : $page - 1 ?>"
                                        aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                <?php
                                for ($i = 0; $i < $number_of_page; $i++):
                                    ?>
                                    <li class="page-item"><a class="page-link<?= (($i + 1) == $page) ? ' active' : '' ?>"
                                            href="?search=<?= $search_keyword ?>&page=<?= $i + 1 ?>"><?= $i + 1 ?></a></li>
                                    <?php
                                endfor;
                                ?>
                                <li class="page-item">
                                    <a class="page-link"
                                        href="?search=<?= $search_keyword ?>&page=<?= ($page + 1) > $number_of_page ? 1 : $page + 1 ?>"
                                        aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                        <?php
                    endif
                    ?>
                </div>
            </div>
        </section>
        <?php
    else:
        ?>
        <div class="container py-4">
            <div class="alert alert-danger mb-0">
                <?= $error ?>
            </div>
        </div>
        <?php
    endif;
    ?>
    <?php
    require_once './layout/footer.php';
    ?>
</div>