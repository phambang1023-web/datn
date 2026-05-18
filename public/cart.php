<?php include("public/inc/top.php"); ?>

<form action="index.php" method="GET">
    <?php if (!empty($_SESSION['loi_giohang'])): ?>
        <div class="alert alert-warning">
            <?php echo $_SESSION['loi_giohang']; unset($_SESSION['loi_giohang']); ?>
        </div>
    <?php endif; ?>

    <?php if(demhangtronggio() == 0): ?>
        <div class="text-center p-5">
            <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" fill="currentColor" class="bi bi-cart-x text-muted" viewBox="0 0 16 16">
                <path d="M7.354 5.646a.5.5 0 1 0-.708.708L7.793 7.5 6.646 8.646a.5.5 0 1 0 .708.708L8.5 8.207l1.146 1.147a.5.5 0 0 0 .708-.708L9.207 7.5l1.147-1.146a.5.5 0 0 0-.708-.708L8.5 6.793 7.354 5.646z"/>
                <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.604 1.757 6.86c.07.266.26.47.514.578l8.288 2.528a.5.5 0 0 0 .624-.492l1.083-6.155a.5.5 0 0 0-.492-.624l-8.288-2.528a.5.5 0 0 0-.578.514L2.21 5H1.5a.5.5 0 0 0 0 1h.691l.21-1.039L3.02 3.5h9.63l-1.02 5.694-7.48 2.272L3.63 4H.5a.5.5 0 0 0-.5-.5zM3.14 5l1.25 6.17A.5.5 0 0 0 4.9 11.569l7.48-2.272.545-3.078H3.14zM4 14.5a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm7 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
            </svg>
            <h2 class="text-info mt-3">Giỏ hàng rỗng</h2>
            <p class="text-muted fs-5">Bạn chưa thêm sản phẩm nào vào giỏ.</p>
            <a href="index.php" class="btn btn-primary btn-lg rounded-pill px-4">
                <i class="bi bi-shop"></i> Bắt đầu mua sắm
            </a>
        </div>

    <?php else: ?>
        
        <div class="container py-4">
            <h2 class="text-info mb-4">
                <i class="bi bi-cart3"></i> Giỏ hàng của bạn
            </h2> 	

            <div class="row g-4">
                <!-- Danh sách sản phẩm -->
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <!-- Header bảng (chỉ hiện trên desktop) -->
                            <div class="d-none d-lg-flex row fw-bold text-muted mb-2 border-bottom pb-2">
                                <div class="col-md-5">Sản phẩm</div>
                                <div class="col-md-2 text-center">Đơn giá</div>
                                <div class="col-md-3 text-center">Số lượng</div>
                                <div class="col-md-2 text-end">Tạm tính</div>
                            </div>

                            <!-- Danh sách sản phẩm -->
                            <?php foreach($giohang as $id => $mh): ?>
                                <div class="row d-flex align-items-center py-3 border-bottom">
                                    <!-- Hình ảnh và tên sản phẩm -->
                                    <div class="col-12 col-lg-5 d-flex align-items-center mb-3 mb-lg-0">
                                        <a href="index.php?action=detail&id=<?php echo $id; ?>">
                                            <img src="<?php echo htmlspecialchars($mh["hinhanh"]); ?>" 
                                                 class="img-fluid rounded shadow-sm" 
                                                 alt="<?php echo htmlspecialchars($mh["tenmathang"]); ?>" 
                                                 style="width: 80px; height: 80px; object-fit: cover;">
                                        </a>
                                        <div class="ms-3">
                                            <a href="index.php?action=detail&id=<?php echo $id; ?>" 
                                               class="text-decoration-none text-dark h6 mb-1 d-block">
                                                <?php echo htmlspecialchars($mh["tenmathang"]); ?>
                                            </a>
                                            <a href="index.php?action=xoamotmathang&id=<?php echo $id; ?>" 
                                               class="text-danger text-decoration-none small">
                                                <i class="bi bi-trash"></i> Xóa
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Đơn giá -->
                                    <div class="col-4 col-lg-2 text-lg-center">
                                        <span class="d-lg-none small text-muted">Giá: </span>
                                        <span class="fw-bold"><?php echo number_format($mh["giaban"]); ?>đ</span>
                                    </div>

                                    <!-- Số lượng -->
                                    <div class="col-4 col-lg-3 text-lg-center">
                                        <div class="input-group input-group-sm" style="width: 120px; margin: 0 auto;">
                                            <button class="btn btn-outline-secondary" type="button" 
                                                    onclick="this.parentNode.querySelector('input[type=number]').stepDown()">
                                                <i class="bi bi-dash"></i>
                                            </button>
                                            <input type="number" class="form-control text-center" 
                                                   name="mh[<?php echo $id; ?>]" 
                                                   value="<?php echo $mh["soluong"];?>" 
                                                   min="1" 
                                                   max="<?php echo $mh["soluongton"]; ?>"
                                                   aria-label="Số lượng">
                                            <button class="btn btn-outline-secondary" type="button" 
                                                    onclick="this.parentNode.querySelector('input[type=number]').stepUp()">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </div>
                                        <div class="small text-muted mt-1">
                                            Còn <?php echo $mh["soluongton"]; ?> sản phẩm
                                        </div>
                                    </div>

                                    <!-- Tạm tính -->
                                    <div class="col-4 col-lg-2 text-end">
                                        <span class="d-lg-none small text-muted">Tạm tính: </span>
                                        <span class="fw-bold text-dark fs-5"><?php echo number_format($mh["thanhtien"]); ?>đ</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <!-- Nút hành động -->
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="index.php" class="btn btn-outline-primary">
                                    <i class="bi bi-arrow-left"></i> Tiếp tục mua sắm
                                </a>
                                <button type="submit" name="action" value="capnhatgio" class="btn btn-warning">
                                    <i class="bi bi-arrow-repeat"></i> Cập nhật giỏ hàng
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tổng đơn hàng -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0" style="position: sticky; top: 20px;">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-calculator"></i> Tổng đơn hàng
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Tạm tính:</span>
                                <span class="fw-bold"><?php echo number_format(tinhtiengiohang()); ?>đ</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Phí vận chuyển:</span>
                                <span class="fw-bold text-success">Miễn phí</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fs-4 fw-bold text-danger mb-3">
                                <span>Tổng cộng:</span>
                                <span><?php echo number_format(tinhtiengiohang()); ?>đ</span>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" name="action" value="thanhtoan" class="btn btn-success btn-lg">
                                    <i class="bi bi-credit-card"></i> Thanh toán
                                </button>
                                <a href="index.php?action=xoagiohang" class="btn btn-outline-danger"
                                   onclick="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?');">
                                    <i class="bi bi-trash"></i> Xóa toàn bộ
                                </a>
                            </div>

                            <!-- Thông tin thêm -->
                            <div class="alert alert-light mt-3 mb-0">
                                <small class="text-muted">
                                    <i class="bi bi-shield-check text-success"></i> 
                                    <strong>Mua hàng an toàn</strong><br>
                                    <i class="bi bi-truck text-info"></i> 
                                    Giao hàng toàn quốc<br>
                                    <i class="bi bi-arrow-repeat text-warning"></i> 
                                    Đổi trả trong 7 ngày
                                </small>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    <?php endif; ?>
</form>

<?php include("public/inc/bottom.php"); ?>
