<?php
// Kết nối DB
require_once dirname(__DIR__, 3) . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$cat_name = $_POST['cat_name'];

	// Kiểm tra tên danh mục đã tồn tại chưa
	$sqlCheck = "SELECT cat_id FROM category WHERE cat_name='$cat_name'";
	$queryCheck = mysqli_query($conn, $sqlCheck);
	if (mysqli_num_rows($queryCheck) > 0) {
		$error = '<div class="alert alert-danger">Danh mục đã tồn tại!</div>';
	} else {
		$sql = "INSERT INTO category(cat_name) VALUES('$cat_name')";
		if (mysqli_query($conn, $sql)) {
			echo '<script>window.location.href = "index.php?page_layout=category";</script>';
			exit;
		} else {
			$error = '<div class="alert alert-danger">Thêm không thành công!</div>';
		}
	}
}
?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
	<div class="row">
		<ol class="breadcrumb">
			<li><a href="#"><svg class="glyph stroked home">
						<use xlink:href="#stroked-home"></use>
					</svg></a></li>
			<li><a href="">Quản lý danh mục</a></li>
			<li class="active">Thêm danh mục</li>
		</ol>
	</div><!--/.row-->

	<div class="row">
		<div class="col-lg-12">
			<h1 class="page-header">Thêm danh mục</h1>
		</div>
	</div><!--/.row-->
	<div class="row">
		<div class="col-lg-12">
			<div class="panel panel-default">
				<div class="panel-body">
					<div class="col-md-8">
						<?php
						if (isset($_SESSION['error']['insert_fail'])) {
							echo $_SESSION['error']['insert_fail'];
							unset($_SESSION['error']['insert_fail']);
						}
						?>
						<form action="modules/categories/category_process.php?action=create" role="form" method="post">
							<div class="form-group">
								<label>Tên danh mục:</label>
								<input required type="text" name="cat_name" class="form-control" placeholder="Tên danh mục..." value="<?php if (isset($_SESSION['old_value']['cat_name_create'])) echo $_SESSION['old_value']['cat_name_create']; ?>">
								<?php
								if (isset($_SESSION['error']['cat_name_create_error'])) {
									echo $_SESSION['error']['cat_name_create_error'];
									unset($_SESSION['error']['cat_name_create_error']);
								}
								?>
							</div>
							<button type="submit" name="sbm" class="btn btn-success">Thêm mới</button>
							<button type="reset" class="btn btn-default">Làm mới</button>
					</div>
					</form>
				</div>
			</div>
		</div><!-- /.col-->
	</div><!-- /.row -->
</div> <!--/.main-->