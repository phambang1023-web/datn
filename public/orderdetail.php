<?php include("public/inc/top.php"); ?>

<div class="container py-5">
    <a href="index.php?action=xemdonhang" class="btn btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Quay lại danh sách</a>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Chi tiết đơn hàng <?php echo $donhang_hientai["id"]; ?></h5>
                    <span class="badge bg-warning text-dark">
                        <?php 
                            if($donhang_hientai["trangthai"]==1) echo "Mới đặt"; 
                            elseif($donhang_hientai["trangthai"]==2) echo "Đang xử lý";
                            elseif($donhang_hientai["trangthai"]==3) echo "Đã giao";
                            else echo "Đã hủy";
                        ?>
                    </span>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Ngày đặt:</strong> <?php echo date("d/m/Y H:i", strtotime($donhang_hientai["ngay"])); ?></p>
                            <p><strong>Địa chỉ nhận hàng:</strong> <?php echo $donhang_hientai["ghichu"]; ?></p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <?php
                                $tongtruocgiam = isset($donhang_hientai["tongtruocgiam"]) ? (float)$donhang_hientai["tongtruocgiam"] : (float)$donhang_hientai["tongtien"];
                                $tiengiam = isset($donhang_hientai["tiengiam"]) ? (float)$donhang_hientai["tiengiam"] : 0;
                            ?>
                            <div class="mb-1">Tạm tính: <strong><?php echo number_format($tongtruocgiam); ?>đ</strong></div>
                            <?php if ($tiengiam > 0): ?>
                                <div class="mb-1 text-success">
                                    Giảm giá:
                                    <strong>-<?php echo number_format($tiengiam); ?>đ</strong>
                                    <?php if (!empty($donhang_hientai["makhuyenmai"])): ?>
                                        (Mã <?php echo htmlspecialchars($donhang_hientai["makhuyenmai"]); ?>)
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <h4 class="text-danger mb-0">Tổng thanh toán: <?php echo number_format($donhang_hientai["tongtien"]); ?>đ</h4>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th style="width: 100px;">Hình ảnh</th>
                                    <th>Sản phẩm</th>
                                    <th>Đơn giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($chitiet as $ct): ?>
                                <tr>
                                    <td class="text-center">
                                        <img src="<?php echo $ct["hinhanh"]; ?>" alt="" style="width: 60px; height: 60px; object-fit: cover;">
                                    </td>
                                    <td><?php echo $ct["tenmathang"]; ?></td>
                                    <td><?php echo number_format($ct["dongia"]); ?>đ</td>
                                    <td><?php echo $ct["soluong"]; ?></td>
                                    <td class="fw-bold"><?php echo number_format($ct["thanhtien"]); ?>đ</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("public/inc/bottom.php"); ?>
