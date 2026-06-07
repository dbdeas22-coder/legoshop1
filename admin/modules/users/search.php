<?php
// 1) Xác thực quyền truy cập ADMIN/STAFF
if (!defined('ADMIN') && !defined('STAFF')) {
    die('Bạn không có quyền truy cập!');
}

// 2) Kết nối CSDL
require_once dirname(__DIR__, 3) . '/config/database.php';

// 3) Lấy từ khóa tìm kiếm
$keyword = '';
$scope = isset($_GET['scope']) ? $_GET['scope'] : 'product';
if (isset($_GET['q'])) {
    $keyword = trim($_GET['q']);
}
$escaped = mysqli_real_escape_string($conn, $keyword);

// 4) Nếu không có từ khóa, hiển thị thông báo
?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><svg class="glyph stroked home">
                        <use xlink:href="#stroked-home"></use>
                    </svg></a></li>
            <li class="active">Kết quả tìm kiếm</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Kết quả tìm kiếm: <?php echo htmlspecialchars($keyword); ?></h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <?php if ($keyword === ''): ?>
                        <div class="alert alert-info">Vui lòng nhập từ khóa tìm kiếm.</div>
                    <?php else:
                        // 5) Tìm kiếm trong bảng product (tên và mô tả)
                        $sql = "SELECT p.*, c.cat_name FROM product p LEFT JOIN category c ON p.cat_id = c.cat_id WHERE p.prd_name LIKE '%$escaped%' OR p.prd_details LIKE '%$escaped%' LIMIT 100";
                        $res = mysqli_query($conn, $sql);
                        if ($res && mysqli_num_rows($res) > 0): ?>
                            <table class="table" data-toggle="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Tên</th>
                                        <th>Giá</th>
                                        <th>Ảnh</th>
                                        <th>Trạng thái</th>
                                        <th>Danh mục</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($res)): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['prd_id']); ?></td>
                                            <td><?php echo htmlspecialchars($row['prd_name']); ?><br><small><?php echo htmlspecialchars(mb_strimwidth($row['prd_details'], 0, 120, '...')); ?></small></td>
                                            <td><?php echo htmlspecialchars(number_format($row['prd_price'], 0, ',', '.')); ?> đ</td>
                                            <td style="text-align:center"><img width="80" height="100" src="../images/product/<?php echo htmlspecialchars($row['prd_image']); ?>" alt=""></td>
                                            <td><?php echo ($row['prd_status'] == 1) ? '<span class="label label-success">Còn hàng</span>' : '<span class="label label-danger">Hết hàng</span>'; ?></td>
                                            <td><?php echo htmlspecialchars($row['cat_name']); ?></td>
                                            <td>
                                                <a href="index.php?page_layout=edit_product&id=<?php echo urlencode($row['prd_id']); ?>" class="btn btn-primary btn-sm"><i class="glyphicon glyphicon-pencil"></i></a>
                                                <a href="modules/products/product_process.php?action=delete&prd_id=<?php echo urlencode($row['prd_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này không?');"><i class="glyphicon glyphicon-remove"></i></a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="alert alert-warning">Không tìm thấy kết quả phù hợp với từ khóa <strong><?php echo htmlspecialchars($keyword); ?></strong>.</div>
                        <?php endif; 
                    endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!--/.main-->
