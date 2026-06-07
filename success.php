<?php if (session_status() === PHP_SESSION_NONE) {
    session_start();
} ?>
                    <!--	Order Success	-->
                    <div id="order-success">
                        <div class="row order-success-wrap">
                            <img src="images/order-success.png" alt="">
                            <div id="order-success-txt" class="col-lg-9 col-md-9 col-sm-12">
                                <h3>bạn đã đặt hàng thành công !</h3>
                                <?php if (!empty($_SESSION['order_success'])): ?>
                                    <p><strong><?php echo htmlspecialchars($_SESSION['order_success']); ?></strong></p>
                                    <?php unset($_SESSION['order_success']); ?>
                                <?php endif; ?>
                                <p>Cảm ơn bạn đã tin tưởng và sử dụng dịch vụ của chúng tôi.</p>
                                <p>Chúng tôi sẽ liên hệ bạn trong vòng <strong>15 phút</strong> và cam kết giao hàng trong vòng <strong>60 phút</strong></p>
                                <p><i class="fa-solid fa-phone-volume"></i> Tư vấn bán hàng <span>03.99.59.1461</span> (08:00-22:00)</p>
                            </div>
                        </div>
                    </div>
                    <!--	End Order Success	-->