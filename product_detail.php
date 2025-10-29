<?php
require_once './utils.php';
require_once './config.php';
require_once './connect.php';

if (isset($_GET['id'])) {
    $product_id = sanitize($_GET['id']);
    $product_id = intval($product_id);
    $product_id = $conn->real_escape_string($product_id);
    try {
        $sql = 'SELECT * FROM products WHERE id = ?';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $product_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows == 0) {
            $error = 'Product id does not exist';
        } else {
            $product = $res->fetch_assoc();
        }
    } catch (\Exception $e) {
        die('Data fetch failed: ' . $e->getMessage());
    }
} else {
    $error = 'Failed to get product';
}
if (isset($_POST['send-feedback'])) {
    $user_id = intval($_POST['user_id']);
    $rating = !empty($_POST['rating']) ? intval($_POST['rating']) : 0;
    $comment = (!empty($_POST['comment'])) ? str_replace('\r\n', '', $conn->real_escape_string(sanitize($_POST['comment']))) : null;

    if ($rating < 1) {
        $error = 'Please rate the product';
    } elseif (!is_null($comment) && strlen($comment) < 24) {
        $error = 'Please write a comment longer than 5 characters';
    }

    if (empty($error)) {
        $sql = 'INSERT INTO product_feedback (product_id, user_id, rating, comments) VALUE (?, ?, ?, ?)';
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('iiis', $product_id, $user_id, $rating, $comment);
        $res = $stmt->execute();
        if ($res) {
            $successfully = 'Your feedback has been successfully sent!';
        } else {
            $error = 'Failed to send your feedback!';
        }
    }
}

$sql = 'SELECT COUNT(id) as qty_feedback FROM product_feedback WHERE product_id = ?';
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $product_id);
$res = $stmt->execute();
if ($res) {
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $number_of_result = $row['qty_feedback'];
    $results_per_page = 3;
    $number_of_page = ceil($number_of_result / $results_per_page);
    $page = 1;
    if (isset($_GET['page_feedback'])) {
        $page = intval(sanitize($_GET['page_feedback']));
    }
    $count = ($page - 1) * $results_per_page + 1;
    $page_first_result = ($page - 1) * $results_per_page;
    $sql = 'SELECT product_feedback.id, product_feedback.rating, product_feedback.comments, product_feedback.created_at, users.fullname FROM product_feedback join users on users.id = product_feedback.user_id where product_id = ? ORDER BY id LIMIT ?, ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iii', $product_id, $page_first_result, $results_per_page);
    $stmt->execute();
    $res = $stmt->get_result();
    $feedback_data = $res->fetch_all(MYSQLI_ASSOC);
    $feedback_star = 0;
    foreach ($feedback_data as $feedback) {
        $feedback_star = ($feedback_star + $feedback['rating']);
    }
    if (count($feedback_data) > 0) {
        $feedback_star /= count($feedback_data);
    }
}

$sql = "SELECT AVG(rating) as rating FROM product_feedback WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $product_id);
$res = $stmt->execute();

if ($res) {
    $res = $stmt->get_result();
    $product_rating = $res->fetch_assoc();


    if (isset($product_rating['rating'])) {
        $rating_str = strval($product_rating['rating']);
    } else {
        $rating_str = "N/A";
    }
}

$sql = "SELECT COUNT(id) as rating_count FROM product_feedback WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $product_id);
$res = $stmt->execute();

