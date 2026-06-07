<?php
  $conn = mysqli_connect("localhost", "root", "070607", "k17lego_shop");
    if ($conn) {
        mysqli_query($conn,"SET NAMES  'utf8'");
    } else
        die('Kết nối không thành công');
?>


