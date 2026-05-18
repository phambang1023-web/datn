<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <h1 class="h3 mb-3">Thống kê doanh thu</h1>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <!-- Form chọn năm -->
                    <form action="index.php" method="GET" class="d-flex" style="max-width: 300px;">
                        <input type="hidden" name="action" value="thongke">
                        <select name="nam" class="form-select me-2">
                            <?php 
                            $nam_hien_tai = date("Y");
                            for($i = $nam_hien_tai; $i >= $nam_hien_tai - 5; $i--){
                                $selected = ($i == $nam) ? "selected" : "";
                                echo "<option value='$i' $selected>Năm $i</option>";
                            }
                            ?>
                        </select>
                        <button type="submit" class="btn btn-primary">Xem</button>
                    </form>
                </div>
                <div class="card-body">
                    <h5 class="card-title mb-4">Doanh thu theo tháng (Năm <?php echo $nam; ?>)</h5>
                    
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Tháng</th>
                                <th>Tổng doanh thu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $tong_nam = 0;
                            // Tạo mảng doanh thu đủ 12 tháng (mặc định là 0)
                            $data_full = array_fill(1, 12, 0);
                            
                            // Điền dữ liệu thực tế vào mảng
                            if(isset($doanhthu_thang)){
                                foreach($doanhthu_thang as $d){
                                    $data_full[$d['thang']] = $d['tongdoanhthu'];
                                }
                            }

                            // Hiển thị
                            for($i = 1; $i <= 12; $i++): 
                                $tong_nam += $data_full[$i];
                            ?>
                            <tr>
                                <td>Tháng <?php echo $i; ?></td>
                                <td class="text-end"><?php echo number_format($data_full[$i]); ?>đ</td>
                            </tr>
                            <?php endfor; ?>
                            
                            <tr class="table-success fw-bold">
                                <td>TỔNG CỘNG CẢ NĂM</td>
                                <td class="text-end text-danger"><?php echo number_format($tong_nam); ?>đ</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>