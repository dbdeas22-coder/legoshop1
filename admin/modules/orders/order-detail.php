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

// Lấy thông tin đơn hàng trước khi xử lý cập nhật
$sqlOrder = "SELECT * FROM Orders WHERE order_id = ?";
$stmtOrder = $conn->prepare($sqlOrder);
$stmtOrder->bind_param('i', $orderId);
$stmtOrder->execute();
$resultOrder = $stmtOrder->get_result();
$order = $resultOrder->fetch_assoc();
if (!$order) {
    header('Location: index.php?page_layout=orders');
    exit;
}
$currentStatus = intval($order['status']);

// Cập nhật đơn hàng
if (isset($_POST['update-order-btn'])) {
    $newStatus = isset($_POST['status']) && is_numeric($_POST['status']) ? intval($_POST['status']) : $currentStatus;

    // Nếu đơn đã ở trạng thái >=2 thì chỉ cho phép chuyển từ 2 -> 3 (Đang giao -> Đã giao)
    if ($currentStatus >= 2) {
        if (!($currentStatus == 2 && $newStatus == 3)) {
            echo '<script>alert("Không thể thay đổi trạng thái này. Chỉ cho phép đánh dấu là đã giao từ trạng thái đang giao."); window.location.href = "index.php?page_layout=order-detail&id=' . $orderId . '";</script>';
            exit;
        }
    }

    if ($newStatus < $currentStatus) {
        echo '<script>alert("Không thể chuyển đơn hàng về trạng thái trước đó. Vui lòng chọn trạng thái hiện tại hoặc tiếp theo."); window.location.href = "index.php?page_layout=order-detail&id=' . $orderId . '";</script>';
        exit;
    }

    if ($currentStatus === 4 && $newStatus !== 4) {
        echo '<script>alert("Đơn hàng đã hủy, không thể thay đổi trạng thái."); window.location.href = "index.php?page_layout=order-detail&id=' . $orderId . '";</script>';
        exit;
    }

    // Không cho phép nhảy cóc trạng thái (chỉ cho phép giữ nguyên hoặc tăng 1 bước),
    // ngoại trừ trường hợp Hủy (status = 4) được phép từ bất kỳ trạng thái nào.
    if ($newStatus > $currentStatus + 1 && $newStatus !== 4) {
        echo '<script>alert("Không thực hiện được trạng thái. Vui lòng cập nhật trạng thái theo thứ tự hoặc hủy đơn hàng."); window.location.href = "index.php?page_layout=order-detail&id=' . $orderId . '";</script>';
        exit;
    }

    $sqlUpdateStatus = "UPDATE Orders SET status = ? WHERE order_id = ?";
    $stmtUpdateStatus = $conn->prepare($sqlUpdateStatus);
    $stmtUpdateStatus->bind_param('ii', $newStatus, $orderId);
    if ($stmtUpdateStatus->execute()) {
        echo '<script>alert("Cập nhật trạng thái đơn hàng thành công!"); window.location.href = "index.php?page_layout=orders";</script>';
        exit;
    } else {
        echo '<script>alert("Lỗi cập nhật trạng thái đơn hàng. Vui lòng thử lại.");</script>';
    }
}

$sqlItems = "SELECT od.*, p.prd_name, p.prd_image
             FROM OrderDetail od
             LEFT JOIN product p ON od.prd_id = p.prd_id
             WHERE od.order_id = ?";
$stmtItems = $conn->prepare($sqlItems);
$stmtItems->bind_param('i', $orderId);
$stmtItems->execute();
$resultItems = $stmtItems->get_result();

?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><svg class="glyph stroked home"><use xlink:href="#stroked-home"></use></svg></a></li>
            <li><a href="index.php?page_layout=orders">Quản lý đơn hàng</a></li>
            <li class="active">Chi tiết đơn hàng</li>
        </ol>
    </div><!--/.row-->

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Chi tiết đơn hàng #<?php echo htmlspecialchars($order['OrderNumber']); ?></h1>
        </div>
    </div><!--/.row-->
    <form action="" method="post">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Khách hàng:</strong> <?php echo htmlspecialchars($order['user_name']); ?></div>
                        <div class="col-md-4"><strong>Email:</strong> <?php echo htmlspecialchars($order['user_email']); ?></div>
                        <div class="col-md-4"><strong>Điện thoại:</strong> <?php echo htmlspecialchars($order['user_phone']); ?></div>
                    </div>
                    <br>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Số tiền:</strong> <?php echo number_format($order['amount'], 0, ',', '.'); ?> đ</div>
                        <div class="col-md-4"><strong>Trạng thái:</strong>
                           <select name="status" id="order-status" class="form-select form-select-sm" data-order-id="<?php echo $order['order_id']; ?>" <?php echo $currentStatus > 2 ? 'disabled' : ''; ?>>
                                <?php
                                $statusLabels = [
                                    0 => 'Chờ xử lý',
                                    1 => 'Đã xác nhận',
                                    2 => 'Đang giao hàng',
                                    3 => 'Đã hoàn thành',
                                    4 => 'Đã hủy',
                                ];
                                foreach ($statusLabels as $statusKey => $statusLabel) {
                                    $isSelected = $order['status'] == $statusKey ? 'selected' : '';
                                    // Disable options that are before current status (no going back)
                                    // and disable options that would jump more than one step ahead,
                                    // except allow status 4 (Hủy) from any state.
                                    $isDisabled = '';
                                    if ($statusKey < $currentStatus) {
                                        $isDisabled = 'disabled';
                                    } elseif ($statusKey > $currentStatus + 1 && $statusKey !== 4) {
                                        $isDisabled = 'disabled';
                                    }
                                    echo "<option value=\"$statusKey\" $isSelected $isDisabled>$statusLabel</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4"><strong>Ngày tạo:</strong> <?php echo date('d/m/Y H:i', intval($order['created'])); ?></div>
                    </div>
<br>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Mã đơn hàng</th>
                                <th>Sản phẩm</th>
                                <th>Đơn giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($resultItems && mysqli_num_rows($resultItems) > 0): ?>
                                <?php $index = 1; ?>
                                <?php while ($item = mysqli_fetch_assoc($resultItems)): ?>
                                    <tr>
                                        <td><?php echo $index++; ?></td>
                                        <td><?php echo htmlspecialchars($order['OrderNumber']); ?></td>
                                        <td><?php echo htmlspecialchars($item['prd_name'] ?: 'Sản phẩm không xác định'); ?></td>
                                        <td><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                                        <td><?php echo intval($item['qty']); ?></td>
                                        <td><?php echo number_format($item['price'] * $item['qty'], 0, ',', '.'); ?> đ</td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center">Không tìm thấy sản phẩm trong đơn hàng.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <br>
                    <a href="index.php?page_layout=orders" class="btn btn-default"><i class="glyphicon glyphicon-chevron-left"></i> Quay lại danh sách đơn hàng</a>
                    <?php if ($currentStatus > 2): ?>
                        <button role="button" class="btn btn-secondary" type="button" disabled><i class="glyphicon glyphicon-ban-circle"></i> Không thể chỉnh sửa</button>
                    <?php else: ?>
                        <button role="button" class="btn btn-primary" type="submit" id="update-order-btn" name="update-order-btn"><i class="glyphicon glyphicon-save"></i> Cập nhật đơn hàng</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div><!--/.row-->
    </form>
</div> <!--/.main-->