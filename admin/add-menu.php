<?php
require_once '../utils.php';
require_once '../config.php';
require_once '../connect.php';
require_once './check_login.php';

if (isset($_POST['add-menu'])) {
    $menu_name = sanitize($_POST['name']);
    $menu_url = sanitize($_POST['url']);
    $conn->real_escape_string($menu_url);
    $conn->real_escape_string($menu_name);
    if (strlen($menu_name) < 4 || strlen($menu_name) > 100) {
        $error = 'Menu name must be more than 4 characters and less than 100 characters';
    }
    if (!isset($error)) {
        try {
            $conn->begin_transaction();
            $sql = 'SELECT * FROM menu WHERE name = ? AND url = ?';
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ss', $menu_name, $menu_url);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->num_rows === 0) {
                $sql = 'INSERT INTO menu(name,url) VALUES (?,?)';
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('ss', $menu_name,$menu_url);
                $res = $stmt->execute();
                if ($res) {
                    $successfully = 'New Menu added successfully';
                    $conn->commit();
                } else {
                    $error = 'Could not add the brand';
                    $conn->rollback();
                }
            } else {
                $error = 'Menu name already exists';
            }
        } catch (\Exception $e) {
            $conn->rollback();
            die('Could not add Menu: ' . $e->getMessage());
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
                    Add Menu
                </h3>
                <a href="./menu.php" class="btn btn-danger lh-100">Back</a>
            </div>
            <label class="form__label" for="menu-name">Name</label>
            <input type="text" name="name" id="menu-name" class="form-control mb-3 form__inp" placeholder="Menu name"
                minlength="4" maxlength="100" required>
                <label class="form__label" for="menu-url">Url</label>
            <input type="text" name="url" id="menu-url" class="form-control mb-3 form__inp" placeholder="Menu Url"
                minlength="4" maxlength="100" required>
            <input type="submit" class="btn btn-dark w-100 form__btn" name="add-menu" value="Add Menu">
        </form>
    </div>
</div>
<?php
require_once './layout/footer.php';
?>