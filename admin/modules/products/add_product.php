
<?php
// Kết nối DB
require_once dirname(__DIR__, 3) . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $prd_name = $_POST['prd_name'];
    $prd_price = $_POST['prd_price'];
    $prd_warranty = $_POST['prd_warranty'];
    $prd_accessories = $_POST['prd_accessories'];
    $prd_promotion = $_POST['prd_promotion'];
    $prd_new = $_POST['prd_new'];
    $cat_id = $_POST['cat_id'];
    $prd_status = $_POST['prd_status'];
    $prd_featured = isset($_POST['prd_featured']) ? 1 : 0;
    $prd_details = $_POST['prd_details'];

    // Upload ảnh
    $prd_image = 'default.jpg';
    if (isset($_FILES['prd_image']) && $_FILES['prd_image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg','jpeg','png','gif'];
        $fileName = basename($_FILES['prd_image']['name']);
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if (in_array($fileExt, $allowed)) {
            $targetDir = '../images/product/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $newFileName = uniqid('prd_', true) . '.' . $fileExt;
            $targetFile = $targetDir . $newFileName;
            if (move_uploaded_file($_FILES['prd_image']['tmp_name'], $targetFile)) {
                $prd_image = $newFileName;
            }
        }
    }

    $sql = "INSERT INTO product (cat_id, prd_name, prd_image, prd_price, prd_warranty, prd_accessories, prd_new, prd_promotion, prd_status, prd_featured, prd_details) 
            VALUES ('$cat_id', '$prd_name', '$prd_image', '$prd_price', '$prd_warranty', '$prd_accessories', '$prd_new', '$prd_promotion', '$prd_status', '$prd_featured', '$prd_details')";

    mysqli_query($conn, $sql);
    echo '<script>window.location.href = "index.php?page_layout=product";</script>';
    exit;
}
?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">			
		<div class="row">
			<ol class="breadcrumb">
                <li><a href="#"><svg class="glyph stroked home"><use xlink:href="#stroked-home"></use></svg></a></li>
                <li><a href="">Quản lý sản phẩm</a></li>
				<li class="active">Thêm sản phẩm</li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header">Thêm sản phẩm</h1>
			</div>
        </div><!--/.row-->
        <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="col-md-6">
                                <form role="form" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label>Tên sản phẩm</label>
                                    <input required name="prd_name" class="form-control" placeholder="">
                                </div>
                                                                
                                <div class="form-group">
                                    <label>Giá sản phẩm</label>
                                    <input required name="prd_price" type="number" min="0" class="form-control">
                                </div>                  
                                <div class="form-group">
                                    <label>Khuyến mãi</label>
                                    <input required name="prd_promotion" type="text" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Ảnh sản phẩm</label>
                                    <input name="prd_image" type="file" class="form-control">
                                    <small class="text-muted">Hỗ trợ: jpg, jpeg, png, gif.</small>
                                </div>
                                <div class="form-group">
                                    <label>Tình trạng</label>
                                    <input required name="prd_new" type="text" class="form-control">
                                </div>  
                                
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Danh mục</label>
                                    <select name="cat_id" class="form-control">
                                        <option value=1>Star Wars</option>
                                        <option value=2>City</option>
                                        <option value=3>Creator</option>
                                        <option value=4>Technich</option>
                                        <option value=5>Friends</option>
                                        <option value=6>Architecture</option>
                                        <option value=7>Duplo</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Trạng thái</label>
                                    <select name="prd_status" class="form-control">
                                        <option value=1 selected>Còn hàng</option>
                                        <option value=0>Hết hàng</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Sản phẩm nổi bật</label>
                                    <div class="checkbox">
                                        <label>
                                            <input name="prd_featured" type="checkbox" value=1>Nổi bật
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                        <label>Mô tả sản phẩm</label>
                                        <textarea required name="prd_details" class="form-control" rows="3"></textarea>
                                    </div>
                                <button name="sbm" type="submit" class="btn btn-success">Thêm mới</button>
                                <button type="reset" class="btn btn-default">Làm mới</button>
                            </div>
                        </form>
                        </div>
                    </div>
                </div><!-- /.col-->
            </div><!-- /.row -->
		
	</div>	<!--/.main-->	
