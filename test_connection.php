<?php
include_once 'config/database.php';
if ($conn) {
    echo "Kết nối thành công!";
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM product");
    $row = mysqli_fetch_assoc($result);
    echo " Có " . $row['total'] . " sản phẩm.";
} else {
    echo "Kết nối thất bại!";
}
?>