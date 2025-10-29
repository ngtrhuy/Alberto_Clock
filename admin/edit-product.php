<?php
require_once '../utils.php';
require_once '../config.php';
require_once '../connect.php';
require_once './check_login.php';

try {
    $sql = 'SELECT * FROM categories';
    $res = $conn->query($sql);
    if ($res) {
        $category_arr = $res->fetch_all(MYSQLI_ASSOC);
    } else {
        die('Get data from table categories failed');
    }
} catch (\Exception $e) {
    die('Retrieving data from database failed: ' . $e->getMessage());
}
if (isset($_GET['id'])) {
    $id_product = intval($_GET['id']);
    try {
        $sql = 'SELECT * FROM products WHERE id = ?';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $id_product);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows === 1) {
            $data_product = $res->fetch_assoc();
        } else {
            $errors[] = 'id of product does not exist';
        }
    } catch (\Exception $e) {
        die('Get data from table product failed' . $e->getMessage());
    }
}
if (isset($_POST['edit-prod'])) {
    $prod_id = sanitize($_POST['id']);
    $prod_id = intval($prod_id);
    $prod_name = sanitize($_POST['name']);
    $prod_cate = sanitize($_POST['cate']);
    $prod_cate = intval($prod_cate);
    $prod_price = sanitize($_POST['price']);
    $prod_price = floatval($prod_price);
    $prod_description = sanitize($_POST['description']);
    $prod_image = $prod_image_old;
    if ($_FILES['img']['error'] === UPLOAD_ERR_OK) {
        $prod_image = sanitize($_FILES['img']['name']);
        $prod_image_extension = pathinfo($prod_image, PATHINFO_EXTENSION);
        $prod_image_tmp_name = sanitize($_FILES['img']['tmp_name']);
        $prod_image_folder = '../assets/img/products/' . $prod_image;
        $conn->real_escape_string($prod_image);
    }
    $conn->real_escape_string($prod_name);
    $conn->real_escape_string($prod_cate);
    $conn->real_escape_string($prod_price);
    $conn->real_escape_string($prod_description);
    if (strlen($prod_name) < 5 || strlen($prod_name) > 200) {
        $errors[] = 'Category name must be more than 5 characters and less than 200 characters';
    } elseif (empty($prod_price)) {
        $errors[] = 'Product price is not in the correct format';
    } elseif (!empty($prod_description)) {
        if (strlen($prod_description) < 5 || strlen($prod_description) > 800) {
            $errors[] = 'Product description must be more than 5 characters and less than 800 characters';
        }
    } elseif ($_FILES['img']['error'] === UPLOAD_ERR_OK) {
        if (!($prod_image_extension === 'jpg' || $prod_image_extension === 'jpeg' || $prod_image_extension === 'png')) {
            $errors[] = 'The product image does not have the correct extension';
        }
    }
    if (empty($error)) {
        try {
            $conn->begin_transaction();
            $sql = 'SELECT * FROM products WHERE id = ?';
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('i', $prod_id);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->num_rows === 1) {
                $sql = 'UPDATE products SET name = ?,category_id = ? , price = ?, description = ?';
                if (isset($prod_image)) {
                    $sql .= ', image_path = ?';
                }
                $sql .= ' WHERE id = ?';

                $stmt = $conn->prepare($sql);
                if (isset($prod_image)) {
                    $stmt->bind_param('siissi', $prod_name, $prod_cate, $prod_price, $prod_description, $prod_image, $prod_id);
                } else {
                    $stmt->bind_param('siisi', $prod_name, $prod_cate, $prod_price, $prod_description, $prod_id);
                }
                $res = $stmt->execute();
                if ($res) {
                    if ($_FILES['img']['error'] === UPLOAD_ERR_OK) {
                        $file_del_path = '../assets/img/products/' . $prod_image_old;
                        if (file_exists($file_del_path)) {
                            unlink($file_del_path);
                            move_uploaded_file($prod_image_tmp_name, $prod_image_folder);
                            if (file_exists($prod_image_folder)) {
                                $conn->commit();
                                header('location: ./products.php');
                            } else {
                                $conn->rollback();
                                $error = 'Editing product failed';
                            }
                        }
                    } else {
                        $conn->commit();
                        header('location: ./products.php');
                    }
                } else {
                    $conn->rollback();
                    $error = 'Editing product failed';
                }
            } else {
                $error = 'Id of product does not exist';
            }
        } catch (\Exception $e) {
            $conn->rollback();
            die('Editing product failed: ' . $e->getMessage());
        }
    }
}
require_once './layout/header.php';
?>
<div class="bg-light admin__main">
    <div class="container">
        <?php
        if (!empty($errors)) {
            echo '<ul class="list-unstyled alert alert-danger px-4 fw-500">';
            foreach ($errors as $error) {
                echo "<li>$error</li>";
            }
            echo '</ul>';
        }
        if (!empty($successfully)):
            ?>
            <p class="alert alert-success fw-500">
                <?= $successfully ?>
            </p>
            <?php
        endif;
        ?>
        <form class="p-4 rounded bg-white form" method="post"
            enctype="multipart/form-data">
            <div class="d-flex align-items-center justify-content-between">
                <h3>
                    Edit product
                </h3>
                <a href="./products.php" class="btn btn-danger lh-100">Back</a>
            </div>
            <?php
            if (isset($data_product)):
                ?>
                <input type="text" name="id" hidden value="<?= $data_product['id'] ?>">
                <?php
            endif;
            ?>
            <label class="form__label" for="product-name">Name</label>
            <input type="text" name="name" id="product-name" class="form-control mb-3 form__inp"
                placeholder="product name" value="<?= (isset($data_product)) ? $data_product['name'] : '' ?>"
                minlength="5" maxlength="200" required>
            <label class="form__label" for="product-category">Category</label>
            <select name="cate" id="product-category" class="form-control mb-3 form__inp">
                <option value="" disabled>Select category</option>
                <?php
                foreach ($category_arr as $cate):
                    ?>
                    <option value="<?= $cate['id'] ?>" <?= $selected = (isset($data_product)) ? ($data_product['category_id'] == $cate['id'] ? 'selected' : '') : '' ?>><?= ucwords($cate['name']) ?>
                    </option>
                    <?php
                endforeach;
                ?>
            </select>
            <label class="form__label" for="product-price">Price</label>
            <input type="number" step="0.01" name="price" id="product-price" class="form-control mb-3 form__inp"
                placeholder="product price" value="<?= (isset($data_product)) ? $data_product['price'] : '' ?>">
            <label class="form__label" for="product-description">Desciption</label>
            <textarea name="description" rows="3" id="product-description"
                class="form-control mb-3 form__textarea"><?= (isset($data_product)) ? $data_product['description'] : '' ?></textarea>
            <label class="form__label" for="file-prod-img">Image</label>
            <?php
            if (isset($data_product)):
                ?>
                <img src="../assets/img/products/<?= $data_product['image_path'] ?>" alt="product" class="my-1 admin__old-image">
                <input type="text" name="img-old" hidden value="<?= $data_product['image_path'] ?>">
                <?php
            endif;
            ?>
            <input type="file" accept="image/png, image/jpeg, image/jpg" name="img" id="file-prod-img"
                class="form-control mb-3 form__inp">
            <input type="submit" class="btn btn-dark w-100 form__btn" name="edit-prod" value="Edit product">
        </form>
    </div>
</div>
<?php
require_once './layout/footer.php';
?>