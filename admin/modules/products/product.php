<?php
// 1) Xác thực quyền truy cập ADMIN/STAFF
if (!defined('ADMIN') && !defined('STAFF')) {
    die('Bạn không có quyền truy cập!');
}

// 2) Kết nối CSDL
require_once dirname(__DIR__, 3) . '/config/database.php';
// 3) Lấy trang hiện tại (page) từ URL, nếu không hợp lệ thì mặc định 1
if (isset($_GET['page']) && is_numeric($_GET['page'])) {
    $page = max(1, intval($_GET['page']));
} else {
    $page = 1;
}

// 4) Thiết lập phân trang: số bản ghi trên mỗi trang và offset
$rowsPerPage = 5;
$start = ($page - 1) * $rowsPerPage;

// 5) Truy vấn sản phẩm kèm tên danh mục, theo phân trang
$sqlGetAllProducts = "SELECT p.*, c.cat_name FROM product p LEFT JOIN category c ON p.cat_id = c.cat_id LIMIT $start, $rowsPerPage";
$queryGetAllProducts = mysqli_query($conn, $sqlGetAllProducts);

// 6) Truy vấn tổng số sản phẩm để tính số trang
$sqlGetTotalProducts = "SELECT COUNT(*) AS total FROM product";
$queryGetTotalProducts = mysqli_query($conn, $sqlGetTotalProducts);
$totalRows = mysqli_fetch_assoc($queryGetTotalProducts)['total'];
$totalPages = max(1, ceil($totalRows / $rowsPerPage));
?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><svg class="glyph stroked home">
                        <use xlink:href="#stroked-home"></use>
                    </svg></a></li>
            <li class="active">Danh sách sản phẩm</li>
        </ol>
    </div>
    <!--/.row-->

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Danh sách sản phẩm</h1>
        </div>
    </div>
    <!--/.row-->
    <div id="toolbar" class="btn-group">
        <a href="index.php?page_layout=add_product" class="btn btn-success">
            <i class="glyphicon glyphicon-plus"></i> Thêm sản phẩm
        </a>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <table data-toolbar="#toolbar" class="table" data-toggle="table">
                        <thead>
                            <tr>
                                <th data-field="id" data-sortable="true">ID</th>
                                <th data-field="name" data-sortable="true">Tên sản phẩm</th>
                                <th data-field="price" data-sortable="true">Giá</th>
                                <th>Ảnh sản phẩm</th>
                                <th>Trạng thái</th>
                                <th>Danh mục</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($queryGetAllProducts) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($queryGetAllProducts)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['prd_id']); ?></td>
                                        <td><?php echo htmlspecialchars($row['prd_name']); ?></td>
                                        <td><?php echo htmlspecialchars(number_format($row['prd_price'], 0, ',', '.')); ?> đ</td>
                                        <td style="text-align: center" id="product-img"><img width="90" height="120" src="../images/product/<?php echo htmlspecialchars($row['prd_image']); ?>" alt=""></td>
                                        <td><?php echo ($row['prd_status'] == 1) ? '<span class="label label-success">Còn hàng</span>' : '<span class="label label-danger">Hết hàng</span>'; ?></td>
                                        <td><?php echo htmlspecialchars($row['cat_name']); ?></td>
                                        <td class="form-group">
                                            <a href="index.php?page_layout=edit_product&id=<?php echo urlencode($row['prd_id']); ?>" class="btn btn-primary"><i class="glyphicon glyphicon-pencil"></i></a>
                                            <a href="modules/products/product_process.php?action=delete&prd_id=<?php echo urlencode($row['prd_id']); ?>" class="btn btn-danger" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này không?');"><i class="glyphicon glyphicon-remove"></i></a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center">Chưa có sản phẩm nào.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="panel-footer">
                    <nav aria-label="Page navigation example">
                        <ul class="pagination">
                            <li class="page-item<?php echo ($page <= 1 ? ' disabled' : ''); ?>"><a class="page-link" href="index.php?page_layout=product&page=<?php echo max(1, $page - 1); ?>">&laquo;</a></li>
                            <?php
                            for ($i = 1; $i <= $totalPages; $i++) {
                                if ($i == $page) {
                                    echo '<li class="page-item active disabled"><a class="page-link" href="#">' . $i . '</a></li>';
                                } else {
                                    echo '<li class="page-item"><a class="page-link" href="index.php?page_layout=product&page=' . $i . '">' . $i . '</a></li>';
                                }
                            }
                            ?>
                            <li class="page-item<?php echo ($page >= $totalPages ? ' disabled' : ''); ?>"><a class="page-link" href="index.php?page_layout=product&page=<?php echo min($totalPages, $page + 1); ?>">&raquo;</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!--/.row-->
</div>
<!--/.main-->