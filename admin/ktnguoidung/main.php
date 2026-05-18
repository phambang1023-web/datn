<?php include("../inc/top.php"); ?>

<?php
if (session_status() == PHP_SESSION_NONE) session_start();
if (!isset($_SESSION["nguoidung"]) || $_SESSION["nguoidung"]["loai"] != 1) {
    header("Location: ../dangnhap.php");
    exit();
}
require_once("../../model/database.php");
$db = DATABASE::connect();

// === SỬA TÊN BẢNG DƯỚI ĐÂY CHO ĐÚNG VỚI DATABASE CỦA BẠN ===
$tong_donhang   = $db->query("SELECT COUNT(*) FROM donhang")->fetchColumn();                    // bảng đơn hàng
$tong_khachhang = $db->query("SELECT COUNT(*) FROM nguoidung WHERE loai = 3")->fetchColumn();     // loai = 3 là khách
$tong_mathang   = $db->query("SELECT COUNT(*) FROM mathang")->fetchColumn();                    // bảng sản phẩm
$tong_doanhthu  = $db->query("SELECT COALESCE(SUM(tongtien),0) FROM donhang WHERE trangthai = 3")->fetchColumn();
// =====================================================================
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bảng điều khiển - ABC Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .dashboard-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            height: 220px;
        }
        .dashboard-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }
        .card-icon {
            font-size: 4.5rem;
            opacity: 0.2;
            position: absolute;
            bottom: 10px;
            right: 20px;
        }
        .stretched-link::after {
            position: absolute;
            top: 0; right: 0; bottom: 0; left: 0;
            z-index: 1;
            content: "";
        }
        .text-shadow {
            text-shadow: 2px 2px 8px rgba(0,0,0,0.4);
        }
    </style>
</head>
<body class="text-white">

<div class="container-fluid py-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-shadow">
            <i class="bi bi-speedometer2"></i> BẢNG ĐIỀU KHIỂN
        </h1>
        <p class="lead opacity-75">Chào mừng quay lại, <?= htmlspecialchars($_SESSION["nguoidung"]["hoten"] ?? "Admin") ?>!</p>
        <small class="opacity-50">Cập nhật lúc: <?= date('H:i, ngày d/m/Y') ?></small>
    </div>

    <div class="row g-4 justify-content-center">

        <!-- TỔNG ĐƠN HÀNG -->
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card dashboard-card bg-primary position-relative">
                <div class="card-body p-5 position-relative">
                    <h5 class="fw-light opacity-90">Tổng đơn hàng</h5>
                    <h2 class="display-5 fw-bold mt-3 mb-0"><?= number_format($tong_donhang) ?></h2>
                    <p class="mb-0 mt-2 opacity-75">đơn hàng</p>
                    <i class="bi bi-cart4 card-icon"></i>
                </div>
                <a href="../qldonhang/index.php" class="stretched-link"></a>
            </div>
        </div>

        <!-- TỔNG KHÁCH HÀNG -->
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card dashboard-card bg-success position-relative">
                <div class="card-body p-5 position-relative">
                    <h5 class="fw-light opacity-90">Tổng khách hàng</h5>
                    <h2 class="display-5 fw-bold mt-3 mb-0"><?= number_format($tong_khachhang) ?></h2>
                    <p class="mb-0 mt-2 opacity-75">người dùng</p>
                    <i class="bi bi-people card-icon"></i>
                </div>
                <a href="../qlnguoidung/index.php" class="stretched-link"></a>
            </div>
        </div>

        <!-- TỔNG MẶT HÀNG -->
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card dashboard-card bg-warning position-relative">
                <div class="card-body p-5 position-relative">
                    <h5 class="fw-light opacity-90">Tổng mặt hàng</h5>
                    <h2 class="display-5 fw-bold mt-3 mb-0"><?= number_format($tong_mathang) ?></h2>
                    <p class="mb-0 mt-2 opacity-75">sản phẩm</p>
                    <i class="bi bi-box-seam card-icon"></i>
                </div>
                <a href="../qlmathang/index.php" class="stretched-link"></a>
            </div>
        </div>

        <!-- TỔNG DOANH THU -->
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card dashboard-card bg-danger position-relative">
                <div class="card-body p-5 position-relative">
                    <h5 class="fw-light opacity-90">Tổng doanh thu</h5>
                    <h2 class="display-5 fw-bold mt-3 mb-0"><?= number_format($tong_doanhthu) ?>₫</h2>
                    <p class="mb-0 mt-2 opacity-75">đơn hoàn thành</p>
                    <i class="bi bi-currency-exchange card-icon"></i>
                </div>
                <a href="../qldoanhthu/index.php?trangthai=4" class="stretched-link"></a>
            </div>
        </div>

    </div>

    <div class="text-center mt-5">
        <p class="opacity-75">
            <i class="bi bi-hand-index-thumb"></i> 
            Bấm vào từng ô để xem danh sách chi tiết
        </p>
    </div>
</div>

</body>
</html>



<?php include("../inc/bottom.php"); ?>