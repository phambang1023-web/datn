<?php
// Bắt đầu session nếu chưa có
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra người dùng đã đăng nhập chưa
if (!isset($_SESSION["nguoidung"])) {
    echo "<p class='text-center mt-5'>Bạn chưa đăng nhập. <a href='index.php'>Đăng nhập ngay</a></p>";
    exit();
}

$nd = $_SESSION["nguoidung"];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thông tin người dùng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        .card {
            max-width: 420px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .card-header {
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 1.5rem;
            font-size: 1.4rem;
            font-weight: 600;
        }
        .avatar {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .info-label {
            font-weight: 600;
            color: #495057;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

<div class="card">
    <div class="card-header">
        Thông tin tài khoản
    </div>
    <div class="card-body text-center p-4">
        <?php if (!empty($nd["hinhanh"])): ?>
            <img src="../../images/users/<?php echo htmlspecialchars($nd["hinhanh"]); ?>" 
                 alt="Ảnh đại diện" class="rounded-circle avatar mb-4">
        <?php else: ?>
            <img src="https://via.placeholder.com/120?text=User" 
                 alt="Ảnh mặc định" class="rounded-circle avatar mb-4">
        <?php endif; ?>

        <h4 class="mb-4"><?php echo htmlspecialchars($nd["hoten"]); ?></h4>

        <div class="text-start">
            <p class="mb-2"><span class="info-label">Email:</span> <?php echo htmlspecialchars($nd["email"]); ?></p>
            <p class="mb-2"><span class="info-label">Số điện thoại:</span> <?php echo htmlspecialchars($nd["sodienthoai"]); ?></p>
            <p class="mb-2"><span class="info-label">Loại tài khoản:</span> 
                <strong>
                    <?php 
                        if ($nd["loai"] == 1) echo "Quản trị viên";
                        elseif ($nd["loai"] == 2) echo "Nhân viên";
                        else echo "Khách hàng";
                    ?>
                </strong>
            </p>
            <p class="mb-3"><span class="info-label">Trạng thái:</span> 
                <span class="badge <?php echo ($nd["trangthai"] == 1 ? 'bg-success' : 'bg-danger'); ?>">
                    <?php echo ($nd["trangthai"] == 1 ? "Kích hoạt" : "Bị khóa"); ?>
                </span>
            </p>
        </div>

        <a href="index.php" class="btn btn-outline-primary w-100">Quay lại trang chủ</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>