<?php
include_once __DIR__ . '/../../../config/database.php';

function fetch_count($conn, $sql) {
    $result = mysqli_query($conn, $sql);
    return $result ? intval(mysqli_fetch_assoc($result)['total']) : 0;
}

$productCount = fetch_count($conn, "SELECT COUNT(*) AS total FROM product");
$activeProductCount = fetch_count($conn, "SELECT COUNT(*) AS total FROM product WHERE prd_status = 1");
$commentCount = fetch_count($conn, "SELECT COUNT(*) AS total FROM comments");
$customerCount = fetch_count($conn, "SELECT COUNT(*) AS total FROM customers");
$orderCount = fetch_count($conn, "SELECT COUNT(*) AS total FROM Orders");
$pendingOrderCount = fetch_count($conn, "SELECT COUNT(*) AS total FROM Orders WHERE status = 0");
$todayStart = strtotime('today');
$todayRevenueResult = mysqli_query($conn, "SELECT COALESCE(SUM(amount), 0) AS total FROM Orders WHERE created >= $todayStart");
$todayRevenue = $todayRevenueResult ? floatval(mysqli_fetch_assoc($todayRevenueResult)['total']) : 0;
$todayOrderCount = fetch_count($conn, "SELECT COUNT(*) AS total FROM Orders WHERE created >= $todayStart");

$latestOrders = mysqli_query($conn, "SELECT * FROM Orders ORDER BY created DESC LIMIT 5");
$latestCustomers = mysqli_query($conn, "SELECT * FROM customers ORDER BY created DESC LIMIT 5");

function order_status_label($status) {
    switch (intval($status)) {
        case 0: return '<span class="label label-warning">Chờ xử lý</span>';
        case 1: return '<span class="label label-primary">Đang xử lý</span>';
        case 2: return '<span class="label label-success">Đã giao</span>';
        case 4: return '<span class="label label-danger">Đã huỷ</span>';
        default: return '<span class="label label-default">Không xác định</span>';
    }
}
?>

<!-- main content -->

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
	<div class="row">
		<ol class="breadcrumb">
			<li><a href="#"><svg class="glyph stroked home">
						<use xlink:href="#stroked-home"></use>
					</svg></a></li>
			<li class="active">Trang chủ quản trị</li>
		</ol>
	</div><!--/.row-->

	<div class="row">
		<div class="col-lg-12">
			<h1 class="page-header">Trang chủ quản trị</h1>
		</div>
	</div><!--/.row-->

	<div class="row">
		<div class="col-xs-12 col-md-6 col-lg-3">
			<div class="panel panel-blue panel-widget ">
				<div class="row no-padding">
					<div class="col-sm-3 col-lg-5 widget-left">
						<svg class="glyph stroked bag">
							<use xlink:href="#stroked-bag"></use>
						</svg>
					</div>
					<div class="col-sm-9 col-lg-7 widget-right">
						<div class="large"><?php echo number_format($productCount); ?></div>
						<div class="text-muted">Tổng sản phẩm</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-xs-12 col-md-6 col-lg-3">
			<div class="panel panel-orange panel-widget">
				<div class="row no-padding">
					<div class="col-sm-3 col-lg-5 widget-left">
						<svg class="glyph stroked empty-message">
							<use xlink:href="#stroked-empty-message"></use>
						</svg>
					</div>
					<div class="col-sm-9 col-lg-7 widget-right">
						<div class="large"><?php echo number_format($commentCount); ?></div>
						<div class="text-muted">Bình luận</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-xs-12 col-md-6 col-lg-3">
			<div class="panel panel-teal panel-widget">
				<div class="row no-padding">
					<div class="col-sm-3 col-lg-5 widget-left">
						<svg class="glyph stroked male-user">
							<use xlink:href="#stroked-male-user"></use>
						</svg>
					</div>
					<div class="col-sm-9 col-lg-7 widget-right">
						<div class="large"><?php echo number_format($customerCount); ?></div>
						<div class="text-muted">Khách hàng</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-xs-12 col-md-6 col-lg-3">
			<div class="panel panel-red panel-widget">
				<div class="row no-padding">
					<div class="col-sm-3 col-lg-5 widget-left">
						<svg class="glyph stroked app-window-with-content">
							<use xlink:href="#stroked-app-window-with-content"></use>
						</svg>
					</div>
					<div class="col-sm-9 col-lg-7 widget-right">
						<div class="large"><?php echo number_format($pendingOrderCount); ?></div>
						<div class="text-muted">Đơn chờ xử lý</div>
					</div>
				</div>
			</div>
		</div>
	</div><!--/.row-->
	<div class="row">
		<div class="col-md-6">
			<div class="panel panel-default">
				<div class="panel-heading"><h4>Thống kê nhanh hôm nay</h4></div>
				<div class="panel-body">
					<p><strong>Doanh thu hôm nay:</strong> <span class="text-success"><?php echo number_format($todayRevenue, 0, ',', '.'); ?> đ</span></p>
					<p><strong>Đơn hàng hôm nay:</strong> <?php echo number_format($todayOrderCount); ?></p>
					<p><strong>Sản phẩm còn kinh doanh:</strong> <?php echo number_format($activeProductCount); ?></p>
				</div>
			</div>
		</div>
		<div class="col-md-6">
			<div class="panel panel-default">
				<div class="panel-heading"><h4>Đơn hàng mới nhất</h4></div>
				<div class="panel-body table-responsive">
					<table class="table table-condensed">
						<thead>
							<tr>
								<th>Mã đơn</th>
								<th>Trạng thái</th>
								<th>Số tiền</th>
								<th>Ngày</th>
							</tr>
						</thead>
						<tbody>
							<?php while ($order = mysqli_fetch_assoc($latestOrders)): ?>
								<tr>
									<td><?php echo htmlspecialchars($order['OrderNumber']); ?></td>
									<td><?php echo order_status_label($order['status']); ?></td>
									<td><?php echo number_format($order['amount'], 0, ',', '.'); ?> đ</td>
									<td><?php echo date('d/m/Y', $order['created']); ?></td>
								</tr>
							<?php endwhile; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div> <!--/.main-->

<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>