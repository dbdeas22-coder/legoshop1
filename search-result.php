<?php
$searchQuery = trim($_GET['q'] ?? '');
$escapedQuery = htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8');
$products = [];
include_once "config/database.php";
if (!isset($conn) || !$conn) {
    die('<div class="alert alert-danger">Không thể kết nối đến cơ sở dữ liệu. Vui lòng kiểm tra lại cấu hình.</div>');
}

if ($searchQuery !== '') {
    $searchTerm = '%' . $searchQuery . '%';
    if ($stmt = mysqli_prepare($conn, "SELECT prd_id, prd_name, prd_image, prd_price, prd_status, prd_details FROM product WHERE prd_name LIKE ? OR prd_details LIKE ? OR prd_accessories LIKE ?")) {
        mysqli_stmt_bind_param($stmt, 'sss', $searchTerm, $searchTerm, $searchTerm);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $products[] = $row;
            }
            mysqli_free_result($result);
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!--	List Product	-->
<div class="products">
    <div id="search-result">
        Kết quả tìm kiếm với sản phẩm <span><?= $escapedQuery !== '' ? $escapedQuery : '...' ?></span>
    </div>

    <div class="product-list row">
        <?php if ($searchQuery === '') : ?>
            <div class="col-12">
                <div class="alert alert-warning">Vui lòng nhập từ khóa tìm kiếm.</div>
            </div>
        <?php elseif (empty($products)) : ?>
            <div class="col-12">
                <div class="alert alert-info">Không tìm thấy sản phẩm phù hợp với từ khóa <strong><?= $escapedQuery ?></strong>.</div>
            </div>
        <?php else : ?>
            <?php foreach ($products as $product) : ?>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card h-100 border-0 shadow-sm hover-shadow" style="transition: transform .3s, box-shadow .3s;">
                        <a href="index.php?page=product-detail&prd_id=<?= intval($product['prd_id']) ?>" class="text-decoration-none text-dark">
                            <div style="height: 250px; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa;">
                                <img src="images/product/<?= htmlspecialchars($product['prd_image'], ENT_QUOTES, 'UTF-8') ?>" class="card-img-top" style="max-height: 100%; object-fit: contain;" alt="<?= htmlspecialchars($product['prd_name'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($product['prd_name'], ENT_QUOTES, 'UTF-8') ?></h5>
                                <p class="card-text text-muted text-truncate-2"><?= htmlspecialchars(substr($product['prd_details'], 0, 80), ENT_QUOTES, 'UTF-8') ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-danger fw-bold fs-5"><?= number_format($product['prd_price'], 0, ',', '.') ?>đ</span>
                                    <span class="badge <?= $product['prd_status'] == 1 ? 'bg-success' : 'bg-danger' ?>">
                                        <?= $product['prd_status'] == 1 ? 'Còn hàng' : 'Hết hàng' ?>
                                    </span>
                                </div>
                            </div>
                        </a>
                        <div class="card-footer bg-white border-top">
                            <form method="POST" action="add_to_cart.php" class="d-flex gap-2">
                                <input type="hidden" name="prd_id" value="<?= intval($product['prd_id']) ?>">
                                <input type="hidden" name="add_to_cart" value="1">
                                <input type="hidden" name="quantity" value="1">
                                <?php if (!empty($_SESSION['user_login'])): ?>
                                    <button type="submit" class="btn btn-sm btn-danger flex-grow-1" <?= $product['prd_status'] == 0 ? 'disabled' : '' ?>><i class="fas fa-shopping-cart"></i> Thêm</button>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-sm btn-secondary flex-grow-1 <?= $product['prd_status'] == 0 ? 'disabled' : '' ?>"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a>
                                <?php endif; ?>
                                <a href="index.php?page=product-detail&prd_id=<?= intval($product['prd_id']) ?>" class="btn btn-sm btn-outline-primary flex-grow-1"><i class="fas fa-eye"></i> Xem</a>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<!--	End List Product	-->