
<?php
require_once dirname(__DIR__, 3) . '/config/database.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM product WHERE prd_id = $id");
$product = mysqli_fetch_assoc($result);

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

    $sql = "UPDATE product SET cat_id='$cat_id', prd_name='$prd_name', prd_price='$prd_price', prd_warranty='$prd_warranty', prd_accessories='$prd_accessories', prd_new='$prd_new', prd_promotion='$prd_promotion', prd_status='$prd_status', prd_featured='$prd_featured', prd_details='$prd_details' WHERE prd_id=$id";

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
				<li class="active"><?php echo $product['prd_name']; ?></li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header">Sản phẩm: <?php echo $product['prd_name']; ?></h1>
			</div>
        </div><!--/.row-->
        <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="col-md-6">
                                <form action="modules/products/product_process.php?action=update&prd_id=<?php echo $id; ?>" role="form" method="post" enctype="multipart/form-data">
                                <?php 
                                    if(isset($_SESSION['error']['update_fail'])) {
                                        echo $_SESSION['error']['update_fail'];
                                        unset($_SESSION['error']['update_fail']);
                                    }
                                ?>
                                <div class="form-group">
                                    <label>Tên sản phẩm</label>
                                    <input type="text" name="prd_name" required class="form-control" value="<?php echo $product['prd_name']; ?>"  placeholder="">
                                    <?php 
                                        if(isset($_SESSION['error']['prd_name_error'])) {
                                            echo $_SESSION['error']['prd_name_error'];
                                            unset($_SESSION['error']['prd_name_error']);
                                        }
                                    ?>
                                </div>
                                <div class="form-group">
                                    <label>Giá sản phẩm</label>
                                    <input type="number" name="prd_price" required value="<?php echo $product['prd_price']; ?>" class="form-control">
                                    <?php 
                                        if(isset($_SESSION['error']['prd_price_error'])) {
                                            echo $_SESSION['error']['prd_price_error'];
                                            unset($_SESSION['error']['prd_price_error']);
                                        }
                                    ?>
                                </div>
                                <div class="form-group">
                                    <label>Bảo hành</label>
                                    <input type="text" name="prd_warranty" required value="<?php echo $product['prd_warranty']; ?>" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Phụ kiện</label>
                                    <input type="text" name="prd_accessories" required value="<?php echo $product['prd_accessories']; ?>" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Khuyến mãi</label>
                                    <input type="text" name="prd_promotion" required value="<?php echo $product['prd_promotion']; ?>" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Ảnh sản phẩm</label>
                                    <img src="../../images/product/<?php echo htmlspecialchars($product['prd_image']); ?>" alt="ảnh" width="150"><br><br>
                                    <input type="file" name="prd_image" class="form-control">
                                    <small class="text-muted">Để trống nếu không cập nhật.</small>
                                </div>
                                <div class="form-group">
                                    <label>Tình trạng</label>
                                    <input type="text" name="prd_new" required value="<?php echo $product['prd_new']; ?>" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Danh mục</label>
                                    <select name="cat_id" class="form-control">
                                        <option value=1 <?php if ($product['cat_id'] == 1) echo 'selected'; ?>>Lego City</option>
                                        <option value=2 <?php if ($product['cat_id'] == 2) echo 'selected'; ?>>Creator
                                        </option>
                                        <option value=3 <?php if ($product['cat_id'] == 3) echo 'selected'; ?>>Friends</option>
                                        <option value=4 <?php if ($product['cat_id'] == 4) echo 'selected'; ?>>Star Wars</option>
                                        <option value=5 <?php if ($product['cat_id'] == 5) echo 'selected'; ?>>Technic</option>
                                        <option value=6 <?php if ($product['cat_id'] == 6) echo 'selected'; ?>>Duplo</option>
                                        <option value=7 <?php if ($product['cat_id'] == 7) echo 'selected'; ?>>Architecture</option>
                                        
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Trạng thái</label>
                                    <select name="prd_status" class="form-control">
                                        <option value=1 <?php if ($product['prd_status'] == 1) echo 'selected'; ?>>Còn hàng</option>
                                        <option value=0 <?php if ($product['prd_status'] == 0) echo 'selected'; ?>>Hết hàng</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Sản phẩm nổi bật</label>
                                    <div class="checkbox">
                                        <label>
                                            <input name="prd_featured" type="checkbox" value=1 <?php if ($product['prd_featured'] == 1) echo 'checked'; ?>>Nổi bật
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Mô tả sản phẩm</label>
                                    <textarea name="prd_details" required class="form-control" rows="7"><?php echo $product['prd_details']; ?></textarea>
                                </div>
                                <button name="sbm" type="submit" class="btn btn-primary">Cập nhật</button>
                                <button type="reset" class="btn btn-default">Làm mới</button>
                                <a href="modules/products/product_process.php?action=delete&prd_id=<?php echo $id; ?>" class="btn btn-danger" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này không?');">Xóa sản phẩm</a>
                            </div>
                        </form>
                        </div>
                    </div>
                </div><!-- /.col-->
            </div><!-- /.row -->
		
	</div>	<!--/.main-->	
