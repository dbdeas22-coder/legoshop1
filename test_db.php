<?php
include_once "config/database.php";

$query = "SELECT * FROM category";
$result = mysqli_query($conn, $query);

echo "Categories:\n";
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['cat_id'] . ": " . $row['cat_name'] . "\n";
}

$query2 = "SELECT prd_name FROM product LIMIT 5";
$result2 = mysqli_query($conn, $query2);

echo "\nFirst 5 products:\n";
while ($row = mysqli_fetch_assoc($result2)) {
    echo $row['prd_name'] . "\n";
}
