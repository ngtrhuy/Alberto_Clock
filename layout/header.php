<?php
require_once './utils.php';
require_once './config.php';
require_once './connect.php';

if (isset($_SESSION['user']) || isset($_COOKIE['user'])) {
    if (isset($_COOKIE['user'])) {
        $user_account = json_decode($_COOKIE['user'], true);
    } else {
        $user_account = $_SESSION['user'];
    }
}


try {
    // get logo
    $sql = 'SELECT * FROM banner WHERE name = "logo"';
    $res = $conn->query($sql);
    if ($res) {
        $logo_data = $res->fetch_assoc();
    } else {
        die('Get logo failed');
    }

    // get categories active
    $sql = 'SELECT * FROM categories';
    $res = $conn->query($sql);
    if ($res) {
        $categories_data = $res->fetch_all(MYSQLI_ASSOC);
    } else {
        die('Get data from table categories failed');
    }

    // get menu
    $sql = 'SELECT * FROM menu';
    $res = $conn->query($sql);
    if ($res) {
        $menu_data = $res->fetch_all(MYSQLI_ASSOC);
    } else {
        die('Get data from table menu failed');
    }
} catch (Exception $e) {
    die('Retrieving data from database failed: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AlbertoCLocks</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.7.27/sweetalert2.min.js"
        integrity="sha512-mJQ9oQHzLM2zXe1cwiHmnMddNrmjv1YlaKZe1rM4J7q8JTnNn9UgeJVBV9jyV/lVGdXymVx6odhgwNZjQD8AqA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.7.27/sweetalert2.css"
        integrity="sha512-eRBMRR/qeSlGYAb6a7UVwNFgXHRXa62u20w4veTi9suM2AkgkJpjcU5J8UVcoRCw0MS096e3n716Qe9Bf14EyQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.tiny.cloud/1/v3dnb9agxnimg3y28bb3mk9gdz54y0wq3yv2abo2vgsyr6xy/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
    <link rel="stylesheet" href="./assets/css/base.css">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css"
        integrity="sha512-vebUliqxrVkBy3gucMhClmyQP9On/HAWQdKDXRaAlb/FKuTbxkjPKUyqVOxAcGwFDka79eTF+YXwfke1h3/wfg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css"
        integrity="sha512-NhSC1YmyruXifcj/KFRWoC561YpHpc5Jtzgvbuzx5VozKpWvQ+4nXhPdFgmx8xqexRcpAglTj9sIBWINXa8x5w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css"
        integrity="sha512-t4GWSVZO1eC8BM339Xd7Uphw5s17a86tIZIj8qRxhnKub6WoyhnrxeCIMeAqBPgdZGlCcG2PrZjMc+Wr78+5Xg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
        integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"
        integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.cdnfonts.com/css/yanone-kaffeesatz" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/garamond" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/leckerli-one" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/open-sans" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/waltograph" rel="stylesheet">
</head>

<body>
    <header id="header" class="shadow-sm position-fixed top-0 start-0 end-0">
        <div class="container">
            <div class="row d-flex align-items-center header__main">
                <div class="col-sm-2">
                    <a href="./index.php" class="d-flex align-items-center h-100 logo">
                        <img src="./assets/img/<?= $logo_data['image_path'] ?>" alt="logo" class="py-1 logo-img">
                    </a>
                </div>
                <nav class="col-sm-8 d-none d-md-block header__navbar">
                    <ul class="list-unstyled mb-0 d-flex align-items-center justify-content-center header__navbar-lst">
                        <?php
                        foreach ($menu_data as $menu):
                            ?>
                            <li class="position-relative header__navbar-item header__navbar-item--title">
                                <a href="./<?= $menu['url'] ?>"
                                    class="d-block text-uppercase text-dark header__navbar-link"><?= $menu['name'] ?></a>
                                <?php
                                if ($menu['name'] === 'Products'):
                                    ?>
                                    <ul class="list-unstyled position-absolute start-0 shadow-sm bg-white header__navbar-sub">
                                        <?php
                                        foreach ($categories_data as $category):
                                            ?>
                                            <li class="header__navbar-item header__navbar-item--sub">
                                                <a href="./products.php?category=<?= $category['id'] ?>"
                                                    class="d-block text-uppercase text-dark header__navbar-link"><?= $category['name'] ?></a>
                                            </li>
                                            <?php
                                        endforeach;
                                        ?>
                                    </ul>
                                    <?php
                                endif;
                                ?>
                            </li>
                            <?php
                        endforeach;
                        ?>
                    </ul>
                </nav>
                <div class="col-sm-2">
                    <div class="d-flex align-items-center justify-content-end">
                        <a href="./cart.php" class="py-2 px-3 header__btn-icon position-relative header__cart">
                            <i class="las la-shopping-cart cart-icon"></i>
                            <!-- <span class="position-absolute cart-quantity">0</span> -->
                        </a>
                        <?php
                        if (isset($user_account)):
                            ?>
                            <a href="./my_order.php" class="py-2 px-3 header__btn-icon">
                                <i class="las la-archive cart-icon"></i>
                            </a>
                            <div class="small ms-2 me-3 position-relative header__account">
                                <p class="mb-0">Hello <strong>
                                        <?= $user_account['name'] ?>
                                    </strong></p>
                                <div class="shadow-sm rounded overflow-hidden header__sub-menu">
                                    <a href="./logout.php">Logout</a>
                                </div>
                            </div>
                            <?php
                        else:
                            ?>
                            <div class="small me-3">
                                <a href="./login.php" class="text-black-50">Login</a>
                                <span class="text-black-50">/</span>
                                <a href="./registration.php" class="text-black-50">Register</a>
                            </div>
                            <?php
                        endif;
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </header>