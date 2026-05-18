<?php include("public/inc/top.php"); ?>

<div class="container px-4 px-lg-5 my-5">
    <div class="row gx-4 gx-lg-5 align-items-center">
        <div class="col-md-6">
            <img class="card-img-top mb-5 mb-md-0" src="<?php echo $mhct["hinhanh"]; ?>" alt="<?php echo $mhct["tenmathang"]; ?>">
        </div>
        <div class="col-md-6">
            <h1 class="display-5 fw-bolder"><?php echo $mhct["tenmathang"]; ?></h1>
            <div class="fs-5 mb-3">
                <?php if ($mhct["giaban"] != $mhct["giagoc"]){ ?>
                    <span class="text-muted text-decoration-line-through"><?php echo number_format($mhct["giagoc"]); ?>đ</span>
                <?php } ?>
                <span class="text-danger fw-bold"><?php echo number_format($mhct["giaban"]); ?>đ</span>
            </div>
            <p class="lead"><?php echo $mhct["mota"]; ?></p>
            <p class="fw-semibold <?php echo ((int)$mhct["soluongton"] > 0) ? 'text-success' : 'text-danger'; ?>">
                <?php echo ((int)$mhct["soluongton"] > 0) ? 'Còn ' . (int)$mhct["soluongton"] . ' sản phẩm' : 'Hết hàng'; ?>
            </p>
            
            <hr>
            
            <form method="get" action="index.php">
                <div class="d-flex">
                    <input class="form-control text-center me-3" id="inputQuantity" type="number" name="soluong" value="1" min="1" max="<?php echo (int)$mhct["soluongton"]; ?>" style="max-width: 5rem" <?php echo ((int)$mhct["soluongton"] <= 0) ? 'disabled' : ''; ?>>
                    
                    <input type="hidden" name="action" value="chovaogio">
                    <input type="hidden" name="id" value="<?php echo $mhct["id"]; ?>">
                    
                    <button class="btn btn-primary flex-shrink-0" type="submit" <?php echo ((int)$mhct["soluongton"] <= 0) ? 'disabled' : ''; ?>>
                        <i class="bi-cart-fill me-1"></i>
                        Thêm vào giỏ
                    </button>
                </div>
            </form>
            
            <hr>
            <p class="small">Lượt xem: <?php echo $mhct["luotxem"]; ?> | Lượt mua: <?php echo $mhct["luotmua"]; ?></p>
        </div>
    </div>
</div>

<?php include("public/inc/bottom.php"); ?>
