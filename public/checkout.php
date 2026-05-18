<?php include("public/inc/top.php"); ?>

<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bolder text-info">Xác nhận đơn hàng</h2>
        <p class="text-muted">Vui lòng kiểm tra thông tin trước khi đặt hàng</p>
    </div>
    
    <form action="index.php" method="POST" id="checkoutForm">
        <div class="row">
            <!-- Cột trái - Thông tin giao hàng và thanh toán -->
            <div class="col-md-7">
                <!-- Thông tin giao hàng -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-geo-alt"></i> Thông tin giao hàng
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Người nhận <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" 
                                   value="<?php echo $_SESSION['nguoidung']['hoten']; ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" 
                                   value="<?php echo $_SESSION['nguoidung']['sodienthoai']; ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="txtdiachi" rows="3" 
                                      placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố..." required></textarea>
                            <small class="text-muted">Vui lòng nhập địa chỉ đầy đủ để giao hàng chính xác</small>
                        </div>
                    </div>
                </div>

                <!-- Phương thức thanh toán -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-credit-card"></i> Phương thức thanh toán
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- COD -->
                        <div class="form-check mb-3 p-3 border rounded payment-option">
                            <input class="form-check-input" type="radio" name="phuongthucthanhtoan" 
                                   id="cod" value="1" checked>
                            <label class="form-check-label w-100" for="cod">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-cash-coin fs-2 me-3 text-success"></i>
                                    <div>
                                        <strong class="d-block">COD - Thanh toán khi nhận hàng</strong>
                                        <small class="text-muted">Thanh toán bằng tiền mặt khi nhận hàng</small>
                                    </div>
                                </div>
                            </label>
                        </div>

                        <!-- Chuyển khoản -->
                        <div class="form-check mb-3 p-3 border rounded payment-option">
                            <input class="form-check-input" type="radio" name="phuongthucthanhtoan" 
                                   id="bank" value="2">
                            <label class="form-check-label w-100" for="bank">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-bank fs-2 me-3 text-primary"></i>
                                    <div>
                                        <strong class="d-block">Chuyển khoản ngân hàng</strong>
                                        <small class="text-muted">Chuyển khoản qua tài khoản ngân hàng hoặc quét mã QR</small>
                                    </div>
                                </div>
                            </label>
                        </div>

                        <!-- Thông tin chuyển khoản và QR (ẩn mặc định) -->
                        <div id="bank-info" class="alert alert-info" style="display: none;">
                            <h6 class="fw-bold"><i class="bi bi-info-circle"></i> Thông tin chuyển khoản:</h6>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Ngân hàng:</strong> Vietcombank</p>
                                    <p class="mb-1"><strong>Số tài khoản:</strong> 1234567890</p>
                                    <p class="mb-1"><strong>Chủ tài khoản:</strong> CONG TY ABC</p>
                                    <p class="mb-1"><strong>Số tiền:</strong> <span class="text-danger fw-bold"><?php echo number_format($tongthanhtoan ?? tinhtiengiohang()); ?>đ</span></p>
                                    <p class="mb-0"><strong>Nội dung:</strong> <span class="text-primary">[Họ tên] [Số điện thoại]</span></p>
                                    <hr>
                                    <small class="text-muted">
                                        <i class="bi bi-exclamation-triangle text-warning"></i> 
                                        Vui lòng chuyển khoản đúng nội dung để chúng tôi xác nhận nhanh chóng
                                    </small>
                                </div>
                                <div class="col-md-6 text-center">
                                    <p class="fw-bold mb-2">Quét mã QR để thanh toán:</p>
                                    <img src="images/qr.jpg" alt="QR Code" class="img-fluid rounded shadow" style="max-width: 250px;">
                                    <p class="text-muted small mt-2">Quét mã QR bằng ứng dụng ngân hàng</p>
                                </div>
                            </div>
                        </div>

                        <!-- Ví điện tử -->
                       
                        <!-- Thông tin ví điện tử (ẩn mặc định) -->
                        <div id="ewallet-info" class="alert alert-warning" style="display: none;">
                            <p class="mb-0">
                                <i class="bi bi-info-circle"></i> 
                                Bạn sẽ được chuyển đến trang thanh toán của ví điện tử sau khi đặt hàng
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Nút đặt hàng -->
                <div class="d-grid gap-2">
                    <input type="hidden" name="action" value="xulythanhtoan">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="bi bi-check-circle"></i> Hoàn tất đặt hàng
                    </button>
                    <a href="index.php?action=cart" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Quay lại giỏ hàng
                    </a>
                </div>
            </div>

            <!-- Cột phải - Đơn hàng -->
            <div class="col-md-5">
                <div class="card shadow-sm sticky-top" style="top: 20px;">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-bag-check"></i> Đơn hàng của bạn
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($_SESSION['loi_khuyenmai'])): ?>
                            <div class="alert alert-warning py-2"><?php echo $_SESSION['loi_khuyenmai']; unset($_SESSION['loi_khuyenmai']); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($_SESSION['thongbao_khuyenmai'])): ?>
                            <div class="alert alert-success py-2"><?php echo $_SESSION['thongbao_khuyenmai']; unset($_SESSION['thongbao_khuyenmai']); ?></div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mã giảm giá</label>
                            <div class="input-group">
                                <input form="promoForm" class="form-control text-uppercase" name="makhuyenmai" placeholder="Nhập mã">
                                <button form="promoForm" class="btn btn-outline-primary" type="submit">Áp dụng</button>
                            </div>
                            <?php if (!empty($khuyenmai)): ?>
                                <div class="small text-success mt-2">
                                    Đang dùng mã <strong><?php echo htmlspecialchars($khuyenmai['ma']); ?></strong>
                                    <a href="index.php?action=xoakhuyenmai" class="text-danger ms-2">Bỏ mã</a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <ul class="list-group list-group-flush">
                            <?php foreach($giohang as $sp): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-start px-0 border-0">
                                <div class="d-flex">
                                    <img src="<?php echo $sp['hinhanh']; ?>" 
                                         class="rounded me-2" 
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    <div>
                                        <div class="fw-bold"><?php echo $sp['tenmathang']; ?></div>
                                        <small class="text-muted">
                                            SL: <?php echo $sp['soluong']; ?> × <?php echo number_format($sp['giaban']); ?>đ
                                        </small>
                                    </div>
                                </div>
                                <span class="fw-bold"><?php echo number_format($sp['thanhtien']); ?>đ</span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Tạm tính:</span>
                            <span class="fw-bold"><?php echo number_format($tongtruocgiam ?? tinhtiengiohang()); ?>đ</span>
                        </div>
                        <?php if (!empty($tiengiam)): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Giảm giá:</span>
                            <span class="fw-bold text-danger">-<?php echo number_format($tiengiam); ?>đ</span>
                        </div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Phí vận chuyển:</span>
                            <span class="fw-bold text-success">Miễn phí</span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fs-5 fw-bold">TỔNG CỘNG:</span>
                            <span class="fs-4 fw-bold text-danger"><?php echo number_format($tongthanhtoan ?? tinhtiengiohang()); ?>đ</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <form id="promoForm" action="index.php?action=apdungkhuyenmai" method="post"></form>
