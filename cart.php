<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once 'config/database.php';

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $cartItems = $_SESSION['cart'];
} else {
    $cartItems = [];
}

if (!empty($cartItems)) {
    $_prd_ids = implode(",", array_keys($cartItems));
    $sqlGetCartProducts = "SELECT * FROM product WHERE prd_id IN ($_prd_ids)";
    $queryGetCartProducts = mysqli_query($conn, $sqlGetCartProducts);
    $cartProducts = [];
    while ($row = mysqli_fetch_assoc($queryGetCartProducts)) {
        $cartProducts[] = $row;
    }
}

// Lấy thông báo nếu có
$success_message = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';
$error_message = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';
unset($_SESSION['success_message']);
unset($_SESSION['error_message']);
?>
<!-- cart -->
<div class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <strong>Thành công!</strong> <?= htmlspecialchars($success_message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> <strong>Lỗi!</strong> <?= htmlspecialchars($error_message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($cartItems)): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div style="font-size: 80px; color: #ddd; margin-bottom: 20px;">🛒</div>
                    <h3 class="text-muted mb-3">Giỏ hàng trống</h3>
                    <p class="text-secondary mb-4">Bạn chưa có sản phẩm nào trong giỏ hàng</p>
                    <a href="index.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-arrow-left"></i> Quay lại mua hàng
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h3 class="mb-0"><i class="fas fa-shopping-cart text-danger"></i> Giỏ hàng của bạn</h3>
                </div>
                <div class="card-body p-4">
                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-end">Giá</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Thành tiền</th>
                                    <th class="text-center">Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total = 0;
                                foreach ($cartItems as $key => $item) { 
                                    $subtotal = $item['prd_price'] * $item['quantity'];
                                    $total += $subtotal;
                                ?>
                                    <tr class="align-middle">
                                        <td>
                                            <strong><?= htmlspecialchars($item['prd_name']) ?></strong>
                                        </td>
                                        <td class="text-end text-danger">
                                            <strong><?= number_format($item['prd_price'], 0, ',', '.') ?>đ</strong>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="process_cart.php?action=decrease&prd_id=<?= $key ?>" class="btn btn-outline-secondary">−</a>
                                                <span class="btn btn-outline-secondary disabled"><?= $item['quantity'] ?></span>
                                                <a href="process_cart.php?action=add&prd_id=<?= $key ?>" class="btn btn-outline-secondary">+</a>
                                            </div>
                                        </td>
                                        <td class="text-end text-danger">
                                            <strong><?= number_format($subtotal, 0, ',', '.') ?>đ</strong>
                                        </td>
                                        <td class="text-center">
                                            <a href="process_cart.php?action=remove&prd_id=<?= $key ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa sản phẩm này?')">
                                                <i class="fas fa-trash"></i> Xóa
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Summary Card -->
                <div class="card border-top-0 border-start-0 border-end-0">
                    <div class="card-body bg-light">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <span class="text-muted">Số sản phẩm:</span>
                                    <strong class="float-end"><?= count($cartItems) ?></strong>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted">Tổng số lượng:</span>
                                    <strong class="float-end">
                                        <?php 
                                            $qty = 0;
                                            foreach($cartItems as $item) {
                                                $qty += $item['quantity'];
                                            }
                                            echo $qty;
                                        ?>
                                    </strong>
                                </div>
                            </div>
                            <div class="col-md-6 border-start">
                                <div class="mb-2">
                                    <span class="text-muted">Tổng cộng:</span>
                                    <strong class="float-end text-danger" style="font-size: 1.25rem;">
                                        <?= number_format($total, 0, ',', '.') ?>đ
                                    </strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cart Actions -->
                <div class="card-footer bg-white border-top">
                    <div class="d-flex gap-2 justify-content-end flex-wrap">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Tiếp tục mua hàng
                        </a>
                        <a href="process_cart.php?action=clear" class="btn btn-warning" onclick="return confirm('Xóa toàn bộ giỏ hàng?')">
                            <i class="fas fa-broom"></i> Xóa toàn bộ
                        </a>
                        <?php if (!empty($_SESSION['user_login'])): ?>
                            <a href="index.php?page=checkout" class="btn btn-success">
                                <i class="fas fa-credit-card"></i> Thanh toán
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-secondary">
                                <i class="fas fa-sign-in-alt"></i> Đăng nhập để thanh toán
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>