<?php
// 1) Check quyền truy cập
if (!defined('ADMIN') && !defined('STAFF')) {
	die('Bạn không có quyền truy cập!');
}

// Kết nối DB
require_once dirname(__DIR__, 3) . '/config/database.php';

// 3) Get biến page từ URL, validate là numeric
if (isset($_GET['page']) && is_numeric($_GET['page'])) {
	$page = max(1, intval($_GET['page']));
} else {
	$page = 1;
}

// 3.1) Get filter status từ URL
$statusFilter = null;
if (isset($_GET['status']) && is_numeric($_GET['status'])) {
	$allowedStatuses = [0, 1, 2, 3, 4];
	$tempStatus = intval($_GET['status']);
	if (in_array($tempStatus, $allowedStatuses, true)) {
		$statusFilter = $tempStatus;
	}
}

// 4) Phân trang: số bản ghi và offset
$rowsPerPage = 5;
$start = ($page - 1) * $rowsPerPage;

// 5) Lấy đơn hàng theo trang (mới nhất lên đầu), có thể lọc theo trạng thái
$whereClause = '';
if ($statusFilter !== null) {
	$whereClause = "WHERE status = $statusFilter";
}

$sqlGetAllOrders = "SELECT * FROM Orders $whereClause ORDER BY created DESC LIMIT $start, $rowsPerPage";
$queryGetAllOrders = mysqli_query($conn, $sqlGetAllOrders);

// 6) Lấy tổng số đơn hàng để tính số trang
$sqlGetTotalOrders = "SELECT COUNT(*) AS total FROM Orders $whereClause";
$queryGetTotalOrders = mysqli_query($conn, $sqlGetTotalOrders);
$totalRows = mysqli_fetch_assoc($queryGetTotalOrders)['total'];
$totalPages = max(1, ceil($totalRows / $rowsPerPage));
?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
	<div class="row">
		<ol class="breadcrumb">
			<li><a href="#"><svg class="glyph stroked home">
						<use xlink:href="#stroked-home"></use>
					</svg></a></li>
			<li class="active">Quản lý đơn hàng</li>
		</ol>
	</div><!--/.row-->

	<div class="row">
		<div class="col-lg-12">
			<h1 class="page-header">Quản lý đơn hàng</h1>
		</div>
	</div><!--/.row-->
	<div id="toolbar" class="btn-group">
		<a href="index.php?page_layout=orders" class="btn btn-info <?php echo $statusFilter === null ? 'active' : ''; ?>">
			Tất cả đơn hàng
		</a>
		<a href="index.php?page_layout=orders&status=0" class="btn btn-warning d-block mr-3 <?php echo $statusFilter === 0 ? 'active' : ''; ?>">
			<i class="glyphicon glyphicon-plus "></i> Đơn hàng đang xử lý
		</a>
		<a href="index.php?page_layout=orders&status=1" class="btn btn-primary <?php echo $statusFilter === 1 ? 'active' : ''; ?>">
			<i class="glyphicon glyphicon-plus"></i> Đơn hàng đã xác nhận
		</a>
		<a href="index.php?page_layout=orders&status=3" class="btn btn-success d-block mr-3 <?php echo $statusFilter === 3 ? 'active' : ''; ?>">
			<i class="glyphicon glyphicon-plus"></i> Đơn hàng đã hoàn thành
		</a>
		<a href="index.php?page_layout=orders&status=4" class="btn btn-danger <?php echo $statusFilter === 4 ? 'active' : ''; ?>">
			<i class="glyphicon glyphicon-plus"></i> Đơn hàng đã hủy
		</a>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-body">
					<table class="table table-bordered table-striped table-hover">
						<thead>
							<tr>
								<th>ID</th>
								<th>Mã đơn hàng</th>
								<th>Khách hàng</th>
								<th>Email</th>
								<th>Phone</th>
								<th>Số tiền</th>
								<th>Trạng thái</th>
								<th>Ngày tạo</th>
								<th>Hành động</th>
							</tr>
						</thead>
						<tbody>
							<?php if (mysqli_num_rows($queryGetAllOrders) > 0): ?>
								<?php while ($order = mysqli_fetch_assoc($queryGetAllOrders)): ?>
									<tr>
										<td><?php echo htmlspecialchars($order['order_id']); ?></td>
										<td><?php echo htmlspecialchars($order['OrderNumber']); ?></td>
										<td><?php echo htmlspecialchars($order['user_name']); ?></td>
										<td><?php echo htmlspecialchars($order['user_email']); ?></td>
										<td><?php echo htmlspecialchars($order['user_phone']); ?></td>
										<td><?php echo number_format($order['amount'], 0, ',', '.'); ?> đ</td>
										<td>
											<?php
											$status = intval($order['status']);
											switch ($status) {
												case 0:
													echo '<span class="label label-warning">Chờ xử lý</span>';
													break;
												case 1:
													echo '<span class="label label-primary">Đã xác nhận</span>';
													break;
												case 2:
													echo '<span class="label label-info">Đang giao hàng</span>';
													break;
												case 3:
													echo '<span class="label label-success">Đã hoàn thành</span>';
													break;
												case 4:
													echo '<span class="label label-danger">Đã hủy</span>';
													break;
											}
											?>
										</td>
										<td><?php echo date('d/m/Y H:i', intval($order['created'])); ?></td>
										<td class="form-group">
											<a href="index.php?page_layout=order-detail&id=<?php echo urlencode($order['order_id']); ?>" class="btn btn-primary btn-sm"><i class="glyphicon glyphicon-eye-open"></i> Xem</a>
											<?php if ($status < 2): ?>
												<a href="index.php?page_layout=order-update&id=<?php echo urlencode($order['order_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hủy đơn hàng này?');"><i class="glyphicon glyphicon-remove"></i> Hủy</a>
											<?php endif; ?>
										</td>
									</tr>
								<?php endwhile; ?>
							<?php else: ?>
								<tr>
									<td colspan="8" class="text-center">Chưa có đơn hàng nào.</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
				<div class="panel-footer">
					<nav aria-label="Page navigation">
						<ul class="pagination">
							<?php for ($i = 1; $i <= $totalPages; $i++): ?>
								<li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
									<a class="page-link" href="index.php?page_layout=orders&page=<?php echo $i; ?>"><?php echo $i; ?></a>
								</li>
							<?php endfor; ?>
						</ul>
					</nav>
				</div>
			</div>
		</div>
	</div><!--/.row-->
</div> <!--/.main-->