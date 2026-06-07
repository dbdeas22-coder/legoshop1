<?php
include_once "config/database.php";

// Map page name to category
$pageToCategory = [
    'creator' => 'Creator',
    'technic' => 'Technic',
    'starwars' => 'Star Wars',
    'city' => 'City',
    'friends' => 'Friends',
    'architecture' => 'Architecture',
    'duplo' => 'Duplo'
];

$cat_id = null;
$cat_name = null;

// Lấy cat_id theo cat_type hoặc cat_id parameter
if (isset($_GET['cat_id'])) {
    $cat_id = intval($_GET['cat_id']);
    // Lấy tên category
    $sqlGetCat = "SELECT * FROM category WHERE cat_id = $cat_id";
    $queryGetCat = mysqli_query($conn, $sqlGetCat);
    if ($result = mysqli_fetch_assoc($queryGetCat)) {
        $cat_name = $result['cat_name'];
    }
} elseif (isset($_GET['cat_type']) && isset($pageToCategory[$_GET['cat_type']])) {
    // Nếu là cat_type
    $cat_name = $pageToCategory[$_GET['cat_type']];
}

if (!$cat_id && $cat_name) {
    // Lấy cat_id bằng tên category
    $sqlGetCat = "SELECT * FROM category WHERE cat_name = '" . mysqli_real_escape_string($conn, $cat_name) . "'";
    $queryGetCat = mysqli_query($conn, $sqlGetCat);
    if ($result = mysqli_fetch_assoc($queryGetCat)) {
        $cat_id = $result['cat_id'];
    }
}

$query = null;

if ($cat_id) {
    $sql = "SELECT * FROM product WHERE cat_id = $cat_id";
    $query = mysqli_query($conn, $sql);
    $productCount = mysqli_num_rows($query);
} else {
    $productCount = 0;
}
?>
<section class="py-5">
    <div class="container">
        <div class="mb-4">
            <h2><?= htmlspecialchars($cat_name ?? 'Danh mục') ?></h2>
            <p class="text-muted">Tổng cộng <?= $productCount ?> sản phẩm</p>
        </div>

        <?php if ($productCount > 0): ?>
            <div class="row g-4">
                <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="card h-100 border-0 shadow-sm hover-shadow" style="transition: transform .3s, box-shadow .3s;">
                            <a href="index.php?page=product-detail&prd_id=<?= $row['prd_id'] ?>" class="text-decoration-none text-dark">
                                <div style="height: 250px; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa;">
                                    <img src="images/product/<?= htmlspecialchars($row['prd_image']) ?>" class="card-img-top" style="max-height: 100%; object-fit: contain;" alt="<?= htmlspecialchars($row['prd_name']) ?>">
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($row['prd_name']) ?></h5>
                                    <p class="card-text text-muted text-truncate-2"><?= htmlspecialchars(substr($row['prd_details'], 0, 80)) ?>...</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-danger fw-bold fs-5"><?= number_format($row['prd_price'], 0, ',', '.') ?>đ</span>
                                        <span class="badge <?= $row['prd_status'] == 1 ? 'bg-success' : 'bg-danger' ?>"><?= $row['prd_status'] == 1 ? 'Còn hàng' : 'Hết hàng' ?></span>
                                    </div>
                                </div>
                            </a>
                            <div class="card-footer bg-white border-top">
                                <form method="POST" action="add_to_cart.php" class="d-flex gap-2">
                                    <input type="hidden" name="prd_id" value="<?= $row['prd_id'] ?>">
                                    <input type="hidden" name="add_to_cart" value="1">
                                    <input type="hidden" name="quantity" value="1">
                                    <?php if (!empty($_SESSION['user_login'])): ?>
                                        <button type="submit" class="btn btn-sm btn-danger flex-grow-1" <?= $row['prd_status'] == 0 ? 'disabled' : '' ?>>
                                            <i class="fas fa-shopping-cart"></i> Thêm
                                        </button>
                                    <?php else: ?>
                                        <a href="login.php" class="btn btn-sm btn-secondary flex-grow-1 <?= $row['prd_status'] == 0 ? 'disabled' : '' ?>">
                                            <i class="fas fa-sign-in-alt"></i> Đăng nhập
                                        </a>
                                    <?php endif; ?>
                                    <a href="index.php?page=product-detail&prd_id=<?= $row['prd_id'] ?>" class="btn btn-sm btn-outline-primary flex-grow-1">
                                        <i class="fas fa-eye"></i> Xem
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle"></i> Không có sản phẩm trong danh mục này
            </div>
        <?php endif; ?>
    </div>
</section>