<?php
require_once '../utils.php';
require_once '../config.php';
require_once '../connect.php';
require_once './check_login.php';

if (isset($_POST['add-news'])) {
    $new_name = sanitize($_POST['name']);
    $new_description = sanitize($_POST['description']);
    $new_image = (isset($_FILES['img'])) ? sanitize($_FILES['img']['name']) : '';
    $new_image_extension = pathinfo($new_image, PATHINFO_EXTENSION);
    $new_image_tmp_name = (isset($_FILES['img'])) ? sanitize($_FILES['img']['tmp_name']) : '';
    $conn->real_escape_string($new_name);
    $conn->real_escape_string($new_image);
    $conn->real_escape_string($new_description);
    $new_image_folder = '../assets/img/news/' . $new_image;
    if (strlen($new_name) < 4 || strlen($new_name) > 100) {
        $error = 'news name must be more than 4 characters and less than 100 characters';
    } elseif ($new_image_extension === '' || !($new_image_extension === 'jpg' || $new_image_extension === 'jpeg' || $new_image_extension === 'png')) {
        $error = 'The news image does not have the correct extension';
    }
    if (!isset($error)) {
        try {
            $conn->begin_transaction();
            $sql = 'SELECT * FROM news WHERE name = ?';
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('s', $new_name);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->num_rows === 0) {
                $sql = 'INSERT INTO news(name,description,image) VALUES (?, ?, ?)';
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('sss', $new_name, $new_description, $new_image);
                $res = $stmt->execute();
                if ($res) {
                    move_uploaded_file($new_image_tmp_name, $new_image_folder);
                    $successfully = 'New news added successfully';
                    $conn->commit();
                } else {
                    $error = 'Could not add the news';
                    $conn->rollback();
                }
            } else {
                $error = 'News name already exists';
            }
        } catch (\Exception $e) {
            $conn->rollback();
            die('Could not add the news: ' . $e->getMessage());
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
                    Add News
                </h3>
                <a href="./news.php" class="btn btn-danger lh-100">Back</a>
            </div>
            <label class="form__label" for="news-name">Name</label>
            <input type="text" name="name" id="news-name" class="form-control mb-3 form__inp" placeholder="news name"
                minlength="4" maxlength="100" required>
            <label class="form__label" for="description">Description</label>
            <textarea name="description" id="news-name" class="form-control mb-3 form__inp"
                placeholder="Description"></textarea>
            <label class="form__label" for="file-news-img">Image</label>
            <input type="file" accept="image/png, image/jpeg, image/jpg" name="img" id="file-news-img"
                class="form-control mb-3 form__inp">
            <label class="form__label" for="preview-image">Image Preview</label>
            <img id="preview-image" name="preview-image" src="#" alt="Preview Image"
                style="display: none; max-width: 200px; margin-top: 10px;">
            <input type="submit" class="btn btn-dark w-100 form__btn" name="add-news" value="Add news">
        </form>
    </div>
</div>
<?php
require_once './layout/footer.php';
?>
<script>
    document.getElementById('file-news-img').addEventListener('change', function (e) {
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