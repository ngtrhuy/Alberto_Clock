<?php
require_once '../utils.php';
require_once '../config.php';
require_once '../connect.php';
require_once './check_login.php';

if (isset($_GET['id'])) {
    $menu_id = intval($_GET['id']);
    try {
        $sql = 'SELECT * FROM menu WHERE id = ?';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $menu_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows === 1) {
            $menu_data = $res->fetch_assoc();
        } else {
            $error = 'id of menu does not exist';
        }
    } catch (\Exception $e) {
        die('Get data from table menu failed' . $e->getMessage());
    }
}
if (isset($_POST['edit-menu'])) {
    $menu_id = sanitize($_POST['id']);
    $menu_id = intval($menu_id);
    $menu_name = sanitize($_POST['name']);
    $menu_url = sanitize($_POST['url']);
    $conn->real_escape_string($menu_url);
    $conn->real_escape_string($menu_name);
    if (strlen($menu_name) < 4 || strlen($menu_name) > 200) {
        $error = 'Category name must be more than 4 characters and less than 200 characters';
    }
    if (empty($error)) {
        try {
            $conn->begin_transaction();
            $sql = 'SELECT * FROM menu WHERE id = ?';
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('i', $menu_id);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->num_rows === 1) {
                $sql = 'UPDATE menu SET name = ?, url = ?';
                $sql .= ' WHERE id = ?';
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('ssi', $menu_name,$menu_url, $menu_id);
                $res = $stmt->execute();
                if ($res) {
                    $conn->commit();
                    header('location: ./menu.php');
                } else {
                    $conn->rollback();
                    $error = 'Editing menu failed';
                }
            } else {
                $error = 'Id of menu does not exist';
            }
        } catch (\Exception $e) {
            $conn->rollback();
            die('Editing menu failed: ' . $e->getMessage());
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
                    Edit Menu
                </h3>
                <a href="./menu.php" class="btn btn-danger lh-100">Back</a>
            </div>
            <?php
            if (isset($menu_data)):
                ?>
                <input type="text" name="id" hidden value="<?= $menu_data['id'] ?>">
                <?php
            endif;
            ?>
            <label class="form__label" for="menu-name">Name</label>
            <input type="text" name="name" id="menu-name" class="form-control mb-3 form__inp" placeholder="Menu name"
                value="<?= (isset($menu_data)) ? $menu_data['name'] : '' ?>" minlength="4" maxlength="100" required>
            <label class="form__label" for="menu-url">Url</label>
            <input type="text" name="url" id="menu-url" class="form-control mb-3 form__inp" placeholder="Menu url"
                value="<?= (isset($menu_data)) ? $menu_data['url'] : '' ?>" minlength="4" maxlength="100" required>
            <input type="submit" class="btn btn-dark w-100 form__btn" name="edit-menu" value="Edit Menu">
        </form>
    </div>
</div>
<?php
require_once './layout/footer.php';
?>