if ($res) {
    $res = $stmt->get_result();
    $rating_count = $res->fetch_assoc();


    if (isset($rating_count['rating_count'])) {

        $count_str = strval($rating_count['rating_count']);
    } else {
        $count_str = "0";
    }
}
require_once './layout/header.php';
?>
<div id="content-wrap">
    <div id="content-app">
        <div class="container px-0 py-5">

            <?php
            if (!isset($error)):
                ?>
                <div class="row mx-0 product-detail product-wrap" data-id="<?= $product['id'] ?>">
                    <div class="col-md-4 ps-0">
                        <div class="product-detail-image" data-img="<?= $product['image_path'] ?>"></div>
                    </div>
                    <div class="col-md-8 pe-0">
                        <div class="">
                            <div class="align-items-center justify-content-between row">
                                <h2 class="col-10 mb-0">
                                    <?= $product['name'] ?>
                                </h2>
                                <div class="col-1">
                                    <a href="./products.php#product-<?= $product['id'] ?>" style="color: white;"
                                        class="bg-red btn btn-primary-1">Back</a>
                                </div>
                            </div>
                            <p class="col-3 mb-1 product-detail-price">$
                                <?= $product['price'] ?>
                            </p>
                            <div class="">
                                <div class="row mb-2">
                                    <div class="product-star">
                                        <?php
                                        // Chuyển đổi rating từ chuỗi thành số thực
                                        $rating = floatval($rating_str);

                                        // Số lượng sao tối đa
                                        $maxStars = 5;
                                        // Lặp qua từng sao và in ra dấu sao hoặc dấu sao bán rỗng dựa trên giá trị rating
                                        for ($i = 1; $i <= $maxStars; $i++) {
                                            if ($rating >= $i) {
                                                echo '<i class="fa-solid fa-star"></i>';
                                            } else {
                                                echo '<i class="fa-regular fa-star"></i>';
                                            }
                                        }
                                        echo '<p>(' . $count_str . ' ' . 'ratings)</p>';
                                        ?>
                                    </div>
                                </div>
                                <p class="">
                                    <?= $product['description'] ?>
                                </p>
                                <div class="buttons">
                                    <div class="btns-primary">
                                        <button class="px-3 me-3 btn btn-dark btn-cart">Add to cart</button>
                                        </button>
                                    </div>
                                </div>
                                <div class="feedback-wrap mt-3">
                                    <?php if (!isset($user_account)): ?>
                                        <h4>Feedback</h4>
                                        <div class="alert alert-danger text-center">
                                            <span>You need to login before you can add your feedback!</span>
                                            <br>
                                            <div class="text-center">
                                                <a href="./login.php" class="ms-3 btn btn-dark mt-1">Login</a>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <?php if (isset($successfully)): ?>
                                            <script type="text/javascript">
                                                Swal.fire({
                                                    icon: 'success',
                                                    title: 'Your feedback has been sent!',
                                                    showConfirmButton: false,
                                                    timer: 1500
                                                });
                                            </script>
                                        <?php elseif (isset($error)): ?>
                                            <script type="text/javascript">
                                                Swal.fire({
                                                    icon: 'error',
                                                    title: 'Failed to send your feedback!',
                                                    showConfirmButton: false,
                                                    timer: 1500
                                                });
                                            </script>
                                        <?php endif; ?>
                                        <div class="text-center h4 mt-5">Already bought this? Give us your feedback</div>
                                        <div class="text-center mt-2">
                                            <button type="button" class="btn btn-dark show-btn">Show feedback form</button>
                                        </div>
                                        <form id="feedback-form" class="pt-3 shadow-sm"
                                            action="<?= $_SERVER['PHP_SELF'] ?>?id=<?= $product['id'] ?>&page_feedback=1"
                                            method="post">
                                            <input type="hidden" name="user_id" value="<?= $user_account['id'] ?>" />
                                            <div class="product-feedback__rating text-center">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <input type="radio" id="star-<?= $i ?>" name="rating" value="<?= $i ?>">
                                                    <label for="star-<?= $i ?>"></label>
                                                <?php endfor; ?>
                                            </div>
                                            <textarea name="comment"></textarea>
                                            <div class="d-flex justify-content-end">
                                                <button class="my-2 ms-auto rounded-pill btn btn-dark"
                                                    name="send-feedback">Send</button>
                                            </div>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="comment-wrap">
                    <h1>Feedbacks about this product</h1>
                    <ul class="list-unstyled">
                        <?php foreach ($feedback_data as $feedback): ?>
                            <li>
                                <h5>
                                    <?= $feedback['fullname'] ?>
                                </h5>
                                <div>
                                    <?php echo $feedback['created_at'] ?>
                                </div>
                                <ul class="list-unstyled list-star">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <li <?= ($i <= $feedback['rating']) ? 'class="active"' : '' ?>></li>
                                    <?php endfor; ?>
                                </ul>
                                <div>
                                    <?= htmlspecialchars_decode($feedback['comments']) ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php
                    if ($number_of_page > 1):
                        ?>
                        <nav aria-label="Page navigation example" class="mt-3">
                            <ul class="pagination justify-content-center">
                                <li class="page-item">
                                    <a class="page-link"
                                        href="?id=<?= $product_id ?>&page_feedback=<?= ($page - 1) < 1 ? $number_of_page : $page - 1 ?>"
                                        aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                <?php
                                for ($i = 0; $i < $number_of_page; $i++):
                                    ?>
                                    <li class="page-item"><a class="page-link<?= (($i + 1) == $page) ? ' active' : '' ?>"
                                            href="?id=<?= $product_id ?>&page_feedback=<?= $i + 1 ?>"><?= $i + 1 ?></a></li>
                                    <?php
                                endfor;
                                ?>
                                <li class="page-item">
                                    <a class="page-link"
                                        href="?id=<?= $product_id ?>&page_feedback=<?= ($page + 1) > $number_of_page ? 1 : $page + 1 ?>"
                                        aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                        <?php
                    endif;
                    ?>
                </div>
                <?php
            else:
                ?>
                <div class="alert alert-danger">
                    <h4 class="mb-0">
                        <?= $error ?>
                    </h4>
                </div>
                <?php
            endif;
            ?>
        </div>
    </div>
    <?php
    require_once './layout/footer.php';
    ?>
    <script>
        const feedbackForm = document.getElementById('feedback-form');
        const feedbackButton = document.querySelector('.show-btn');
        let feedbackShown = false;

        // Sự kiện click của nút
        feedbackButton.addEventListener('click', () => {
            if (!feedbackShown) {
                feedbackForm.style.display = 'block';
                feedbackButton.textContent = 'Hide feedback form';
                feedbackShown = true;
            } else {
                feedbackForm.style.display = 'none';
                feedbackButton.textContent = 'Show feedback form';
                feedbackShown = false;
            }
        });

        // Sự kiện load của trang
        window.addEventListener('load', () => {
            feedbackForm.style.display = 'none';
        });
    </script>