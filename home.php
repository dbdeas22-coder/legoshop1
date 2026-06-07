<?php
include_once "config/database.php";
?>
<!-- Feature Product -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="mb-4"><i class="fas fa-star text-warning"></i> Lego nổi bật</h2>
        <div class="row g-4">
            <?php
            $sqlGetFeatureProducts = "SELECT * FROM product WHERE prd_featured = 1 ORDER BY prd_id DESC LIMIT 6";
            $queryGetFeatureProducts = mysqli_query($conn, $sqlGetFeatureProducts);
            while ($row = mysqli_fetch_assoc($queryGetFeatureProducts)) {
            ?>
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
                                        <i class="fas fa-shopping-cart text-white"></i> Thêm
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
    </div>
</section>

<!-- Latest Product -->
<section class="py-5">
    <div class="container">
        <h2 class="mb-4"><i class="fas fa-clock text-info"></i> Lego mới</h2>
        <div class="row g-4">
            <?php
            $sqlGetLatestProducts = "SELECT * FROM product ORDER BY prd_id DESC LIMIT 6";
            $queryGetLatestProducts = mysqli_query($conn, $sqlGetLatestProducts);
            while ($row = mysqli_fetch_assoc($queryGetLatestProducts)) {
            ?>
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
                                        <i class="fas fa-shopping-cart text-white"></i> Thêm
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
    </div>
</section>