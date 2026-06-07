<?php
if (!isset($_GET['page']) || $_GET['page'] !== 'checkout') {
    header('Location: index.php?page=checkout');
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['user_login'])) {
    $_SESSION['error_message'] = 'Vui lòng đăng nhập để thanh toán.';
    header('Location: login.php');
    exit;
}
include_once 'config/database.php';

$cartItems = $_SESSION['cart'] ?? [];
$errors = [];
$success = '';

$user_address = '';
if (empty($cartItems)) {
    header('Location: index.php?page=cart');
    exit;
}

// Prefill thông tin khách hàng khi có session user
$user_name = '';
$user_email = '';
$user_phone = '';
if (!empty($_SESSION['user_login'])) {
    $user_name = $_SESSION['user_login']['user_fullname'] ?? $_SESSION['user_login']['user_name'] ?? '';
    $user_email = $_SESSION['user_login']['user_email'] ?? '';
    $user_phone = $_SESSION['user_login']['user_phone'] ?? '';
    $user_address = $_SESSION['user_login']['user_address'] ?? '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_name = trim($_POST['user_name'] ?? '');
    $user_email = trim($_POST['user_email'] ?? '');
    $user_phone = trim($_POST['user_phone'] ?? '');
    $user_address = trim($_POST['user_address'] ?? '');

    if ($user_name === '') {
        $errors[] = 'Vui lòng nhập họ tên.';
    }
    if ($user_email === '' || !filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Vui lòng nhập email hợp lệ.';
    }
    if ($user_phone === '') {
        $errors[] = 'Vui lòng nhập số điện thoại.';
    }
    if ($user_address === '') {
        $errors[] = 'Vui lòng nhập địa chỉ giao hàng.';
    }

    if (empty($errors)) {
        $total = 0;
        foreach ($cartItems as $item) {
            $total += ($item['prd_price'] ?? 0) * ($item['quantity'] ?? 0);
        }

        $orderNumber = time();
        $created = time();

        $sqlOrder = "INSERT INTO Orders (OrderNumber, user_name, user_email, user_phone, status, amount, created)
                     VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sqlOrder);
        if ($stmt === false) {
            $errors[] = 'Lỗi tạo đơn hàng. Vui lòng thử lại.';
        } else {
            $status = 0;
            $stmt->bind_param('isssidi', $orderNumber, $user_name, $user_email, $user_phone, $status, $total, $created);
            if ($stmt->execute()) {
                $order_id = $stmt->insert_id;
                $sqlItem = "INSERT INTO OrderDetail (order_id, prd_id, qty, price) VALUES (?, ?, ?, ?)";
                $stmtItem = $conn->prepare($sqlItem);
                if ($stmtItem === false) {
                    $errors[] = 'Lỗi lưu chi tiết đơn hàng. Vui lòng thử lại.';
                } else {
                    foreach ($cartItems as $prd_id => $item) {
                        $quantity = intval($item['quantity'] ?? 0);
                        $price = floatval($item['prd_price'] ?? 0);
                        $stmtItem->bind_param('iiid', $order_id, $prd_id, $quantity, $price);
                        $stmtItem->execute();
                    }
                    unset($_SESSION['cart']);
                    $_SESSION['order_success'] = "Mã đơn hàng: $orderNumber";
                    header('Location: index.php?page=success');
                    exit;
                }
            } else {
                $errors[] = 'Không thể lưu đơn hàng. Vui lòng thử lại.';
            }
        }
    }
}

$total = 0;
foreach ($cartItems as $item) {
    $total += ($item['prd_price'] ?? 0) * ($item['quantity'] ?? 0);
}
?>
<div class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-white p-3 rounded shadow-sm">
                        <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                        <li class="breadcrumb-item"><a href="index.php?page=cart">Giỏ hàng</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Thanh toán</li>
                    </ol>
                </nav>
            </div>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="row gx-4">
            <div class="col-lg-7">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0">Thông tin khách hàng</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="index.php?page=checkout">
                            <div class="mb-3">
                                <label for="user_name" class="form-label">Họ tên</label>
                                <input type="text" class="form-control" id="user_name" name="user_name" value="<?php echo htmlspecialchars($user_name); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="user_email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="user_email" name="user_email" value="<?php echo htmlspecialchars($user_email); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="user_phone" class="form-label">Số điện thoại</label>
                                <input type="text" class="form-control" id="user_phone" name="user_phone" value="<?php echo htmlspecialchars($user_phone); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="user_address" class="form-label">Địa chỉ giao hàng</label>
                                <textarea class="form-control" id="user_address" name="user_address" rows="3" placeholder="Nhập địa chỉ chi tiết" required><?php echo htmlspecialchars($user_address); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-credit-card"></i> Xác nhận đặt hàng
                            </button>
                            <a href="index.php?page=cart" class="btn btn-secondary ms-2">Quay lại giỏ hàng</a>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0">Đơn hàng của bạn</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <thead>
                                    <tr>
                                        <th>Sản phẩm</th>
                                        <th class="text-end">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cartItems as $item): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['prd_name']); ?> x <?php echo intval($item['quantity']); ?></td>
                                            <td class="text-end text-danger">
                                                <?php echo number_format(($item['prd_price'] ?? 0) * ($item['quantity'] ?? 0), 0, ',', '.'); ?>đ
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-semibold">
                            <span>Tổng cộng</span>
                            <span class="text-danger"><?php echo number_format($total, 0, ',', '.'); ?>đ</span>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="mb-3">Lưu ý</h6>
                        <p class="mb-2"><i class="fas fa-truck"></i> Vui lòng kiểm tra chính xác thông tin trước khi đặt hàng.</p>
                        <p><i class="fas fa-phone"></i> Hỗ trợ: 03.95.95.4444</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

