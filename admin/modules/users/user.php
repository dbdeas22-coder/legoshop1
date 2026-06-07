<?php
// 1) Kiểm tra quyền truy cập: chỉ ADMIN hoặc STAFF mới được vào
if (!defined('ADMIN') && !defined('STAFF')) {
    header("Location: 403.php");
    exit();
}

// 2) Kết nối đến CSDL (file config chứa $conn)
require_once dirname(__DIR__, 3) . '/config/database.php';

// Xóa user nếu có delete_id
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM users WHERE users_id = $delete_id");
    echo '<script>window.location.href = "index.php?page_layout=user";</script>';
    exit;
}

// 3) Lấy tham số page từ URL, bảo đảm luôn số và >= 1
if (isset($_GET['page']) && is_numeric($_GET['page'])) {
    $page = max(1, intval($_GET['page'])); // trang hiện tại
} else {
    $page = 1; // mặc định trang 1
}

// 4) Cấu hình phân trang
$rowsPerPage = 5; // số bản ghi trên mỗi trang
$start = ($page - 1) * $rowsPerPage; // offset cho LIMIT

// 5) Lấy dữ liệu người dùng theo phân trang
$sqlGetAllUsers = "SELECT * FROM users LIMIT $start, $rowsPerPage";
$queryGetAllUsers = mysqli_query($conn, $sqlGetAllUsers);

// 6) Lấy tổng số người dùng để tính số trang
$sqlGetTotalUsers = "SELECT COUNT(*) AS total FROM users";
$queryGetTotalUsers = mysqli_query($conn, $sqlGetTotalUsers);
$resultGetTotalRecords = mysqli_fetch_assoc($queryGetTotalUsers);
$totalRows = $resultGetTotalRecords['total'];
$totalPages = ceil($totalRows / $rowsPerPage);

$sqlGetAllUsers = "SELECT * FROM users" . " LIMIT $start, $rowsPerPage";
//thực thi truy vấn
$queryGetAllUsers = mysqli_query($conn, $sqlGetAllUsers);

//truy vấn để lấy tổng số bản ghi của bảng users
$sqlGetTotalUsers = "SELECT COUNT(*) AS total FROM users";
$queryGetTotalUsers = mysqli_query($conn, $sqlGetTotalUsers);
$resultGetTotalRecords = mysqli_fetch_assoc($queryGetTotalUsers);
$totalRows = $resultGetTotalRecords['total'];
//Tổng số trang
$totalPages = ceil($totalRows / $rowsPerPage);

?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><svg class="glyph stroked home">
                        <use xlink:href="#stroked-home"></use>
                    </svg></a></li>
            <li class="active">Danh sách thành viên</li>
        </ol>
    </div><!--/.row-->

    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Danh sách thành viên</h1>
        </div>
    </div><!--/.row-->
    <div id="toolbar" class="btn-group">
        <a href="index.php?page_layout=add_user" class="btn btn-success">
            <i class="glyphicon glyphicon-plus"></i> Thêm thành viên
        </a>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <?php 
            if(isset($_SESSION['error']['update_fail'])) {
                echo $_SESSION['error']['update_fail'];
                unset($_SESSION['error']['update_fail']);
            }
            ?>
            <div class="panel panel-default">
                <div class="panel-body">
                    <table
                        data-toolbar="#toolbar"
                        data-toggle="table">

                        <thead>
                            <tr>
                                <th data-field="id" data-sortable="true">ID</th>
                                <th data-field="name" data-sortable="true">Họ & Tên</th>
                                <th data-field="price" data-sortable="true">Email</th>
                                <th>Quyền</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($rows = mysqli_fetch_array($queryGetAllUsers)) {
                            ?>
                                <tr>
                                    <td> <?php echo $rows['users_id']; ?></td>
                                    <td> <?php echo $rows['user_full']; ?></td>
                                    <td> <?php echo $rows['user_mail']; ?></td>
                                    <td>
                                        <?php
                                        if ($rows['user_level'] == 1) {
                                            echo '<span class="label label-danger">Quản trị viên</span>';
                                        } else {
                                            echo '<span class="label label-info">Thành viên</span>';
                                        }
                                        ?>
                                    </td>

                                    <td class="form-group">
                                        <a href="index.php?page_layout=edit_user&id=<?php echo urlencode($rows['users_id']); ?>" class="btn btn-primary"><i class="glyphicon glyphicon-pencil"></i></a>
                                        <a href="index.php?page_layout=user&delete_id=<?php echo urlencode($rows['users_id']); ?>" class="btn btn-danger" onclick="return confirm('Bạn có chắc muốn xóa thành viên này không?');"><i class="glyphicon glyphicon-remove"></i></a>
                                    </td>
                                </tr>
                            <?php } ?>

                        </tbody>
                    </table>
                </div>
                <div class="panel-footer">
                    <nav aria-label="Page navigation example">
                        <ul class="pagination">
                            <li class="page-item<?php echo ($page <= 1 ? ' disabled' : ''); ?>"><a class="page-link" href="index.php?page_layout=user&page=<?php echo max(1, $page - 1); ?>">&laquo;</a></li>
                            <?php
                            for ($i = 1; $i <= $totalPages; $i++) {
                                if ($i == $page) {
                                    echo '<li class="page-item active disabled"><a class="page-link" href="#">' . $i . '</a></li>';
                                } else {
                                    echo '<li class="page-item"><a class="page-link" href="index.php?page_layout=user&page=' . $i . '">' . $i . '</a></li>';
                                }
                            }
                            ?>
                            <li class="page-item<?php echo ($page >= $totalPages ? ' disabled' : ''); ?>"><a class="page-link" href="index.php?page_layout=user&page=<?php echo min($totalPages, $page + 1); ?>">&raquo;</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div><!--/.row-->
</div> <!--/.main-->

<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/bootstrap-table.js"></script>