<?php
// Check quyền: chỉ ADMIN hoặc STAFF
if (!defined('ADMIN') && !defined('STAFF')) {
    die('Bạn không có quyền truy cập!');
}

// Kết nối DB
require_once dirname(__DIR__, 3) . '/config/database.php';

// Lấy page truyền vào, nếu không hợp lệ thì sử dụng 1
if (isset($_GET['page']) && is_numeric($_GET['page'])) {
    $page = max(1, intval($_GET['page']));
} else {
    $page = 1;
}

// Số bản ghi trên mỗi trang
$rowsPerPage = 5;
$start = ($page - 1) * $rowsPerPage;

// Truy vấn danh mục hiện tại
$sqlGetAllCategories = "SELECT * FROM category LIMIT $start, $rowsPerPage";
$queryGetAllCategories = mysqli_query($conn, $sqlGetAllCategories);

// Truy vấn tổng số bản ghi để phân trang
$sqlGetTotalCategories = "SELECT COUNT(*) AS total FROM category";
$queryGetTotalCategories = mysqli_query($conn, $sqlGetTotalCategories);
$resultGetTotalRecords = mysqli_fetch_assoc($queryGetTotalCategories);
$totalRows = $resultGetTotalRecords['total'];
$totalPages = ceil($totalRows / $rowsPerPage);

?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
	<div class="row">
		<ol class="breadcrumb">
			<li><a href="#"><svg class="glyph stroked home">
						<use xlink:href="#stroked-home"></use>
					</svg></a></li>
			<li class="active">Quản lý danh mục</li>
		</ol>
	</div><!--/.row-->

	<div class="row">
		<div class="col-lg-12">
			<h1 class="page-header">Quản lý danh mục</h1>
			<?php 
				if(isset($_SESSION['error']['delete_fail'])) {
					echo $_SESSION['error']['delete_fail'];
					unset($_SESSION['error']['delete_fail']);
				}
			?>
		</div>
	</div><!--/.row-->
	<div id="toolbar" class="btn-group">
		<a href="index.php?page_layout=add_category" class="btn btn-success">
			<i class="glyphicon glyphicon-plus"></i> Thêm danh mục
		</a>
	</div>
	<div class="row">
		<div class="col-12 col-md-12">
			<div class="panel panel-default">
				<div class="panel-body">
					<table
					    class="table table-striped"
						data-toolbar="#toolbar"
						data-toggle="table">

						<thead>
							<tr>
								<th data-field="id" data-sortable="true">ID</th>
								<th>Tên danh mục</th>
								<th>Trạng thái</th>
								<th>Hành động</th>
							</tr>
						</thead>
						<tbody>
							<?php
							if (mysqli_num_rows($queryGetAllCategories) > 0) {
								$active_status = "<span class='label label-success'>Đang hoạt động</span>";
								$inactive_status = "<span class='label label-danger'>Ngừng hoạt động</span>";
								while ($rows = mysqli_fetch_array($queryGetAllCategories)) {
							?>
								<tr>
									<td><?php echo ($rows['cat_id']); ?></td>
									<td><?php echo ($rows['cat_name']); ?></td>
									<td><?php echo ($rows['cat_status'] == 1 ? $active_status : $inactive_status); ?></td>
									<td class="form-group">
										<a href="index.php?page_layout=edit_category&id=<?php echo urlencode($rows['cat_id']); ?>" class="btn btn-primary"><i class="glyphicon glyphicon-pencil"></i></a>
										<a href="index.php?page_layout=edit_category&id=<?php echo urlencode($rows['cat_id']); ?>&delete=1" class="btn btn-danger" onclick="return confirm('Bạn có chắc muốn xóa danh mục này không?');"><i class="glyphicon glyphicon-remove"></i></a>
									</td>
								</tr>
							<?php
								}
							} else {
								echo '<tr><td colspan="3" class="text-center">Chưa có danh mục nào.</td></tr>';
							}
							?>
						</tbody>
					</table>
				</div>
				<div class="panel-footer">
					<nav aria-label="Page navigation example">
						<ul class="pagination">
							<li class="page-item<?php echo ($page <= 1 ? ' disabled' : ''); ?>"><a class="page-link" href="index.php?page_layout=category&page=<?php echo max(1, $page - 1); ?>">&laquo;</a></li>
							<?php
							for ($i = 1; $i <= $totalPages; $i++) {
								if ($i == $page) {
									echo '<li class="page-item active disabled"><a class="page-link" href="#">' . $i . '</a></li>';
								} else {
									echo '<li class="page-item"><a class="page-link" href="index.php?page_layout=category&page=' . $i . '">' . $i . '</a></li>';
								}
							}
							?>
							<li class="page-item<?php echo ($page >= $totalPages ? ' disabled' : ''); ?>"><a class="page-link" href="index.php?page_layout=category&page=<?php echo min($totalPages, $page + 1); ?>">&raquo;</a></li>
						</ul>
					</nav>
				</div>
			</div>
		</div>
	</div><!--/.row-->
</div> <!--/.main-->