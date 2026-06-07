<?php
// 1) Check quyền truy cập
if (!defined('ADMIN') && !defined('STAFF')) {
    die('Bạn không có quyền truy cập!');
}

require_once dirname(__DIR__, 3) . '/config/database.php';

$orderId = isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id']) : 0;
if ($orderId <= 0) {
    header('Location: index.php?page_layout=orders');
    exit;
}

// Chuyển trạng thái đơn hàng sang "Đã hủy" thay vì xóa dữ liệu
$sqlCancelOrder = "UPDATE Orders SET status = 4 WHERE order_id = ?";
$stmtCancelOrder = $conn->prepare($sqlCancelOrder);
$stmtCancelOrder->bind_param('i', $orderId);
$stmtCancelOrder->execute();

header('Location: index.php?page_layout=orders');
exit;
?>
