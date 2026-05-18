<div class="d-flex flex-column">
    <?php 
    // LẤY SẢN PHẨM ĐANG GIẢM GIÁ (giaban < giagoc)
    $mathanggiamgia = array_slice($mh->laymathanggiamgia(), 0, 3);

    
    if(isset($mathanggiamgia) && count($mathanggiamgia) > 0): 
    ?>
        <?php foreach($mathanggiamgia as $g): ?>
            <div style="max-height:100px">
                <a class="text-decoration-none" href="index.php?action=detail&id=<?php echo $g["id"]; ?>">
                    <img style="max-width:15%" class="img-thumbnail float-start m-2" 
                         src="<?php echo $g["hinhanh"]; ?>" 
                         alt="<?php echo $g["tenmathang"]; ?>">
                    <h6 class="card-title text-info"><?php echo $g["tenmathang"]; ?></h6>
                    
                    <!-- Giá gốc (gạch ngang) -->
                    <p class="card-text text-secondary text-decoration-line-through small">
                        <?php echo number_format($g["giagoc"]); ?>đ
                    </p>
                    
                    <!-- Giá đang giảm (đỏ đậm) + badge % giảm -->
                    <p class="card-text text-danger fw-bold">
                        <?php echo number_format($g["giaban"]); ?>đ
                        <span class="badge bg-danger ms-1">
                            -<?php echo round(100 - ($g["giaban"]/$g["giagoc"]*100)); ?>%
                        </span>
                    </p>
                </a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-muted text-center py-3">Hiện chưa có sản phẩm giảm giá</p>
    <?php endif; ?>
</div>