<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <h1 class="h3 mb-3">Quản lý đơn hàng</h1>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover my-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(isset($donhang) && is_array($donhang) && count($donhang) > 0): 
                        foreach($donhang as $d): 
                    ?>
                        <tr>
                            <td><?php echo $d["id"]; ?></td>
                            <td><?php echo $d["hoten"] ?? "Khách vãng lai"; ?></td>
                            <td><?php echo date("d/m/Y H:i", strtotime($d["ngay"])); ?></td>
                            <td class="text-danger fw-bold"><?php echo number_format($d["tongtien"]); ?>đ</td>
                            <td>
                                <?php 
                                    $trangthai = $d["trangthai"] ?? 1;
                                    switch($trangthai){
                                        case 1: echo '<span class="badge bg-secondary">Mới đặt</span>'; break;
                                        case 2: echo '<span class="badge bg-info">Đang xử lý</span>'; break;
                                        case 3: echo '<span class="badge bg-success">Đã giao</span>'; break;
                                        case 4: echo '<span class="badge bg-danger">Đã hủy</span>'; break;
                                        default: echo '<span class="badge bg-secondary">Không xác định</span>';
                                    }
                                ?>
                            </td>
                            <td>
                                <a href="index.php?action=chitiet&id=<?php echo $d["id"]; ?>" class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> Xem chi tiết
                                </a>
                            </td>
                        </tr>
                    <?php 
                        endforeach; 
                    else: 
                    ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Chưa có đơn hàng nào.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>