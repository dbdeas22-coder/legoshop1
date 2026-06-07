<?php
session_start();
// Kết nối đến CSDL
// Kết nối DB
require_once dirname(__DIR__, 3) . '/config/database.php';

// Kiểm tra xem đã bấm nút thêm mới hay chưa?
if($_GET['action'] == 'create') {
    if(empty($_POST['cat_name'])) {
        $_SESSION['error']['cat_name_create_error'] = '<span class="text-danger">Tên danh mục không được để trống!</span>';
        $isConfirmed = false;
    }else{
        $cat_name = $_POST['cat_name'];
        $_SESSION['old_value']['cat_name_create'] = $_POST['cat_name'];
    }

    if(!$isConfirmed) {
        header("Location: /demo_shop/admin/index.php?page_layout=add_category");
    }else{
        //Kiểm tra tên danh mục vừa nhập đã tồn tại hay chưa?
        $sqlGetCategoryByName = "SELECT cat_id FROM category WHERE cat_name='$cat_name'";
        $queryGetCategoryByName = mysqli_query($conn, $sqlGetCategoryByName);
        if(mysqli_num_rows($queryGetCategoryByName) > 0) {
            $_SESSION['error']['insert_fail'] = '<div class="alert alert-danger">Tên danh mục đã tồn tại!</div>';
            header("Location: /demo_shop/admin/index.php?page_layout=add_category");
        }else{
            //Thêm bản ghi mới
            $sqlInsert = "INSERT INTO category(cat_name) VALUES ('$cat_name')";
            if(mysqli_query($conn, $sqlInsert)) {
                header('Location: /demo_shop/admin/index.php?page_layout=category');
            }else{
                $_SESSION['error']['insert_fail'] = '<div class="alert alert-danger">Thêm không thành công!</div>';
                header("Location: /demo_shop/admin/index.php?page_layout=add_category");
            }
        }
        
    }
}

// Xử lý cập nhật danh mục
if ($_GET['action'] == 'update') {
    $cat_id = $_GET['cat_id'];

    // Lấy dữ liệu từ POST
    $cat_name = $_POST['cat_name'];

    // Validation cơ bản
    if (empty($cat_name)) {
        $_SESSION['error']['cat_name_error'] = '<span class="text-danger">Tên danh mục không được để trống!</span>';
        $isConfirmed = false;
    }

    if (!$isConfirmed) {
        header("Location: /demo_shop/admin/index.php?page_layout=edit_category&id=$cat_id");
        exit;
    } else {
        // Kiểm tra tên danh mục đã tồn tại chưa (trừ chính nó)
        $sqlCheck = "SELECT cat_id FROM category WHERE cat_name='$cat_name' AND cat_id != $cat_id";
        $queryCheck = mysqli_query($conn, $sqlCheck);
        if (mysqli_num_rows($queryCheck) > 0) {
            $_SESSION['error']['update_fail'] = '<div class="alert alert-danger">Tên danh mục đã tồn tại!</div>';
            header("Location: /demo_shop/admin/index.php?page_layout=edit_category&id=$cat_id");
            exit;
        } else {
            // Cập nhật danh mục
            $sql = "UPDATE category SET cat_name='$cat_name' WHERE cat_id=$cat_id";

            if (mysqli_query($conn, $sql)) {
                header('Location: /demo_shop/admin/index.php?page_layout=category');
                exit;
            } else {
                $_SESSION['error']['update_fail'] = '<div class="alert alert-danger">Cập nhật không thành công!</div>';
                header("Location: /demo_shop/admin/index.php?page_layout=edit_category&id=$cat_id");
                exit;
            }
        }
    }
}

// Xử lý xóa danh mục
if ($_GET['action'] == 'delete') {
    $cat_id = $_GET['cat_id'];

    // Kiểm tra xem danh mục có sản phẩm không
    $sqlCheckProducts = "SELECT COUNT(*) as count FROM product WHERE cat_id = $cat_id";
    $queryCheckProducts = mysqli_query($conn, $sqlCheckProducts);
    $result = mysqli_fetch_assoc($queryCheckProducts);

    if ($result['count'] > 0) {
        $_SESSION['error']['delete_fail'] = '<div class="alert alert-danger">Không thể xóa danh mục vì còn sản phẩm!</div>';
        header("Location: /demo_shop/admin/index.php?page_layout=category");
        exit;
    } else {
        // Xóa danh mục
        $sql = "DELETE FROM category WHERE cat_id=$cat_id";

        if (mysqli_query($conn, $sql)) {
            header('Location: /demo_shop/admin/index.php?page_layout=category');
            exit;
        } else {
            $_SESSION['error']['delete_fail'] = '<div class="alert alert-danger">Xóa không thành công!</div>';
            header("Location: /demo_shop/admin/index.php?page_layout=category");
            exit;
        }
    }
}
?>