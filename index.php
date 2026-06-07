<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once "config/database.php";

$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $cartItem) {
        $cartCount += intval($cartItem['quantity'] ?? 0);
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Lego Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap-custom.css">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/category.css">
    <link rel="stylesheet" href="css/product.css">
    <link rel="stylesheet" href="css/search.css">
    <link rel="stylesheet" href="css/success.css">
    <link rel="stylesheet" href="css/cart.css">
    <link rel="stylesheet" href="css/forms.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
</head>

<body>

    <!--	Header	-->
    <div id="header">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div id="logo" class="col-lg-2 col-md-3 col-sm-12">
                    <h1><a href="index.php"><img class="img-fluid" src="images/logo-webleaners.png" alt="Lego Shop"></a></h1>
                   
                </div>
                <div id="search" class="col-lg-6 col-md-6 col-sm-12">
                    <form class="d-flex align-items-center" action="index.php" method="get">
                        <input type="hidden" name="page" value="search-result">
                        <input class="form-control" type="search" name="q" placeholder="Tìm kiếm Lego" aria-label="Search">
                        <button class="btn btn-danger ms-2" type="submit">Tìm kiếm</button>
                    </form>
                </div>
                <div id="cart" class="col-lg-3 col-md-3 col-sm-12 d-flex align-items-center justify-content-end">
                    <div class="d-flex justify-content-end align-items-center gap-3 mb-2">
                        <?php if (!empty($_SESSION['user_login'])): ?>
                            <a href="logout.php" class="text-white text-decoration-none">Đăng xuất</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-sm btn-outline-light">Đăng nhập</a>
                        <?php endif; ?>
                    </div>
                    <a href="index.php?page=cart" class="btn btn-danger btn-sm d-inline-flex align-items-center">
                        <i class="fa-solid fa-cart-shopping me-2"></i> Giỏ hàng
                        <span class="badge bg-white text-dark ms-2"><?php echo $cartCount; ?></span>
                    </a>
                </div>
            </div>
        </div>
        <!-- Toggler/collapsibe Button -->
        <button class="navbar-toggler navbar-light" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
    <!--	End Header	-->

    <!--	Body	-->
    <div id="body">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <nav>
                        <div id="menu" class="collapse navbar-collapse">
                            <ul>
                                <li class="menu-item"><a href="index.php?page=category-product&cat_type=creator">Creator</a></li>
                                <li class="menu-item"><a href="index.php?page=category-product&cat_type=technic">Technic</a></li>
                                <li class="menu-item"><a href="index.php?page=category-product&cat_type=starwars">Star Wars</a></li>
                                <li class="menu-item"><a href="index.php?page=category-product&cat_type=city">City</a></li>
                                <li class="menu-item"><a href="index.php?page=category-product&cat_type=friends">Friends</a></li>
                                <li class="menu-item"><a href="index.php?page=category-product&cat_type=architecture">Architecture</a></li>
                                <li class="menu-item"><a href="index.php?page=category-product&cat_type=duplo">Duplo</a></li>
                            </ul>
                        </div>
                    </nav>
                    <!-- <form class="form-inline">
                    <input class="form-control mt-3" type="search" placeholder="Tìm kiếm" aria-label="Search">
                    <button class="btn btn-danger mt-3" type="submit">Tìm kiếm</button>
                </form> -->
                </div>
            </div>
            <div class="row">
                <div id="main" class="col-lg-9 col-md-8 col-sm-12">
                    <!--	Slider	-->
                    <div id="slide" class="carousel slide" data-bs-ride="carousel">

                        <!-- Indicators -->
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#slide" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#slide" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#slide" data-bs-slide-to="2" aria-label="Slide 3"></button>
                            <button type="button" data-bs-target="#slide" data-bs-slide-to="3" aria-label="Slide 4"></button>
                            <button type="button" data-bs-target="#slide" data-bs-slide-to="4" aria-label="Slide 5"></button>
                            <button type="button" data-bs-target="#slide" data-bs-slide-to="5" aria-label="Slide 6"></button>
                        </div>

                        <!-- The slideshow -->
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="images/slide/slide-1.png" alt="Lego Shop">
                            </div>
                            <div class="carousel-item">
                                <img src="images/slide/slide-2.png" alt="Lego Shop">
                            </div>
                            <div class="carousel-item">
                                <img src="images/slide/slide-3.png" alt="Lego Shop">
                            </div>
                            <div class="carousel-item">
                                <img src="images/slide/slide-4.png" alt="Lego Shop">
                            </div>
                            <div class="carousel-item">
                                <img src="images/slide/slide-5.png" alt="Lego Shop">
                            </div>
                            <div class="carousel-item">
                                <img src="images/slide/slide-6.png" alt="Lego Shop">
                            </div>
                        </div>

                        <!-- Left and right controls -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#slide" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#slide" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>

                    </div>
                    <!--	End Slider	-->

                    <!-- Main -->
                    <?php
                    if (isset($_GET['page'])) {
                        $page = $_GET['page'];
                        switch ($page) {
                            case 'cart':
                                include_once "cart.php";
                                break;
                            case 'checkout':
                                include_once "checkout.php";
                                break;
                            case 'category-product':
                                include_once "category-product.php";
                                break;
                            case 'product-detail':
                                include_once "product-detail.php";
                                break;
                            case 'search-result':
                                include_once "search-result.php";
                                break;
                            case 'success':
                                include_once "success.php";
                                break;
                            default:
                                header("Location: 404.php");
                                ob_end_flush();
                                break;
                        }
                    } else {
                        include_once "home.php";
                    }

                    ?>

                    <!-- ./Main -->

                </div>
                <div id="sidebar" class="col-lg-3 col-md-4 col-sm-12">
                    <div id="banner">
                        <div class="banner-item">
                            <a href="#"><img class="img-fluid" src="images/banner/banner-1.png"></a>
                        </div>
                        <div class="banner-item">
                            <a href="#"><img class="img-fluid" src="images/banner/banner-2-2.png"></a>
                        </div>
                        <div class="banner-item">
                            <a href="#"><img class="img-fluid" src="images/banner/banner-3.png"></a>
                        </div>
                        <div class="banner-item">
                            <a href="#"><img class="img-fluid" src="images/banner/banner-4.png"></a>
                        </div>
                        <div class="banner-item">
                            <a href="#"><img class="img-fluid" src="images/banner/banner-5.png"></a>
                        </div>
                        <div class="banner-item">
                            <a href="#"><img class="img-fluid" src="images/banner/banner-6.png"></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--	End Body	-->

    <div id="footer-top">
        <div class="container">
            <div class="row">
                <div id="logo-2" class="col-lg-3 col-md-6 col-sm-12">
                    <h2><a href="#"><img src="images/logo-webleaners-png.png" alt="Lego Shop"></a></h2>
                    <p>
                        <strong>Lego Shop</strong> Cửa hàng Lego chuyên cung cấp bộ lắp ráp chất lượng, cập nhật các chủ đề mới nhất và dịch vụ hỗ trợ khách hàng thân thiện.
                    </p>
                </div>
                <div id="address" class="col-lg-3 col-md-6 col-sm-12">
                    <h3>Địa chỉ</h3>
                    <p>Phương Trung - Thanh Oai - Hà Tày</p>
                    <p>Phương Trung - Thanh Oai - Hà Tày</p>
                </div>
                <div id="service" class="col-lg-3 col-md-6 col-sm-12">
                    <h3>Dịch vụ</h3>
                    <p>Đổi trả hàng</p>
                    <p>Hỗ trợ khách hàng</p>
                </div>
                <div id="hotline" class="col-lg-3 col-md-6 col-sm-12">
                    <h3>Hotline</h3>
                    <p>Phone Sale: (+84) 0399591461</p>
                    <p>Email: phamhuyhoangptto@gmail.com</p>
                </div>
            </div>
        </div>
    </div>

    <!--	Footer	-->
    <div id="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <p>
                        2026 © Lego Shop. All rights reserved. Developed by Lego Shop.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!--	End Footer	-->
</body>

</html>