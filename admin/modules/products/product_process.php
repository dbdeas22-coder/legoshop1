<?php
session_start();
// Kết nối đến CSDL
require_once dirname(__DIR__, 3) . '/config/database.php';
$isConfirmed = true;
$_SESSION['error'] = array();

// Xử lý cập nhật sản phẩm
if ($_GET['action'] == 'update') {
    $prd_id = $_GET['prd_id'];

    // Lấy dữ liệu từ POST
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

    // Validation cơ bản
    if (empty($prd_name)) {
        $_SESSION['error']['prd_name_error'] = '<span class="text-danger">Tên sản phẩm không được để trống!</span>';
        $isConfirmed = false;
    }
    if (empty($prd_price) || !is_numeric($prd_price)) {
        $_SESSION['error']['prd_price_error'] = '<span class="text-danger">Giá sản phẩm phải là số và không được để trống!</span>';
        $isConfirmed = false;
    }

    if (!$isConfirmed) {
        header("Location: /demo_shop/admin/index.php?page_layout=edit_product&id=$prd_id");
        exit;
    } else {
        // Upload ảnh nếu có
        $prd_image_update = '';
        if (isset($_FILES['prd_image']) && $_FILES['prd_image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg','jpeg','png','gif'];
            $fileName = basename($_FILES['prd_image']['name']);
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            if (in_array($fileExt, $allowed)) {
                $targetDir = '../../../images/product/';
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                $newFileName = uniqid('prd_', true) . '.' . $fileExt;
                $targetFile = $targetDir . $newFileName;
                if (move_uploaded_file($_FILES['prd_image']['tmp_name'], $targetFile)) {
                    // Xóa file ảnh cũ nếu có
                    $oldImageQuery = mysqli_query($conn, "SELECT prd_image FROM product WHERE prd_id=$prd_id");
                    if ($oldImageQuery && mysqli_num_rows($oldImageQuery) > 0) {
                        $oldImageRow = mysqli_fetch_assoc($oldImageQuery);
                        $oldImage = $oldImageRow['prd_image'];
                        if ($oldImage && $oldImage !== $newFileName) {
                            $oldPath = $targetDir . $oldImage;
                            if (file_exists($oldPath)) {
                                @unlink($oldPath);
                            }
                        }
                    }
                    $prd_image_update = $newFileName;
                }
            }
        }

        // Cập nhật sản phẩm
        $sql = "UPDATE product SET cat_id='$cat_id', prd_name='$prd_name', prd_price='$prd_price', prd_warranty='$prd_warranty', prd_accessories='$prd_accessories', prd_new='$prd_new', prd_promotion='$prd_promotion', prd_status='$prd_status', prd_featured='$prd_featured', prd_details='$prd_details'";
        if ($prd_image_update !== '') {
            $sql .= ", prd_image='$prd_image_update'";
        }
        $sql .= " WHERE prd_id=$prd_id";

        if (mysqli_query($conn, $sql)) {
            header('Location: /demo_shop/admin/index.php?page_layout=product');
            exit;
        } else {
            $_SESSION['error']['update_fail'] = '<div class="alert alert-danger">Cập nhật không thành công!</div>';
            header("Location: /demo_shop/admin/index.php?page_layout=edit_product&id=$prd_id");
            exit;
        }
    }
}

// Xử lý xóa sản phẩm
if ($_GET['action'] == 'delete') {
    $prd_id = $_GET['prd_id'];

    // Xóa sản phẩm
    $sql = "DELETE FROM product WHERE prd_id=$prd_id";

    if (mysqli_query($conn, $sql)) {
        header('Location: /demo_shop/admin/index.php?page_layout=product');
        exit;
    } else {
        $_SESSION['error']['delete_fail'] = '<div class="alert alert-danger">Xóa không thành công!</div>';
        header("Location: /demo_shop/admin/index.php?page_layout=product");
        exit;
    }
}
?>