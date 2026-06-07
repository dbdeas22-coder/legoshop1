<?php
if (session_status() == PHP_SESSION_NONE) session_start();
// Kết nối DB
require_once dirname(__DIR__, 3) . '/config/database.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM category WHERE cat_id = $id");
$category = mysqli_fetch_assoc($result);

if (!$category) {
    header("Location: index.php?page_layout=category");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update'])) {
        $cat_name = $_POST['cat_name'];

        // Kiểm tra tên danh mục đã tồn tại chưa (trừ chính nó)
        $sqlCheck = "SELECT cat_id FROM category WHERE cat_name='$cat_name' AND cat_id != $id";
        $queryCheck = mysqli_query($conn, $sqlCheck);
        if (mysqli_num_rows($queryCheck) > 0) {
            $error = '<div class="alert alert-danger">Tên danh mục đã tồn tại!</div>';
        } else {
            $sql = "UPDATE category SET cat_name='$cat_name' WHERE cat_id=$id";
            if (mysqli_query($conn, $sql)) {
                echo '<script>window.location.href = "index.php?page_layout=category";</script>';
                exit;
            } else {
                $error = '<div class="alert alert-danger">Cập nhật không thành công!</div>';
            }
        }
    }
} elseif (isset($_GET['delete'])) {
    // Kiểm tra xem danh mục có sản phẩm không
    $sqlCheckProducts = "SELECT COUNT(*) as count FROM product WHERE cat_id = $id";
    $queryCheckProducts = mysqli_query($conn, $sqlCheckProducts);
    $resultCheck = mysqli_fetch_assoc($queryCheckProducts);

    if ($resultCheck['count'] > 0) {
        $error = '<div class="alert alert-danger">Không thể xóa danh mục vì còn sản phẩm!</div>';
    } else {
        $sql = "DELETE FROM category WHERE cat_id=$id";
        if (mysqli_query($conn, $sql)) {
            echo '<script>window.location.href = "index.php?page_layout=category";</script>';
            exit;
        } else {
            $error = '<div class="alert alert-danger">Xóa không thành công!</div>';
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
            <li class="active"><?php echo htmlspecialchars($category['cat_name']); ?></li>
        </ol>
    </div><!--/.row-->

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Danh mục: <?php echo htmlspecialchars($category['cat_name']); ?></h1>
        </div>
    </div><!--/.row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="col-md-8">
                        <?php if(isset($error)) echo $error; ?>
                        <form role="form" method="post">
                            <div class="form-group">
                                <label>Tên danh mục:</label>
                                <input type="text" name="cat_name" required value="<?php echo htmlspecialchars($category['cat_name']); ?>" class="form-control" placeholder="Tên danh mục...">
                            </div>
                            <button type="submit" name="update" class="btn btn-primary">Cập nhật</button>
                            <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Bạn có chắc muốn xóa danh mục này không?');">Xóa danh mục</button>
                    </div>
                    </form>
                </div>
            </div>
        </div><!-- /.col-->
    </div> <!--/.main-->