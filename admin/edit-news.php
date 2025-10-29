<?php
require_once '../utils.php';
require_once '../config.php';
require_once '../connect.php';
require_once './check_login.php';

if (isset($_GET['id'])) {
    $new_id = intval($_GET['id']);
    try {
        $sql = 'SELECT * FROM news WHERE id = ?';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $new_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows === 1) {
            $new_data = $res->fetch_assoc();
        } else {
            $error = 'id of new does not exist';
        }
    } catch (\Exception $e) {
        die('Get data from table new failed' . $e->getMessage());
    }
}
if (isset($_POST['edit-new'])) {
    $new_id = sanitize($_POST['id']);
    $new_id = intval($new_id);
    $new_name = sanitize($_POST['name']);
    $new_description = sanitize($_POST['description']);
    $new_url = 'new_detail.php';
    $new_image = $new_image_old;
    if ($_FILES['img']['error'] === UPLOAD_ERR_OK) {
        $new_image = sanitize($_FILES['img']['name']);
        $new_image_extension = pathinfo($new_image, PATHINFO_EXTENSION);
        $new_image_tmp_name = sanitize($_FILES['img']['tmp_name']);
        $new_image_folder = '../assets/img/news/' . $new_image;
        $new_image = $conn->real_escape_string($new_image);
    }
    $conn->real_escape_string($new_name);
    if (strlen($new_name) < 4 || strlen($new_name) > 200) {
        $error = 'Category name must be more than 4 characters and less than 200 characters';
    } elseif (isset($new_image)) {
        if (!($new_image_extension === 'jpg' || $new_image_extension === 'jpeg' || $new_image_extension === 'png')) {
            $error = 'The new image does not have the correct extension';
        }
    }
    if (empty($error)) {
        try {
            $conn->begin_transaction();
            $sql = 'SELECT * FROM news WHERE id = ?';
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('i', $new_id);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->num_rows === 1) {
                $sql = 'UPDATE news SET name = ?, description = ?,url = ?';
                if (isset($new_image)) {
                    $sql .= ', image = ?';
                }
                $sql .= ' WHERE id = ?';

                $stmt = $conn->prepare($sql);
                if (isset($new_image)) {
                    $stmt->bind_param('ssssi', $new_name, $new_description, $new_url, $new_image, $new_id);
                } else {
                    $stmt->bind_param('sssi', $new_name,$new_description, $new_url, $new_id);
                }
                $res = $stmt->execute();
                if ($res) {
                    if ($_FILES['img']['error'] === UPLOAD_ERR_OK) {
                        $file_del_path = '../assets/img/news/' . $new_image_old;
                        if (file_exists($file_del_path)) {
                            unlink($file_del_path);
                            move_uploaded_file($new_image_tmp_name, $new_image_folder);
                            if (file_exists($new_image_folder)) {
                                $conn->commit();
                                header('location: ./news.php');
                            } else {
                                $conn->rollback();
                                $error = 'Editing new failed';
                            }
                        }
                    } else {
                        $conn->commit();
                        header('location: ./news.php');
                    }
                } else {
                    $conn->rollback();
                    $error = 'Editing new failed';
                }
            } else {
                $error = 'Id of new does not exist';
            }
        } catch (\Exception $e) {
            $conn->rollback();
            die('Editing new failed: ' . $e->getMessage());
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
                    Edit News
                </h3>
                <a href="./news.php" class="btn btn-danger lh-100">Back</a>
            </div>
            <?php
            if (isset($new_data)):
                ?>
                <input type="text" name="id" hidden value="<?= $new_data['id'] ?>">
                <?php
            endif;
            ?>
            <label class="form__label" for="new-name">Name</label>
            <input type="text" name="name" id="new-name" class="form-control mb-3 form__inp" placeholder="new name"
                value="<?= (isset($new_data)) ? $new_data['name'] : '' ?>" minlength="4" maxlength="100" required>
            <label class="form__label" for="new-description">description</label>
            <textarea type="text" name="description" id="new-description" class="form-control mb-3 form__inp"
                placeholder="new description" value=""
                required><?= (isset($new_data)) ? $new_data['description'] : '' ?></textarea>
            <label class="form__label" for="file-new-img">Image</label>
            <?php
            if (isset($new_data)):
                ?>
                <img src="../assets/img/news/<?= $new_data['image'] ?>" alt="new" class="my-1 admin__old-image">
                <input type="text" name="img-old" hidden value="<?= $new_data['image'] ?>">
                <?php
            endif;
            ?>
            <input type="file" accept="image/png, image/jpeg, image/jpg" name="img" id="file-new-img"
                class="form-control mb-3 form__inp">
            <label class="form__label" for="preview-image">New Image Preview</label>
            <img id="preview-image" name="preview-image" src="#" alt="Preview Image"
                style="display: none; max-width: 200px; margin-top: 10px;">
            <input type="submit" class="btn btn-dark w-100 form__btn" name="edit-new" value="Edit new">
        </form>
    </div>
</div>
<?php
require_once './layout/footer.php';
?>
<script>
    document.getElementById('file-new-img').addEventListener('change', function (e) {
        var file = e.target.files[0];
        var reader = new FileReader();

        reader.onload = function (e) {
            var imagePreview = document.getElementById('preview-image');
            imagePreview.src = e.target.result;
            imagePreview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });
</script>