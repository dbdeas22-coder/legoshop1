<?php
session_start();
include_once 'config/database.php';

$cartActions = ['add', 'update', 'decrease', 'remove', 'clear'];
if (isset($_GET['action']) && in_array($_GET['action'], $cartActions, true) && empty($_SESSION['user_login'])) {
    $_SESSION['error_message'] = 'Vui lòng đăng nhập để quản lý giỏ hàng.';
    header('Location: login.php');
    exit;
}

//thêm sản phẩm vào giỏ hàng action = add
if (isset($_GET['action']) && $_GET['action'] == 'add') {
    if (isset($_GET['prd_id'])) {
        $prd_id = $_GET['prd_id'];

        // Lấy thông tin sản phẩm từ database
        $sql = "SELECT * FROM product WHERE prd_id = $prd_id";
        $result = mysqli_query($conn, $sql);
        $product = mysqli_fetch_assoc($result);

        // Khởi tạo giỏ hàng nếu chưa có
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        //nếu đã tồn tại sản phẩm trong giỏ hàng thì tăng số lượng lên 1
        if (isset($_SESSION['cart'][$prd_id])) {
            $_SESSION['cart'][$prd_id]['quantity']++;
        } else {
            //nếu chưa tồn tại sản phẩm trong giỏ hàng thì thêm mới với số lượng là 1
            $_SESSION['cart'][$prd_id] = [
                'prd_name' => $product['prd_name'],
                'prd_price' => $product['prd_price'],
                'prd_image' => $product['prd_image'],
                'quantity' => 1
            ];
        }
        // Redirect: support optional safe return target (checkout or cart)
        $return = isset($_GET['return']) ? $_GET['return'] : '';
        if ($return === 'checkout') {
            header("Location: index.php?page=checkout");
        } else {
            header("Location: index.php?page=cart");
        }
    }
}

//cập nhật giỏ hàng action = update
if (isset($_GET['action']) && $_GET['action'] == 'update') {
    if (isset($_POST['sbm_cart_update'])) {
        foreach ($_POST['quantity'] as $prd_id => $quantity) {
            if (isset($_SESSION['cart'][$prd_id])) {
                $_SESSION['cart'][$prd_id] = $quantity;
            }
        }
    }
    header("Location: index.php?page=cart");
}
//decrease sản phẩm trong giỏ hàng
if (isset($_GET['action']) && $_GET['action'] == 'decrease') {
    if (isset($_GET['prd_id'])) {
        $prd_id = $_GET['prd_id'];

        if (isset($_SESSION['cart'][$prd_id])) {
            $_SESSION['cart'][$prd_id]['quantity']--;
            if ($_SESSION['cart'][$prd_id]['quantity'] <= 0) {
                unset($_SESSION['cart'][$prd_id]);
            }
        }
        header("Location: index.php?page=cart");
    }
}

//xóa sản phẩm khỏi giỏ hàng
if (isset($_GET['action']) && $_GET['action'] == 'remove') {
    if (isset($_GET['prd_id'])) {
        $prd_id = $_GET['prd_id'];
        unset($_SESSION['cart'][$prd_id]);
        header("Location: index.php?page=cart");
    }
}

// điều hướng tới trang checkout
if (isset($_GET['action']) && $_GET['action'] == 'checkout') {
    header('Location: checkout.php');
    exit;
}

//xóa toàn bộ giỏ hàng
if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    $_SESSION['cart'] = [];
    header("Location: index.php?page=cart");
    exit;
}