</div>

<style>
.payment-option {
    cursor: pointer;
    transition: all 0.3s ease;
}

.payment-option:hover {
    background-color: #f8f9fa;
    border-color: #0d6efd !important;
}

.payment-option input[type="radio"]:checked + label {
    color: #0d6efd;
}

.payment-option:has(input[type="radio"]:checked) {
    border-color: #0d6efd !important;
    background-color: #e7f3ff;
}
</style>

<script>
// Hiển thị/ẩn thông tin thanh toán dựa vào lựa chọn
document.addEventListener('DOMContentLoaded', function() {
    const bankRadio = document.getElementById('bank');
    const ewalletRadio = document.getElementById('ewallet');
    const codRadio = document.getElementById('cod');
    const bankInfo = document.getElementById('bank-info');
    const ewalletInfo = document.getElementById('ewallet-info');
    
    // Lắng nghe sự thay đổi của radio buttons
    document.querySelectorAll('input[name="phuongthucthanhtoan"]').forEach(radio => {
        radio.addEventListener('change', function() {
            // Ẩn tất cả thông tin thanh toán
            bankInfo.style.display = 'none';
            ewalletInfo.style.display = 'none';
            
            // Hiển thị thông tin tương ứng
            if (this.value == '2') {
                bankInfo.style.display = 'block';
            } else if (this.value == '3') {
                ewalletInfo.style.display = 'block';
            }
        });
    });
});

// Xác nhận trước khi submit nếu chọn chuyển khoản
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const selectedPayment = document.querySelector('input[name="phuongthucthanhtoan"]:checked').value;
    
    if (selectedPayment == '2') {
        const confirmed = confirm('Bạn đã chuyển khoản xong chưa?\n\nNếu chưa, vui lòng chuyển khoản trước khi đặt hàng để đơn hàng được xử lý nhanh nhất.');
        if (!confirmed) {
            e.preventDefault();
            return false;
        }
    }
});
</script>

<?php include("public/inc/bottom.php"); ?>
