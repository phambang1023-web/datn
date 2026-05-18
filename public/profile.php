<?php
// Bắt đầu session nếu chưa được khởi tạo
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra an toàn: nếu chưa đăng nhập, hiển thị thông báo và dừng include
if(!isset($_SESSION["nguoidung"])){
    echo '<div class="container mt-4"><div class="alert alert-warning">Bạn chưa đăng nhập. Vui lòng <a href="admin/ktnguoidung/login.php">đăng nhập</a> để xem hồ sơ.</div></div>';
    return;
}

// Ép kiểu về mảng
$u = (array)$_SESSION["nguoidung"];
$avatar = !empty($u['hinhanh']) ? $u['hinhanh'] : 'default-avatar.png';
?>

<div class="row"> 
    <div class="col-12">
        <h2 class="mb-4 text-info"><i class="bi bi-person-lines-fill"></i> Hồ sơ của tôi</h2>
        
        <form action="index.php?action=xlhoso" method="post" enctype="multipart/form-data" class="row g-3">
            
            <input type="hidden" name="txtid" value="<?php echo $u['id']; ?>">
            <input type="hidden" name="txthinhanh" value="<?php echo isset($u['hinhanh']) ? $u['hinhanh'] : ''; ?>">

            <div class="col-md-6">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="txtemail" class="form-control" value="<?php echo $u['email']; ?>" readonly>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Họ tên</label>
                <input type="text" name="txthoten" class="form-control" value="<?php echo $u['hoten']; ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Số điện thoại</label>
                <input type="text" name="txtdienthoai" class="form-control" value="<?php echo isset($u['sodienthoai']) ? $u['sodienthoai'] : ''; ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Ảnh đại diện</label>
                <div class="d-flex align-items-center mt-2">
                    <img src="images/users/<?php echo htmlspecialchars($avatar); ?>" class="rounded-circle border" style="width: 80px; height: 80px; object-fit: cover; margin-right: 15px;">
                    <input type="file" name="fhinh" class="form-control">
                </div>
            </div>

            <div class="col-12 mt-4">
                <button class="btn btn-info text-white" type="submit">Lưu thông tin</button>
                <a href="index.php" class="btn btn-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
