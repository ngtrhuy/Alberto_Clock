<?php
require_once '../utils.php';
require_once '../config.php';
require_once '../connect.php';
require_once './check_login.php';

if (isset($_POST['add-brand'])) {
    $brand_name = sanitize($_POST['name']);
    $brand_image = (isset($_FILES['img'])) ? sanitize($_FILES['img']['name']) : '';
    $brand_image_extension = pathinfo($brand_image, PATHINFO_EXTENSION);
    $brand_image_tmp_name = (isset($_FILES['img'])) ? sanitize($_FILES['img']['tmp_name']) : '';
    $conn->real_escape_string($brand_name);
    $conn->real_escape_string($brand_image);
    $brand_image_folder = '../assets/img/brands/' . $brand_image;
    if (strlen($brand_name) < 4 || strlen($brand_name) > 100) {
        $error = 'Brand name must be more than 4 characters and less than 100 characters';
    } elseif ($brand_image_extension === '' || !($brand_image_extension === 'jpg' || $brand_image_extension === 'jpeg' || $brand_image_extension === 'png')) {
        $error = 'The brand image does not have the correct extension';
    }
    if (!isset($error)) {
        try {
            $conn->begin_transaction();
            $sql = 'SELECT * FROM brands WHERE name = ?';
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('s', $brand_name);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->num_rows === 0) {
                $sql = 'INSERT INTO brands(name, image_path) VALUES (?, ?)';
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('ss', $brand_name, $brand_image);
                $res = $stmt->execute();
                if ($res) {
                    move_uploaded_file($brand_image_tmp_name, $brand_image_folder);
                    $successfully = 'New brand added successfully';
                    $conn->commit();
                } else {
                    $error = 'Could not add the brand';
                    $conn->rollback();
                }
            } else {
                $error = 'Brand name already exists';
            }
        } catch (\Exception $e) {
            $conn->rollback();
            die('Could not add the brand: ' . $e->getMessage());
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
                    Add Brand
                </h3>
                <a href="./brands.php" class="btn btn-danger lh-100">Back</a>
            </div>
            <label class="form__label" for="brand-name">Name</label>
            <input type="text" name="name" id="brand-name" class="form-control mb-3 form__inp" placeholder="brand name"
                minlength="4" maxlength="100" required>
            <label class="form__label" for="file-brand-img">Image</label>
            <input type="file" accept="image/png, image/jpeg, image/jpg" name="img" id="file-brand-img"
                class="form-control mb-3 form__inp">
            <label class="form__label" for="preview-image">Image Preview</label>
            <img id="preview-image" name="preview-image" src="#" alt="Preview Image"
                style="display: none; max-width: 200px; margin-top: 10px;">
            <input type="submit" class="btn btn-dark w-100 form__btn" name="add-brand" value="Add brand">
        </form>
    </div>
</div>
<?php
require_once './layout/footer.php';
?>
<script>
    document.getElementById('file-brand-img').addEventListener('change', function (e) {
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