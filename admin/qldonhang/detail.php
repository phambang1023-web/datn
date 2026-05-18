<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <a href="index.php" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
    <h1 class="h3 mb-3">Chi tiết đơn hàng <?php echo $donhang["id"]; ?></h1>
    
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Thông tin khách hàng</h5>
                </div>
                <div class="card-body">
                    <p><strong>Khách:</strong> <?php echo $donhang["hoten"]; ?></p>
                    <p><strong>Email:</strong> <?php echo $donhang["email"]; ?></p>
                    <p><strong>SĐT:</strong> <?php echo $donhang["sodienthoai"]; ?></p>
                    <p><strong>Địa chỉ:</strong> <?php echo $donhang["ghichu"]; ?></p>
                    
                    <p>
                        <strong>Phương thức thanh toán:</strong>
                        <?php 
                            // Lưu ý: Thay 'phuongthucthanhtoan' bằng tên cột thực tế trong CSDL của bạn
                            $pttt = $donhang["phuongthucthanhtoan"] ?? 1; 
                            switch($pttt){
                                case 1: 
                                    echo '<span class="badge bg-secondary">Tiền mặt (COD)</span>'; 
                                    break;
                                case 2: 
                                    echo '<span class="badge bg-primary">Chuyển khoản</span>'; 
                                    break;
                                case 3: 
                                    echo '<span class="badge bg-warning text-dark">Ví điện tử</span>'; 
                                    break;
                                default: 
                                    echo '<span class="badge bg-light text-dark">Khác</span>';
                            }
                        ?>
                    </p>
                    <p><strong>Ngày đặt:</strong> <?php echo date("d/m/Y H:i", strtotime($donhang["ngay"])); ?></p>
                    <p>
                        <strong>Trạng thái:</strong> 
                        <?php 
                            $trangthai = $donhang["trangthai"] ?? 1;
                            switch($trangthai){
                                case 1: echo '<span class="badge bg-secondary">Mới đặt</span>'; break;
                                case 2: echo '<span class="badge bg-info">Đang xử lý</span>'; break;
                                case 3: echo '<span class="badge bg-success">Đã giao</span>'; break;
                                case 4: echo '<span class="badge bg-danger">Đã hủy</span>'; break;
                            }
                        ?>
                    </p>
                </div>
                <div class="card-footer">
                    <form method="POST" action="index.php?action=capnhat">
                        <input type="hidden" name="id" value="<?php echo $donhang["id"]; ?>">
                        <label class="form-label">Cập nhật trạng thái:</label>
                        <select name="trangthai" class="form-select mb-2">
                            <option value="1" <?php echo ($trangthai==1)?"selected":""; ?>>Mới đặt</option>
                            <option value="2" <?php echo ($trangthai==2)?"selected":""; ?>>Đang xử lý</option>
                            <option value="3" <?php echo ($trangthai==3)?"selected":""; ?>>Đã giao</option>
                            <option value="4" <?php echo ($trangthai==4)?"selected":""; ?>>Đã hủy</option>
                        </select>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle"></i> Cập nhật
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Chi tiết sản phẩm</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Hình ảnh</th>
                                <th>Hàng hóa</th>
                                <th>Đơn giá</th>
                                <th>SL</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($chitiet as $ct): ?>
                            <tr>
                                <td>
                                    <img src="../../<?php echo $ct["hinhanh"]; ?>" alt="" 
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                </td>
                                <td><?php echo $ct["tenmathang"]; ?></td>
                                <td><?php echo number_format($ct["dongia"]); ?>đ</td>
                                <td><?php echo $ct["soluong"]; ?></td>
                                <td><?php echo number_format($ct["thanhtien"]); ?>đ</td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (!empty($donhang["tiengiam"]) && (float)$donhang["tiengiam"] > 0): ?>
                            <tr>
                                <td colspan="4" class="text-end">Tạm tính:</td>
                                <td><?php echo number_format($donhang["tongtruocgiam"]); ?>đ</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end">Giảm giá:</td>
                                <td class="text-danger">-<?php echo number_format($donhang["tiengiam"]); ?>đ</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end fw-bold">Thanh toán:</td>
                                <td class="fw-bold text-danger"><?php echo number_format($donhang["tongtien"]); ?>đ</td>
                            </tr>
                            <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-end fw-bold">TỔNG CỘNG:</td>
                                <td class="fw-bold text-danger"><?php echo number_format($donhang["tongtien"]); ?>đ</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>
