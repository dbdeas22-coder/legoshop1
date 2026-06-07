<?php
function render_product_card($url, $image, $title, $price) {
    ?>
    <div class="col-lg-4 col-md-6 col-sm-12 mx-product">
        <div class="product-item card text-center">
            <a href="<?= htmlspecialchars($url) ?>"><img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($title) ?>"></a>
            <h4><a href="<?= htmlspecialchars($url) ?>"><?= htmlspecialchars($title) ?></a></h4>
            <p>Giá Bán: <span><?= htmlspecialchars($price) ?></span></p>
        </div>
    </div>
    <?php
}
