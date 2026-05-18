<?php include("public/inc/top.php"); ?>

<div class="container py-5">
    <h3 class="mb-4 text-info">Lịch sử đơn hàng của bạn</h3>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <?php if(count($donhang) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($donhang as $d): ?>
                        <tr>
                            <td><?php echo $d["id"]; ?></td>
                            <td><?php echo date("d/m/Y H:i", strtotime($d["ngay"])); ?></td>
                            <td class="text-danger fw-bold"><?php echo number_format($d["tongtien"]); ?>đ</td>
                            <td>
                                <?php 
                                    switch($d["trangthai"]){
                                        case 1: echo '<span class="badge bg-secondary">Mới đặt</span>'; break;
                                        case 2: echo '<span class="badge bg-info">Đang xử lý</span>'; break;
                                        case 3: echo '<span class="badge bg-success">Đã giao</span>'; break;
                                        case 4: echo '<span class="badge bg-danger">Đã hủy</span>'; break;
                                    }
                                ?>
                            </td>
                            <td>
                                <a href="index.php?action=chitietdonhang&id=<?php echo $d["id"]; ?>" class="btn btn-sm btn-outline-primary">Xem</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="text-center p-4">
                    <p class="text-muted">Bạn chưa có đơn hàng nào.</p>
                    <a href="index.php" class="btn btn-primary">Mua sắm ngay</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include("public/inc/bottom.php"); ?>