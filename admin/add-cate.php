<?php
require_once '../utils.php';
require_once '../config.php';
require_once '../connect.php';
require_once './check_login.php';
if (isset($_POST['add-cate'])) {
    $name_cate = sanitize($_POST['name']);
    $name_cate = strtolower($name_cate);
    $name_cate = $conn->real_escape_string($name_cate);
    if (strlen($name_cate) < 3 || strlen($name_cate) > 50) {
        $errors[] = 'Category must be greater than 3 characters and less than 50 characters';
    }
    if (empty($errors)) {
        try {
            $sql = 'SELECT * FROM categories WHERE name = ?';
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('s', $name_cate);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->num_rows === 0) {
                $sql = 'INSERT INTO categories (name) VALUE (?)';
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('s', $name_cate);
                $res = $stmt->execute();
                if ($res) {
                    $successfully = 'Added category successfully';
                } else {
                    $errors[] = 'adding category failed';
                }
            } else {
                $errors[] = 'Category name already exists';
            }
        } catch (\Exception $e) {
            die('adding category failed ' . $e->getMessage());
        }
    }
}
require_once './layout/header.php';
?>
<div class="bg-light admin__main">
    <div class="container">
        <?php
        if (!empty($errors)) {
            echo '<ul class="list-unstyled alert alert-danger px-2 fw-500">';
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
        <div class="p-4 rounded bg-white overflow-hidden">
            <form class="admin__form" method="post">
                <div class="d-flex justify-content-between">
                    <h3>
                        Add a new category
                    </h3>
                    <div>
                    <a href="./categories.php" class="btn btn-danger lh-100">Back</a>
                    </div>
                </div>
                <label class="form__label" for="cate-name">Name</label>
                <input type="text" name="name" id="cate-name" class="form-control mb-3" placeholder="category name"
                     minlength="3" maxlength="50" require>
                <input type="submit" class="btn btn-dark w-100 form__btn"
                    name="add-cate"
                    value="Add category">
            </form>
        </div>
    </div>
</div>
<?php
require_once './layout/footer.php';
?>