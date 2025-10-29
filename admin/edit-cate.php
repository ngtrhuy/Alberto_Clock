<?php
require_once '../utils.php';
require_once '../config.php';
require_once '../connect.php';
require_once './check_login.php';

if (isset($_GET['id'])) {
    $cate_id = intval($_GET['id']);
    try {
        $sql = 'SELECT * FROM categories WHERE id = ?';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $cate_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows === 1) {
            $cate_data = $res->fetch_assoc();
        } else {
            $error = 'id of menu does not exist';
        }
    } catch (\Exception $e) {
        die('Get data from table menu failed' . $e->getMessage());
    }
}
if (isset($_POST['edit-cate'])) {
    $cate_id = sanitize($_POST['id']);
    $cate_id = intval($cate_id);
    $cate_name = sanitize($_POST['name']);
    $conn->real_escape_string($cate_name);
    if (strlen($cate_name) < 4 || strlen($cate_name) > 200) {
        $error = 'Category name must be more than 4 characters and less than 200 characters';
    }
    if (empty($error)) {
        try {
            $conn->begin_transaction();
            $sql = 'SELECT * FROM categories WHERE id = ?';
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('i', $cate_id);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->num_rows === 1) {
                $sql = 'UPDATE categories SET name = ?';
                $sql .= ' WHERE id = ?';
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('si', $cate_name, $cate_id);
                $res = $stmt->execute();
                if ($res) {
                    $conn->commit();
                    header('location: ./categories.php');
                } else {
                    $conn->rollback();
                    $error = 'Editing category failed';
                }
            } else {
                $error = 'Id of category does not exist';
            }
        } catch (\Exception $e) {
            $conn->rollback();
            die('Editing category failed: ' . $e->getMessage());
        }
    }
}
require_once './layout/header.php';
?>
<div class="bg-light admin__main">
    <div class="container">
        <?php
        if (isset($error)):
            ?>
            <p class="alert alert-danger fw-500">
                <?= $error ?>
            </p>
            <?php
        endif;
        if (isset($successfully)):
            ?>
            <p class="alert alert-success fw-500">
                <?= $successfully ?>
            </p>
            <?php
        endif;
        ?>
        <form class="p-4 rounded bg-white form" method="post" enctype="multipart/form-data">
            <div class="d-flex align-items-center justify-content-between">
                <h3>
                    Edit Category
                </h3>
                <a href="./categories.php" class="btn btn-danger lh-100">Back</a>
            </div>
            <?php
            if (isset($cate_data)):
                ?>
                <input type="text" name="id" hidden value="<?= $cate_data['id'] ?>">
                <?php
            endif;
            ?>
            <label class="form__label" for="cate-name">Name</label>
            <input type="text" name="name" id="cate-name" class="form-control mb-3 form__inp" placeholder="Category name"
                value="<?= (isset($cate_data)) ? $cate_data['name'] : '' ?>" minlength="4" maxlength="100" required>
            <input type="submit" class="btn btn-dark w-100 form__btn" name="edit-cate" value="Edit Category">
        </form>
    </div>
</div>
<?php
require_once './layout/footer.php';
?>