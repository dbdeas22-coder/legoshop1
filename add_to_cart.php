<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once 'config/database.php';

if (empty($_SESSION['user_login'])) {
    $_SESSION['error_message'] = 'Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng.';
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $prd_id = isset($_POST['prd_id']) ? intval($_POST['prd_id']) : 0;
    $quantity = isset($_POST['quantity']) && is_numeric($_POST['quantity']) && $_POST['quantity'] > 0 ? intval($_POST['quantity']) : 1;

    if ($prd_id > 0) {
        // Lấy thông tin sản phẩm từ database
        $sql = "SELECT * FROM product WHERE prd_id = $prd_id";
        $result = mysqli_query($conn, $sql);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $product = mysqli_fetch_assoc($result);

            // Kiểm tra sản phẩm có còn hàng không
            if ($product['prd_status'] == 1) {
                // Khởi tạo giỏ hàng nếu chưa có
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }

                // Kiểm tra nếu sản phẩm đã có trong giỏ
                if (isset($_SESSION['cart'][$prd_id])) {
                    $_SESSION['cart'][$prd_id]['quantity'] += $quantity;
                } else {
                    $_SESSION['cart'][$prd_id] = [
                        'prd_name' => $product['prd_name'],
                        'prd_price' => $product['prd_price'],
                        'prd_image' => $product['prd_image'],
                        'quantity' => $quantity
                    ];
                }

                $_SESSION['success_message'] = 'Sản phẩm đã được thêm vào giỏ hàng';
            } else {
                $_SESSION['error_message'] = 'Sản phẩm đã hết hàng';
            }
        } else {
            $_SESSION['error_message'] = 'Sản phẩm không tồn tại';
        }
    }
    
    header('Location: index.php?page=cart');
    exit();
}

// Nếu không có POST data thì quay lại trang trước
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
exit();
?>