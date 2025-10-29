<?php
require_once './utils.php';
require_once './config.php';
require_once './connect.php';

try {
    // get slides
    $sql = 'SELECT * FROM banner WHERE name = "slides"';
    $res = $conn->query($sql);
    if ($res) {
        $slides_data = $res->fetch_assoc();
        $slides_img_arr = explode(', ', $slides_data['image_path']);
    }

    // get brands
    $sql = 'SELECT * FROM brands';
    $res = $conn->query($sql);
    if ($res) {
        $brands_data = $res->fetch_all(MYSQLI_ASSOC);
    } else {
        die('Get data from table brands failed');
    }
} catch (Exception $e) {
    die('Retrieving data from database failed: ' . $e->getMessage());
}

if (isset($_POST['send-feedback'])) {
    $fullname = sanitize($_POST['fullname']);
    $email = sanitize($_POST['email']);
    $message = $_POST['message'];
    $fullname = $conn->real_escape_string($fullname);
    $email = $conn->real_escape_string($email);
    if (strlen($fullname) < 5 || strlen($fullname) > 60) {
        $error = 'Fullname must be greater than 5 characters and less than 60 characters';
    } elseif (!(preg_match('/[a-z0-9]+@[a-z]+\.[a-z]{2,3}/', $email) === 1)) {
        $error = 'Email invalidate';
    }
    if (!isset($error)) {
        try {
            $sql = 'INSERT INTO contact (fullname, email, message) VALUE (?, ?, ?)';
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('sss', $fullname, $email, $message);
            $res = $stmt->execute();
            if ($res) {
                $successfully = 'Your feedback has been sent';
            } else {
                $error = 'Failed to send your feedback';
            }
        } catch (\Exception $e) {
            die($e->getMessage());
        }
    }
}

require_once './layout/header.php';
?>
<div id="content-wrap">
    <section id="content-app">
        <div class="container-fluid px-0">
            <div class="map">
                <iframe class="w-100 shadow-sm mt-2"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3582.895162914648!2d-80.13988932385652!3d26.10234069444441!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88d90064710fcbe1%3A0x47767b58e51d5626!2sAlberto&#39;s%20Clock%20%26%20Watch%20Shop!5e0!3m2!1svi!2s!4v1692242120042!5m2!1svi!2s"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
        <div id="list-product">
            <?php
            try {
                $sql = 'SELECT * FROM products order by rand() LIMIT 4';
                $res = $conn->query($sql);
                $lst_products = $res->fetch_all(MYSQLI_ASSOC);
            } catch (\Exception $e) {
                die("Error: " . $e->getMessage());
            }
            if (count($lst_products) > 0):
                ?>
                <div class="products">
                    <div class="container">
                        <h4 class="products-cate">Some of our products</h4>
                        <ul class="list-unstyled row products__lst">
                            <?php
                            foreach ($lst_products as $product):
                                ?>
                                <li class="col-12 col-md-6 col-xxl-3">
                                    <div id="product-<?= $product['id'] ?>" class="product-wrap"
                                        data-id="<?= $product['id'] ?>">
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
                        <div class="d-flex justify-content-center">
                            <a href="./products.php" class="btn btn-dark products__link">View all</a>
                        </div>
                    </div>
                </div>
                <?php
            endif;
            ?>
        </div>
        <div id="brands" class="bg-white py-4 mt-5">
            <div class="container brands-container">
                <h2 class="text-center text-uppercase content__heading">Brands</h2>
                <div class="row justify-content-center brands">
                    <?php
                    foreach ($brands_data as $brand):
                        ?>
                        <div class="col-xl-2 col-md-3">
                            <div class="h-100 d-flex align-items-center brands-wrap">
                                <img src="./assets/img/brands/<?= $brand['image_path'] ?>" alt="<?= $brand['name'] ?>"
                                    class="w-100">
                                <div class="brands-wrap-layout"></div>
                            </div>
                        </div>
                        <?php
                    endforeach;
                    ?>
                </div>
            </div>
        </div>
        <div id="about-us-wrap" class="py-4">
            <div class="container content-section">
                <h2 class="text-center text-uppercase about-us-head">Contact Us</h2>
                <div class="row about-us__view-content">
                    <div class="col-md-6 about-us__view-info">
                        <p class="mb-1"><i class="las la-map about-us-icon"></i>Doi Can, HaNoi</p>
                        <p class="mb-1"><i class="las la-phone about-us-icon"></i>Phone: <a href="tell:+01 151515">+084
                                6868686868 </a></p>
                        <p class="mb-1"><i class="las la-envelope-open about-us-icon"></i>Email: <a
                                href="mailto:tinytots@gmail.com">AlbertoClocks@gmail.com</a></p>
                    </div>
                    <div class="col-md-6">
                        <?php
                        if (isset($error)):
                            ?>
                            <script>
                                alert('Failed to send your feedback');
                            </script>
                            <?php
                        endif;

                        if (isset($successfully)):
                            ?>
                            <script>
                                alert('Successfully sent your feedback');
                            </script>
                            <?php
                        endif;
                        ?>
                        <form method="post" action="<?= $_SERVER['PHP_SELF'] . '#about-us-wrap' ?>">
                            <div class="row about-us-form">
                                <div class="col-md-6 px-1">
                                    <input type="text" name="fullname" placeholder="Fullname" minlength="5"
                                        maxlength="60" required class="form-control">
                                </div>
                                <div class="col-md-6 px-1">
                                    <input type="email" name="email" placeholder="Email" minlength="5" maxlength="500"
                                        required class="form-control">
                                </div>

                            </div>
                            <div class="row mt-2">
                                <div class="col-12" style="padding-left:5px">
                                    <textarea name="message"></textarea>
                                </div>
                            </div>
                            <button type="submit" class="mt-3 d-block ms-auto btn btn-dark text-uppercase"
                                name="send-feedback">Send</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="owl-carousel owl-theme mb-4 slider">
            <?php
            foreach ($slides_img_arr as $slide_img):
                ?>
                <div class="item slider-image" data-image="<?= $slide_img ?>"></div>
                <?php
            endforeach;
            ?>
        </div>
    </section>
    <?php
    require_once './layout/footer.php';
    ?>